@extends('layouts.app')
@section('title', 'Rekap Alokasi Dana')
@section('page-title', 'Rekap Alokasi Dana')
@section('content')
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
        <h2 class="text-base font-bold text-gray-900">Rekap Alokasi Dana — {{ \Carbon\Carbon::create($year, $month)->translatedFormat('F Y') }}</h2>
        <p class="text-sm text-gray-500 mt-1">Rincian pembagian per pos berdasarkan aturan zakat (8 asnaf) dan infaq</p>
    </div>
    <div class="p-7">
        @if($allocations->count())
        <div class="space-y-3">
            @php $grandTotal = $allocations->sum('total'); @endphp
            @foreach($allocations as $alloc)
            <div class="flex items-center gap-4 p-4 rounded-xl border border-gray-100 hover:bg-gray-50 transition">
                <div class="w-10 h-10 rounded-xl bg-green-100 flex items-center justify-center flex-shrink-0">
                    <span class="text-xs font-bold text-green-700">{{ round($grandTotal > 0 ? ($alloc->total / $grandTotal) * 100 : 0) }}%</span>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-800">{{ $alloc->pos_name }}</p>
                    <div class="mt-1.5 w-full bg-gray-100 rounded-full h-1.5">
                        <div class="bg-green-500 h-1.5 rounded-full" style="width: {{ $grandTotal > 0 ? min(100, ($alloc->total / $grandTotal) * 100) : 0 }}%"></div>
                    </div>
                </div>
                <span class="font-bold text-green-800 text-sm">Rp {{ number_format($alloc->total, 0, ',', '.') }}</span>
            </div>
            @endforeach
            <div class="flex items-center justify-between p-4 bg-green-50 rounded-xl border border-green-200 mt-4">
                <span class="font-bold text-green-800">TOTAL ALOKASI</span>
                <span class="font-bold text-green-800 text-lg">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
            </div>
        </div>
        @else
        <p class="text-center text-gray-400 py-8">Belum ada data alokasi pada periode ini</p>
        @endif
    </div>
</div>
@endsection
