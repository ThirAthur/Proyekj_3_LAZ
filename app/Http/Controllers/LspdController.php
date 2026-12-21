<?php

namespace App\Http\Controllers;

use App\Models\ChartOfAccount;
use App\Models\Disbursement;
use App\Models\Transaction;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class LspdController extends Controller
{
    /**
     * Menampilkan Laporan Sumber dan Penggunaan Dana.
     */
    public function index(Request $request)
    {
        // =====================================================
        // 1. VALIDASI FILTER
        // =====================================================

        $validated = $request->validate([
            'month' => ['sometimes', 'integer', 'between:1,12'],
            'year'  => ['sometimes', 'integer', 'between:1900,9998'],
        ]);

        $month = (int) ($validated['month'] ?? now()->month);
        $year  = (int) ($validated['year'] ?? now()->year);

        // =====================================================
        // 2. MENENTUKAN PERIODE
        // =====================================================

        $tanggalAwal = CarbonImmutable::create(
            $year,
            $month,
            1,
            0,
            0,
            0
        );

        $bulanBerikutnya = $tanggalAwal->addMonth();

        $tanggalAkhir = $bulanBerikutnya->subDay();

        $namaBulan = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $periode = '1 ' . $namaBulan[$month] .
            ' S.D. ' . $tanggalAkhir->day .
            ' ' . $namaBulan[$month] .
            ' ' . $year;

        // =====================================================
        // 3. MENGAMBIL MASTER COA
        // =====================================================

        // Akun nonaktif juga diambil karena sebagian merupakan
        // judul kelompok dalam laporan Excel.

        $accounts = ChartOfAccount::query()
            ->orderBy('code')
            ->get(['id', 'code', 'name', 'type'])
            ->keyBy('id');

        $accountsByCode = $accounts->keyBy('code');

        // =====================================================
        // 4. PENERIMAAN TERVERIFIKASI
        // =====================================================

        $penerimaan = Transaction::query()
            ->where('type', 'masuk')
            ->where('verification_status', 'verified')
            ->where('date', '>=', $tanggalAwal->toDateString())
            ->where('date', '<', $bulanBerikutnya->toDateString())
            ->selectRaw('coa_id, SUM(amount) AS total')
            ->groupBy('coa_id')
            ->pluck('total', 'coa_id');

        // =====================================================
        // 5. PENYALURAN DANA
        // =====================================================

        $penyaluran = Disbursement::query()
            ->where('date', '>=', $tanggalAwal->toDateString())
            ->where('date', '<', $bulanBerikutnya->toDateString())
            ->selectRaw('coa_id, SUM(amount) AS total')
            ->groupBy('coa_id')
            ->pluck('total', 'coa_id');

        // =====================================================
        // 6. KONVERSI NOMINAL KE SATUAN SEN
        // =====================================================

        // Perhitungan menggunakan integer agar tidak terjadi
        // selisih pembulatan saat menjumlahkan nominal desimal.

        $penerimaan = $penerimaan->map(
            fn ($amount) => $this->toSen($amount)
        );

        $penyaluran = $penyaluran->map(
            fn ($amount) => $this->toSen($amount)
        );

        // =====================================================
        // 7. SUSUNAN PENERIMAAN SESUAI EXCEL
        // =====================================================

        $strukturPenerimaan = [

            // Penerimaan dana zakat
            '40100000' => [
                '40100001',
                '40100002',
                '40100003',
                '40100004',
            ],

            // Infaq/shodaqoh tidak terikat
            '40200000' => [
                '40200001',
                '40200002',
                '40200003',
            ],

            // Infaq/shodaqoh terikat
            '40300000' => [
                '40300001',
                '40300002',
                '40300003',
                '40300004',
                '40300005',
                '40300005.1',
                '40300005.2',
                '40300006',
                '40300007',
                '40300008',
                '40300009',
                '40300010',
                '40300011',
                '40300012',
            ],

            // Dana amil/pengelolaan
            '40400000' => [
                '40500001',
            ],

            // Dana lainnya
            '40500000' => [
                '40600001',
                '40600002',
                '40600003',
                '40600004',
            ],

        ];

        // =====================================================
        // 8. SUSUNAN PENYALURAN SESUAI EXCEL
        // =====================================================

        $strukturPenyaluran = [

            // Penyaluran dana zakat
            '50100000' => [
                '50100100',
                '50100200',
                '50100300',
                '50100400',
                '50100500',
                '50100600',
                '50100700',
                '50100800',
            ],

            // Penyaluran infaq tidak terikat
            '50200000' => [
                '50200100',
                '50200200',
            ],

            // Penyaluran infaq terikat
            '50300000' => [
                '50300100',
                '50300200',
                '50300300',
                '50300400',
                '50300500',
                '50300500.1',
                '50300500.2',
                '50300600',
                '50300700',
                '50300800',
                '50300900',
                '50301000',
                '50301100',
                '50301200',
            ],

            // Penyaluran amil/pengelolaan
            '60000000' => [],

            // Biaya amil/pegawai
            '60100000' => [
                '60100001',
                '60100002',
                '60100003',
                '60100004',
                '60100005',
            ],

            // Beban penghimpunan
            // Excel menggabungkan subtotal 602 dan 603.
            '60200000' => [
                '60200001',
                '60300000',
                '60300001',
                '60300002',
            ],

            // Beban telepon, air, listrik dan internet
            '60400000' => [
                '60400001',
                '60400002',
                '60400003',
                '60400004',
            ],

            // Beban pemeliharaan aktiva
            '60500000' => [
                '60500001',
                '60500002',
                '60500003',
            ],

            // Beban perjalanan dinas
            '60600000' => [
                '60600001',
                '60600002',
                '60600003',
            ],

            // Beban administrasi dan umum
            '60700000' => [
                '60700001',
                '60700002',
                '60700003',
                '60700004',
                '60700005',
                '60700006',
                '60700007',
                '60700008',
                '60700009',
                '60700010',
            ],

            // Beban penghapusan piutang
            '60800000' => [
                '60800001',
            ],

            // Biaya pengadaan aktiva tetap
            '60900000' => [
                '60900001',
                '60900002',
                '60900003',
            ],

            // Biaya penyusutan aktiva tetap
            '61000000' => [
                '61000001',
                '61000002',
                '61000003',
            ],

            // Biaya pelepasan dan penjualan aktiva tetap
            '61100000' => [
                '61100001',
                '61100002',
                '61100003',
            ],

            // Penyaluran dana lainnya
            '70000000' => [
                '70100000',
                '70200000',
                '70300000',
                '70400000',
            ],

        ];

        // =====================================================
        // 9. MEMBENTUK DATA LAPORAN
        // =====================================================

        $kodeTidakAda = [];

        foreach (['40000000', '50000000'] as $kode) {
            if (!$accountsByCode->has($kode)) {
                $kodeTidakAda[] = $kode;
            }
        }

        $kelompokPenerimaan = $this->susunKelompok(
            $strukturPenerimaan,
            $accountsByCode,
            $penerimaan,
            $kodeTidakAda
        );

        $kelompokPenyaluran = $this->susunKelompok(
            $strukturPenyaluran,
            $accountsByCode,
            $penyaluran,
            $kodeTidakAda
        );

        // =====================================================
        // 10. CEK TRANSAKSI DI LUAR STRUKTUR EXCEL
        // =====================================================

        $tambahanPenerimaan = $this->akunTambahan(
            $strukturPenerimaan,
            $accounts,
            $penerimaan
        );

        $tambahanPenyaluran = $this->akunTambahan(
            $strukturPenyaluran,
            $accounts,
            $penyaluran
        );

        if (!empty($tambahanPenerimaan)) {
            $kelompokPenerimaan[] = [
                'code' => '-',
                'name' => 'PENERIMAAN DI LUAR FORMAT LSPD',
                'items' => $tambahanPenerimaan,
                'direct' => 0,
                'subtotal' => array_sum(
                    array_column($tambahanPenerimaan, 'amount')
                ),
            ];
        }

        if (!empty($tambahanPenyaluran)) {
            $kelompokPenyaluran[] = [
                'code' => '-',
                'name' => 'PENYALURAN DI LUAR FORMAT LSPD',
                'items' => $tambahanPenyaluran,
                'direct' => 0,
                'subtotal' => array_sum(
                    array_column($tambahanPenyaluran, 'amount')
                ),
            ];
        }

        // =====================================================
        // 11. TOTAL DAN SURPLUS / DEFISIT
        // =====================================================

        $totalPenerimaan = $penerimaan->sum();

        $totalPenyaluran = $penyaluran->sum();

        $surplusDefisit = $totalPenerimaan - $totalPenyaluran;

        // Memastikan seluruh nominal sudah masuk ke laporan.

        $cekPenerimaan = array_sum(
            array_column($kelompokPenerimaan, 'subtotal')
        );

        $cekPenyaluran = array_sum(
            array_column($kelompokPenyaluran, 'subtotal')
        );

        if (
            $cekPenerimaan !== $totalPenerimaan ||
            $cekPenyaluran !== $totalPenyaluran
        ) {
            throw new \RuntimeException(
                'Subtotal LSPD tidak sesuai dengan total transaksi.'
            );
        }

        $adaAkunTambahan =
            !empty($tambahanPenerimaan) ||
            !empty($tambahanPenyaluran);

        // =====================================================
        // 12. MENGIRIM DATA KE BLADE
        // =====================================================

        return view('reports.lspd_new', compact(
            'month',
            'year',
            'namaBulan',
            'periode',
            'kelompokPenerimaan',
            'kelompokPenyaluran',
            'totalPenerimaan',
            'totalPenyaluran',
            'surplusDefisit',
            'kodeTidakAda',
            'adaAkunTambahan'
        ));
    }

    /**
     * Menyusun kelompok akun dan menghitung subtotal.
     */
    private function susunKelompok(
        array $struktur,
        $accountsByCode,
        $nominal,
        array &$kodeTidakAda
    ): array {
        $hasil = [];

        foreach ($struktur as $kodeKelompok => $kodeDetail) {

            $kodeKelompok = (string) $kodeKelompok;

            $akunKelompok = $accountsByCode->get(
                $kodeKelompok
            );

            if (!$akunKelompok) {
                $kodeTidakAda[] = $kodeKelompok;
            }

            // Nominal yang dicatat langsung ke akun kelompok.
            $direct = $akunKelompok
                ? (int) $nominal->get($akunKelompok->id, 0)
                : 0;

            $subtotal = $direct;

            $items = [];

            foreach ($kodeDetail as $kode) {

                $akun = $accountsByCode->get($kode);

                if (!$akun) {
                    $kodeTidakAda[] = $kode;
                }

                $jumlah = $akun
                    ? (int) $nominal->get($akun->id, 0)
                    : 0;

                $subtotal += $jumlah;

                $items[] = [
                    'code' => $kode,
                    'name' => $akun?->name ?? 'COA BELUM TERSEDIA',
                    'amount' => $jumlah,
                    'is_heading' => $kode === '60300000',
                    'is_sub' => str_contains($kode, '.'),
                ];
            }

            $hasil[] = [
                'code' => $kodeKelompok,
                'name' => $akunKelompok?->name
                    ?? 'COA BELUM TERSEDIA',
                'items' => $items,
                'direct' => $direct,
                'subtotal' => $subtotal,
            ];
        }

        return $hasil;
    }

    /**
     * Mendeteksi transaksi dengan kode COA di luar format Excel.
     */
    private function akunTambahan(
        array $struktur,
        $accounts,
        $nominal
    ): array {
        $kodeTerdaftar = [];

        foreach ($struktur as $kodeKelompok => $kodeDetail) {

            $kodeTerdaftar[(string) $kodeKelompok] = true;

            foreach ($kodeDetail as $kode) {
                $kodeTerdaftar[$kode] = true;
            }
        }

        $hasil = [];

        foreach ($nominal as $coaId => $amount) {

            $akun = $accounts->get($coaId);

            $kode = (string) (
                $akun?->code ?? 'ID-' . $coaId
            );

            if (isset($kodeTerdaftar[$kode])) {
                continue;
            }

            $hasil[] = [
                'code' => $kode,
                'name' => $akun?->name ?? 'COA TIDAK DITEMUKAN',
                'amount' => (int) $amount,
                'is_heading' => false,
                'is_sub' => false,
            ];
        }

        return $hasil;
    }

    /**
     * Mengonversi nominal decimal database ke integer sen.
     * Contoh 15000.50 menjadi 1500050.
     */
    private function toSen($amount): int
    {
        $value = trim((string) $amount);

        if (!preg_match('/^-?\d+(\.\d{1,2})?$/', $value)) {
            throw new \UnexpectedValueException(
                'Format nominal transaksi tidak valid.'
            );
        }

        $negative = str_starts_with($value, '-');

        $value = ltrim($value, '-');

        $parts = explode('.', $value, 2);

        $rupiah = (int) $parts[0];

        $sen = (int) str_pad(
            $parts[1] ?? '',
            2,
            '0'
        );

        $total = ($rupiah * 100) + $sen;

        return $negative ? -$total : $total;
    }
}