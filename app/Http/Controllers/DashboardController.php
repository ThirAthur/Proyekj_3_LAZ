<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Disbursement;
use App\Models\Program;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $year  = now()->year;
        $month = now()->month;

        // Total penerimaan bulan ini (verified)
        $totalMasukBulan = Transaction::where('type', 'masuk')
            ->verified()
            ->whereYear('date', $year)->whereMonth('date', $month)
            ->sum('amount');

        // Total penerimaan tahun ini (verified)
        $totalMasukTahun = Transaction::where('type', 'masuk')
            ->verified()
            ->whereYear('date', $year)->sum('amount');

        // Total penyaluran bulan ini
        $totalKeluarBulan = Disbursement::whereYear('date', $year)
            ->whereMonth('date', $month)->sum('amount');

        // Total penyaluran tahun ini
        $totalKeluarTahun = Disbursement::whereYear('date', $year)->sum('amount');

        // Saldo (penerimaan - penyaluran)
        $saldo = $totalMasukTahun - $totalKeluarTahun;

        // Penerimaan per jenis dana bulan ini (verified)
        $penerimaanPerJenis = Transaction::where('transactions.type', 'masuk')
            ->where('transactions.verification_status', 'verified')
            ->whereYear('transactions.date', $year)->whereMonth('transactions.date', $month)
            ->join('chart_of_accounts', 'transactions.coa_id', '=', 'chart_of_accounts.id')
            ->select('chart_of_accounts.fund_type', DB::raw('SUM(transactions.amount) as total'))
            ->groupBy('chart_of_accounts.fund_type')
            ->pluck('total', 'fund_type');

        // 6 bulan terakhir chart data
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $masuk  = Transaction::where('type', 'masuk')
                ->verified()
                ->whereYear('date', $m->year)->whereMonth('date', $m->month)->sum('amount');
            $keluar = Disbursement::whereYear('date', $m->year)->whereMonth('date', $m->month)->sum('amount');
            $chartData[] = [
                'label'  => $m->translatedFormat('M Y'),
                'masuk'  => (float) $masuk,
                'keluar' => (float) $keluar,
            ];
        }

        // Program menunggu persetujuan
        $pendingPrograms = Program::where('status', 'pending_approval')->latest()->take(5)->get();

        // Transaksi terbaru
        $recentTransactions = Transaction::with(['muzaki', 'coa'])
            ->where('type', 'masuk')->latest()->take(8)->get();

        return view('dashboard', compact(
            'totalMasukBulan', 'totalMasukTahun',
            'totalKeluarBulan', 'totalKeluarTahun',
            'saldo', 'penerimaanPerJenis',
            'chartData', 'pendingPrograms', 'recentTransactions'
        ));
    }
}
