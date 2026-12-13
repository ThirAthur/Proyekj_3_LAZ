<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Disbursement;
use App\Models\FundAllocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function lspd(Request $request)
    {
        $year  = $request->input('year', now()->year);
        $month = $request->input('month', now()->month);

        // Penerimaan per COA (hanya transaksi terverifikasi)
        $penerimaan = Transaction::where('transactions.type', 'masuk')
            ->where('transactions.verification_status', 'verified')
            ->whereYear('transactions.date', $year)->whereMonth('transactions.date', $month)
            ->join('chart_of_accounts', 'transactions.coa_id', '=', 'chart_of_accounts.id')
            ->select('chart_of_accounts.code', 'chart_of_accounts.name', 'chart_of_accounts.fund_type',
                     DB::raw('SUM(transactions.amount) as total'))
            ->groupBy('chart_of_accounts.id', 'chart_of_accounts.code', 'chart_of_accounts.name', 'chart_of_accounts.fund_type')
            ->orderBy('chart_of_accounts.code')
            ->get();

        $totalPenerimaan = $penerimaan->sum('total');

        // Penyaluran per COA
        $penyaluran = Disbursement::whereYear('disbursements.date', $year)->whereMonth('disbursements.date', $month)
            ->join('chart_of_accounts', 'disbursements.coa_id', '=', 'chart_of_accounts.id')
            ->select('chart_of_accounts.code', 'chart_of_accounts.name',
                     DB::raw('SUM(disbursements.amount) as total'))
            ->groupBy('chart_of_accounts.id', 'chart_of_accounts.code', 'chart_of_accounts.name')
            ->orderBy('chart_of_accounts.code')
            ->get();

        $totalPenyaluran = $penyaluran->sum('total');
        $surplusDeficit  = $totalPenerimaan - $totalPenyaluran;

        return view('reports.lspd', compact(
            'penerimaan', 'totalPenerimaan',
            'penyaluran', 'totalPenyaluran',
            'surplusDeficit', 'year', 'month'
        ));
    }

    public function rekap(Request $request)
    {
        $year  = $request->input('year', now()->year);
        $month = $request->input('month', now()->month);

        $allocations = FundAllocation::join('transactions', 'fund_allocations.transaction_id', '=', 'transactions.id')
            ->where('transactions.verification_status', 'verified')
            ->whereYear('transactions.date', $year)
            ->whereMonth('transactions.date', $month)
            ->select('fund_allocations.pos_name', 'fund_allocations.pos_key',
                     DB::raw('SUM(fund_allocations.amount) as total'))
            ->groupBy('fund_allocations.pos_name', 'fund_allocations.pos_key')
            ->orderBy('fund_allocations.pos_key')
            ->get();

        return view('reports.rekap', compact('allocations', 'year', 'month'));
    }
}
