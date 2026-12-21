<?php

namespace App\Http\Controllers;

use App\Models\Disbursement;
use App\Models\Program;
use App\Models\ChartOfAccount;
use Illuminate\Http\Request;

class DisbursementController extends Controller
{
    public function index(Request $request)
    {
        $query = Disbursement::with(['program', 'coa', 'recordedBy']);

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($sq) => $sq->where('voucher_number', 'like', "%$q%")
                ->orWhere('recipient_name', 'like', "%$q%")
                ->orWhere('description', 'like', "%$q%"));
        }
        if ($request->filled('program_id')) $query->where('program_id', $request->program_id);
        if ($request->filled('date_from'))  $query->whereDate('date', '>=', $request->date_from);
        if ($request->filled('date_to'))    $query->whereDate('date', '<=', $request->date_to);

        $disbursements = $query->latest('date')->paginate(20)->withQueryString();
        $programs = Program::where('status', 'approved')->orderBy('name')->get();
        return view('disbursements.index', compact('disbursements', 'programs'));
    }

    public function create()
    {
        $programs = Program::where('status', 'approved')->orderBy('name')->get();
        $coas     = ChartOfAccount::where('type', 'penyaluran')->where('is_active', true)->orderBy('code')->get();
        $nextNo   = $this->generateVoucherNumber();
        return view('disbursements.create', compact('programs', 'coas', 'nextNo'));
    }

    public function store(Request $request)
    {
        $this->normalizeRupiahInput($request, 'amount');

        $data = $request->validate([
            'voucher_number' => 'required|unique:disbursements',
            'program_id'     => 'required|exists:programs,id',
            'coa_id'         => 'required|exists:chart_of_accounts,id',
            'recipient_name' => 'required|string|max:255',
            'amount'         => 'required|numeric|min:1',
            'date'           => 'required|date',
            'payment_method' => 'required|in:tunai,transfer',
            'description'    => 'nullable|string',
            'classification' => 'nullable|string',
            'proof_file'     => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $data['recorded_by'] = auth()->id();
        $data['proof_path']  = $this->storeProofFile($request, 'proofs/disbursements');
        unset($data['proof_file']);
        Disbursement::create($data);

        return redirect()->route('disbursements.index')
            ->with('success', 'Penyaluran berhasil dicatat.');
    }

    public function show(Disbursement $disbursement)
    {
        $disbursement->load(['program', 'coa', 'recordedBy']);
        return view('disbursements.show', compact('disbursement'));
    }

    public function edit(Disbursement $disbursement)
    {
        $programs = Program::where('status', 'approved')->orderBy('name')->get();
        $coas     = ChartOfAccount::where('type', 'penyaluran')->where('is_active', true)->orderBy('code')->get();
        return view('disbursements.edit', compact('disbursement', 'programs', 'coas'));
    }

    public function update(Request $request, Disbursement $disbursement)
    {
        $this->normalizeRupiahInput($request, 'amount');

        $data = $request->validate([
            'voucher_number' => 'required|unique:disbursements,voucher_number,'.$disbursement->id,
            'program_id'     => 'required|exists:programs,id',
            'coa_id'         => 'required|exists:chart_of_accounts,id',
            'recipient_name' => 'required|string|max:255',
            'amount'         => 'required|numeric|min:1',
            'date'           => 'required|date',
            'payment_method' => 'required|in:tunai,transfer',
            'description'    => 'nullable|string',
            'classification' => 'nullable|string',
            'proof_file'     => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $data['proof_path'] = $this->storeProofFile($request, 'proofs/disbursements', $disbursement->proof_path);
        unset($data['proof_file']);
        $disbursement->update($data);
        return redirect()->route('disbursements.show', $disbursement)
            ->with('success', 'Penyaluran berhasil diperbarui.');
    }

    public function destroy(Disbursement $disbursement)
    {
        $disbursement->delete();
        return redirect()->route('disbursements.index')->with('success', 'Penyaluran dihapus.');
    }

    private function generateVoucherNumber(): string
    {
        $prefix = 'KK';
        $last   = Disbursement::where('voucher_number', 'like', "$prefix%")
            ->orderByDesc('voucher_number')->value('voucher_number');
        $num = $last ? ((int) substr($last, 2)) + 1 : 1;
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}
