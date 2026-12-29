<?php

namespace App\Http\Controllers;

use App\Models\ChartOfAccount;
use App\Models\Disbursement;
use App\Models\Program;
use App\Support\SimpleXlsxExporter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class DisbursementController extends Controller
{
    public function index(Request $request)
    {
        $disbursements = $this->filteredQuery($request)
            ->latest('date')
            ->paginate(20)
            ->withQueryString();

        $programs = Program::where('status', 'approved')->orderBy('name')->get();

        return view('disbursements.index', compact('disbursements', 'programs'));
    }

    public function export(Request $request)
    {
        $disbursements = $this->filteredQuery($request)
            ->latest('date')
            ->get();

        $headers = [
            'No Bukti',
            'Kode Program',
            'Nama Program',
            'Tgl Penyerahan',
            'Tipe Program',
            'No. Kartu Keluarga',
            'NIK',
            'Nama Mustahik',
            'Alamat KTP',
            'Kelurahan KTP',
            'Alamat Domisili',
            'Kelurahan Domisili',
            'Tgl Lahir',
            'Gender',
            'Agama',
            'Rupiah',
            'Keterangan',
            'Klasifikasi',
            'Akun COA',
        ];

        $rows = $disbursements->map(fn (Disbursement $d) => [
            $d->voucher_number,
            $d->program_code ?: '-',
            $d->program?->name ?: '-',
            $d->date?->format('Y-m-d'),
            $d->program_type_label,
            $d->recipient_kk ?: '-',
            $d->recipient_nik ?: '-',
            $d->recipient_name,
            $d->ktp_address ?: '-',
            $d->ktp_subdistrict ?: '-',
            $d->domicile_address ?: '-',
            $d->domicile_subdistrict ?: '-',
            $d->birth_date?->format('Y-m-d') ?: '-',
            $d->gender_label,
            $d->religion ?: '-',
            (float) $d->amount,
            $d->description ?: '-',
            $d->classification ?: '-',
            $d->coa ? "[{$d->coa->code}] {$d->coa->name}" : '-',
        ])->all();

        $path = SimpleXlsxExporter::generate($headers, $rows, 'Data Penyaluran');
        $filename = 'penyaluran-mustahik-'.now()->format('Ymd-His').'.xlsx';

        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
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
        $data = $this->validatedData($request);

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
        $data = $this->validatedData($request, $disbursement->id);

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

    private function filteredQuery(Request $request): Builder
    {
        $query = Disbursement::with(['program', 'coa', 'recordedBy']);

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn ($sq) => $sq->where('voucher_number', 'like', "%$q%")
                ->orWhere('recipient_name', 'like', "%$q%")
                ->orWhere('recipient_nik', 'like', "%$q%")
                ->orWhere('program_code', 'like', "%$q%")
                ->orWhere('description', 'like', "%$q%"));
        }
        if ($request->filled('program_id')) {
            $query->where('program_id', $request->program_id);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        return $query;
    }

    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $uniqueRule = $ignoreId
            ? 'required|unique:disbursements,voucher_number,'.$ignoreId
            : 'required|unique:disbursements';

        return $request->validate([
            'voucher_number'       => $uniqueRule,
            'program_id'           => 'required|exists:programs,id',
            'program_code'         => 'nullable|string|max:50',
            'program_type'         => 'nullable|in:langsung,tidak_langsung',
            'coa_id'               => 'required|exists:chart_of_accounts,id',
            'recipient_name'       => 'required|string|max:255',
            'recipient_kk'         => 'nullable|string|max:20',
            'recipient_nik'        => 'nullable|string|max:20',
            'ktp_address'          => 'nullable|string',
            'ktp_subdistrict'      => 'nullable|string|max:100',
            'domicile_address'     => 'nullable|string',
            'domicile_subdistrict' => 'nullable|string|max:100',
            'birth_date'           => 'nullable|date',
            'gender'               => 'nullable|in:L,P',
            'religion'             => 'nullable|string|max:30',
            'amount'               => 'required|numeric|min:1',
            'date'                 => 'required|date',
            'payment_method'       => 'required|in:tunai,transfer',
            'description'          => 'nullable|string',
            'classification'       => 'nullable|string',
            'proof_file'           => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);
    }

    private function generateVoucherNumber(): string
    {
        $prefix = 'KK';
        $last   = Disbursement::where('voucher_number', 'like', "$prefix%")
            ->orderByDesc('voucher_number')->value('voucher_number');
        $num = $last ? ((int) substr($last, 2)) + 1 : 1;

        return $prefix.str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}
