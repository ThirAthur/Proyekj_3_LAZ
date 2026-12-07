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
        $query = Transaction::with(['muzaki', 'coa', 'recordedBy'])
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
        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        $transactions = $query->latest('date')->paginate(20)->withQueryString();
        $totalFiltered = $query->sum('amount');

        return view('transactions.index', compact('transactions', 'totalFiltered'));
    }

    public function create()
    {
        $coas    = ChartOfAccount::where('type', 'penerimaan')->where('is_active', true)->get();
        $muzakis = Muzaki::orderBy('name')->get();
        $programs = Program::where('status', 'approved')->orderBy('name')->get();
        $nextNo  = $this->generateReceiptNumber();
        return view('transactions.create', compact('coas', 'muzakis', 'programs', 'nextNo'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'receipt_number' => 'required|unique:transactions',
            'date'           => 'required|date',
            'coa_id'         => 'required|exists:chart_of_accounts,id',
            'muzaki_id'      => 'nullable|exists:muzakis,id',
            'muzaki_name'    => 'nullable|string|max:255',
            'program_id'     => 'nullable|exists:programs,id',
            'amount'         => 'required|numeric|min:1',
            'payment_method' => 'required|in:tunai,transfer',
            'description'    => 'nullable|string',
            'classification' => 'nullable|string',
        ]);

        // Auto-create muzaki if name given but no id
        if (empty($data['muzaki_id']) && !empty($data['muzaki_name'])) {
            $muzaki = Muzaki::firstOrCreate(['name' => $data['muzaki_name']]);
            $data['muzaki_id'] = $muzaki->id;
        }

        $data['type']        = 'masuk';
        $data['recorded_by'] = auth()->id();
        unset($data['muzaki_name']);

        $transaction = Transaction::create($data);
        $transaction->calculateAllocations();

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil dicatat.');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['muzaki', 'coa', 'recordedBy', 'allocations', 'program']);
        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        $coas     = ChartOfAccount::where('type', 'penerimaan')->where('is_active', true)->get();
        $muzakis  = Muzaki::orderBy('name')->get();
        $programs = Program::where('status', 'approved')->orderBy('name')->get();
        return view('transactions.edit', compact('transaction', 'coas', 'muzakis', 'programs'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $data = $request->validate([
            'receipt_number' => 'required|unique:transactions,receipt_number,'.$transaction->id,
            'date'           => 'required|date',
            'coa_id'         => 'required|exists:chart_of_accounts,id',
            'muzaki_id'      => 'nullable|exists:muzakis,id',
            'program_id'     => 'nullable|exists:programs,id',
            'amount'         => 'required|numeric|min:1',
            'payment_method' => 'required|in:tunai,transfer',
            'description'    => 'nullable|string',
            'classification' => 'nullable|string',
        ]);

        $transaction->update($data);
        $transaction->calculateAllocations();

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->allocations()->delete();
        $transaction->delete();
        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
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
