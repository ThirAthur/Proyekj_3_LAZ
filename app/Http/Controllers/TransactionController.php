<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Muzaki;
use App\Models\Program;
use App\Models\ChartOfAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['muzaki', 'coa', 'recordedBy', 'verifiedBy'])
            ->where('type', 'masuk');

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($sq) use ($q) {
                $sq->where('receipt_number', 'like', "%$q%")
                   ->orWhere('description', 'like', "%$q%")
                   ->orWhereHas('muzaki', fn($m) => $m->where('name', 'like', "%$q%"));
            });
        }
        if ($request->filled('fund_type')) {
            $query->whereHas('coa', fn($c) => $c->where('fund_type', $request->fund_type));
        }
        if ($request->filled('verification_status')) {
            $query->where('verification_status', $request->verification_status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        $transactions = $query->latest('date')->paginate(20)->withQueryString();
        $totalFiltered = (clone $query)->sum('amount');

        return view('transactions.index', compact('transactions', 'totalFiltered'));
    }

    public function create()
    {
        $coas    = ChartOfAccount::where('type', 'penerimaan')->where('is_active', true)->orderBy('code')->get();
        $muzakis = Muzaki::orderBy('name')->get();
        $programs = Program::where('status', 'approved')->orderBy('name')->get();
        $nextNo  = $this->generateReceiptNumber();
        return view('transactions.create', compact('coas', 'muzakis', 'programs', 'nextNo'));
    }

    public function store(Request $request)
    {
        $this->normalizeRupiahInput($request, 'amount');

        $data = $request->validate([
            'receipt_number' => 'required|unique:transactions',
            'date'           => 'required|date',
            'coa_id'         => 'required|exists:chart_of_accounts,id',
            'muzaki_id'      => 'nullable|exists:muzakis,id',
            'muzaki_name'    => 'nullable|string|max:255',
            'donor_nik'      => 'nullable|string|max:20',
            'program_id'     => 'nullable|exists:programs,id',
            'amount'         => 'required|numeric|min:1',
            'payment_method' => 'required|in:tunai,transfer',
            'description'    => 'nullable|string',
            'classification' => 'nullable|string',
            'proof_file'     => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        // Auto-create muzaki if name given but no id
        if (empty($data['muzaki_id']) && !empty($data['muzaki_name'])) {
            $muzaki = Muzaki::firstOrCreate(
                ['name' => $data['muzaki_name']],
                ['identity_number' => $data['donor_nik'] ?? null]
            );
            $data['muzaki_id'] = $muzaki->id;
        }

        $data['type']                = 'masuk';
        $data['recorded_by']         = auth()->id();
        $data['verification_status'] = 'pending';
        $data['proof_path']          = $this->storeProofFile($request, 'proofs/transactions');
        unset($data['muzaki_name'], $data['proof_file']);

        $transaction = Transaction::create($data);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi '.$transaction->receipt_number.' berhasil dicatat dan menunggu verifikasi keuangan.');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['muzaki', 'coa', 'recordedBy', 'verifiedBy', 'allocations', 'program']);
        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        if ($transaction->isVerified()) {
            abort(403, 'Transaksi yang sudah terverifikasi tidak dapat diubah.');
        }

        $coas     = ChartOfAccount::where('type', 'penerimaan')->where('is_active', true)->orderBy('code')->get();
        $muzakis  = Muzaki::orderBy('name')->get();
        $programs = Program::where('status', 'approved')->orderBy('name')->get();
        return view('transactions.edit', compact('transaction', 'coas', 'muzakis', 'programs'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        if ($transaction->isVerified()) {
            abort(403, 'Transaksi yang sudah terverifikasi tidak dapat diubah.');
        }

        $this->normalizeRupiahInput($request, 'amount');

        $data = $request->validate([
            'receipt_number' => 'required|unique:transactions,receipt_number,'.$transaction->id,
            'date'           => 'required|date',
            'coa_id'         => 'required|exists:chart_of_accounts,id',
            'muzaki_id'      => 'nullable|exists:muzakis,id',
            'donor_nik'      => 'nullable|string|max:20',
            'program_id'     => 'nullable|exists:programs,id',
            'amount'         => 'required|numeric|min:1',
            'payment_method' => 'required|in:tunai,transfer',
            'description'    => 'nullable|string',
            'classification' => 'nullable|string',
            'proof_file'     => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        if ($transaction->isRejected()) {
            $data['verification_status'] = 'pending';
            $data['verified_by']         = null;
            $data['verified_at']         = null;
            $data['verification_note']   = null;
        }

        $data['proof_path'] = $this->storeProofFile($request, 'proofs/transactions', $transaction->proof_path);
        unset($data['proof_file']);

        $transaction->update($data);
        $transaction->calculateAllocations();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi '.$transaction->receipt_number.' berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction)
    {
        if ($transaction->isVerified()) {
            abort(403, 'Transaksi yang sudah terverifikasi tidak dapat dihapus.');
        }

        $transaction->allocations()->delete();
        $transaction->delete();
        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    public function verify(Request $request, Transaction $transaction)
    {
        if ($transaction->isVerified()) {
            return back()->with('error', 'Transaksi sudah terverifikasi.');
        }

        $request->validate([
            'verification_note' => 'nullable|string',
        ]);

        $transaction->update([
            'verification_status' => 'verified',
            'verified_by'         => auth()->id(),
            'verified_at'         => now(),
            'verification_note'   => $request->input('verification_note'),
        ]);

        $transaction->calculateAllocations();

        return back()->with('success', 'Transaksi berhasil diverifikasi.');
    }

    public function reject(Request $request, Transaction $transaction)
    {
        if ($transaction->isVerified()) {
            return back()->with('error', 'Transaksi yang sudah terverifikasi tidak dapat ditolak.');
        }

        $request->validate([
            'verification_note' => 'required|string',
        ]);

        $transaction->update([
            'verification_status' => 'rejected',
            'verified_by'         => auth()->id(),
            'verified_at'         => now(),
            'verification_note'   => $request->verification_note,
        ]);

        $transaction->allocations()->delete();

        return back()->with('success', 'Transaksi ditolak.');
    }

    private function generateReceiptNumber(): string
    {
        $prefix = 'KM';
        $last   = Transaction::where('receipt_number', 'like', "$prefix%")
            ->orderByDesc('receipt_number')->value('receipt_number');
        $num = $last ? ((int) substr($last, 2)) + 1 : 1;
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}
