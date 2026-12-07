@extends('layouts.app')
@section('title', 'Laporan LSPD')
@section('page-title', 'Laporan Sumber & Penggunaan Dana')
@section('content')
{{-- Filter --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-5">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Tahun</label>
            <select name="year" class="px-3 py-2 rounded-xl border border-gray-200 text-sm focus:border-green-500 outline-none">
                @for($y = now()->year; $y >= now()->year - 3; $y--)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Bulan</label>
            <select name="month" class="px-3 py-2 rounded-xl border border-gray-200 text-sm focus:border-green-500 outline-none">
                @foreach(range(1,12) as $m)
                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-green-700 text-white text-sm rounded-xl font-medium hover:bg-green-800 transition">Tampilkan</button>
    </form>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-7 py-5 border-b border-gray-100">
        <h2 class="text-lg font-bold text-gray-900">LAPORAN SUMBER DAN PENGGUNAAN DANA</h2>
        <p class="text-sm text-gray-500">LAZ Persis KLP Banjaran</p>
        <p class="text-sm text-gray-500">Periode: {{ \Carbon\Carbon::create($year, $month)->translatedFormat('F Y') }}</p>
    </div>

    {{-- Penerimaan --}}
    <div class="px-7 py-5">
        <h3 class="text-sm font-bold text-green-800 uppercase tracking-wide mb-3">PENERIMAAN DANA</h3>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-xs text-gray-400 border-b border-gray-100">
                    <th class="pb-2 text-left font-medium">Kode</th>
                    <th class="pb-2 text-left font-medium">Nama Akun</th>
                    <th class="pb-2 text-right font-medium">Jumlah</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($penerimaan as $p)
                <tr>
                    <td class="py-2 font-mono text-xs text-gray-400">{{ $p->code }}</td>
                    <td class="py-2 text-gray-700">{{ $p->name }}</td>
                    <td class="py-2 text-right text-gray-800">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="3" class="py-4 text-center text-gray-400 text-xs">Tidak ada penerimaan pada periode ini</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="border-t-2 border-green-200 bg-green-50">
                    <td colspan="2" class="py-3 px-0 font-bold text-green-800">TOTAL PENERIMAAN</td>
                    <td class="py-3 text-right font-bold text-green-800 text-base">Rp {{ number_format($totalPenerimaan, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    {{-- Penyaluran --}}
    <div class="px-7 py-5 border-t border-gray-100">
        <h3 class="text-sm font-bold text-yellow-700 uppercase tracking-wide mb-3">PENYALURAN DANA</h3>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-xs text-gray-400 border-b border-gray-100">
                    <th class="pb-2 text-left font-medium">Kode</th>
                    <th class="pb-2 text-left font-medium">Nama Akun</th>
                    <th class="pb-2 text-right font-medium">Jumlah</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($penyaluran as $p)
                <tr>
                    <td class="py-2 font-mono text-xs text-gray-400">{{ $p->code }}</td>
                    <td class="py-2 text-gray-700">{{ $p->name }}</td>
                    <td class="py-2 text-right text-gray-800">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="3" class="py-4 text-center text-gray-400 text-xs">Tidak ada penyaluran pada periode ini</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="border-t-2 border-yellow-200 bg-yellow-50">
                    <td colspan="2" class="py-3 font-bold text-yellow-700">TOTAL PENYALURAN</td>
                    <td class="py-3 text-right font-bold text-yellow-700 text-base">Rp {{ number_format($totalPenyaluran, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    {{-- Surplus / Defisit --}}
    <div class="px-7 py-5 border-t-2 border-gray-200 bg-gray-50">
        <div class="flex justify-between items-center">
            <span class="text-base font-bold text-gray-800">SURPLUS / (DEFISIT)</span>
            <span class="text-xl font-bold {{ $surplusDeficit >= 0 ? 'text-green-700' : 'text-red-600' }}">
                Rp {{ number_format($surplusDeficit, 0, ',', '.') }}
            </span>
        </div>
    </div>
</div>
@endsection
