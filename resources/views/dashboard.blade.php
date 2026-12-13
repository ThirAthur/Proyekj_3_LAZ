@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
{{-- Stats row --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Penerimaan Bulan Ini</p>
        <p class="text-2xl font-bold text-green-700 mt-1">Rp {{ number_format($totalMasukBulan, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ now()->translatedFormat('F Y') }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Penyaluran Bulan Ini</p>
        <p class="text-2xl font-bold text-yellow-600 mt-1">Rp {{ number_format($totalKeluarBulan, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ now()->translatedFormat('F Y') }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total Penerimaan {{ now()->year }}</p>
        <p class="text-2xl font-bold text-green-800 mt-1">Rp {{ number_format($totalMasukTahun, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1">Tahun {{ now()->year }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Saldo Dana</p>
        <p class="text-2xl font-bold {{ $saldo >= 0 ? 'text-green-700' : 'text-red-600' }} mt-1">
            Rp {{ number_format($saldo, 0, ',', '.') }}
        </p>
        <p class="text-xs text-gray-400 mt-1">Penerimaan - Penyaluran</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    {{-- Chart --}}
    <div class="lg:col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">Tren Penerimaan & Penyaluran (6 Bulan)</h3>
        <div class="relative h-48">
            <canvas id="trendChart"></canvas>
        </div>
    </div>

    {{-- Penerimaan per jenis --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">Penerimaan per Jenis Dana</h3>
        @php
            $fundLabels = ['zakat' => 'Zakat', 'infaq_umum' => 'Infaq Umum', 'infaq_terikat' => 'Infaq Terikat', 'amil' => 'Amil', 'lainnya' => 'Lainnya'];
            $fundColors = ['zakat' => 'bg-green-500', 'infaq_umum' => 'bg-yellow-400', 'infaq_terikat' => 'bg-green-300', 'amil' => 'bg-yellow-200', 'lainnya' => 'bg-gray-300'];
        @endphp
        @forelse($penerimaanPerJenis as $type => $total)
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full {{ $fundColors[$type] ?? 'bg-gray-400' }}"></span>
                    <span class="text-sm text-gray-600">{{ $fundLabels[$type] ?? $type }}</span>
                </div>
                <span class="text-sm font-semibold text-gray-800">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        @empty
            <p class="text-sm text-gray-400 text-center py-4">Belum ada data bulan ini</p>
        @endforelse
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Program menunggu persetujuan --}}
    @if(auth()->user()->hasRole('ketua') && $pendingPrograms->count())
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-yellow-200">
        <div class="flex items-center gap-2 mb-4">
            <span class="w-2.5 h-2.5 rounded-full bg-yellow-400 animate-pulse"></span>
            <h3 class="text-sm font-semibold text-gray-700">Program Menunggu Persetujuan</h3>
            <span class="ml-auto bg-yellow-100 text-yellow-700 text-xs font-semibold px-2 py-0.5 rounded-full">{{ $pendingPrograms->count() }}</span>
        </div>
        <div class="space-y-3">
            @foreach($pendingPrograms as $prog)
            <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-xl">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $prog->name }}</p>
                    <p class="text-xs text-gray-500">{{ ucfirst($prog->category) }} &bull; Rp {{ number_format($prog->target_fund, 0, ',', '.') }}</p>
                </div>
                <a href="{{ route('programs.show', $prog) }}"
                   class="text-xs text-green-700 font-semibold hover:underline">Review</a>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Transaksi terbaru --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 {{ auth()->user()->hasRole('ketua') && $pendingPrograms->count() ? '' : 'lg:col-span-2' }}">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-semibold text-gray-700">Penerimaan Terbaru</h3>
            <a href="{{ route('transactions.index') }}" class="text-xs text-green-700 hover:underline font-medium">Lihat semua →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-xs text-gray-400 border-b border-gray-100">
                        <th class="pb-2 text-left font-medium">No Bukti</th>
                        <th class="pb-2 text-left font-medium">Muzaki</th>
                        <th class="pb-2 text-left font-medium">Jenis</th>
                        <th class="pb-2 text-right font-medium">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($recentTransactions as $tx)
                    <tr class="hover:bg-gray-50">
                        <td class="py-2.5 font-mono text-xs text-gray-500">{{ $tx->receipt_number }}</td>
                        <td class="py-2.5 text-gray-700">{{ $tx->muzaki?->name ?? '—' }}</td>
                        <td class="py-2.5">
                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium
                                {{ $tx->coa?->fund_type === 'zakat' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $tx->coa?->name ?? '—' }}
                            </span>
                        </td>
                        <td class="py-2.5 text-right font-semibold text-green-700">
                            Rp {{ number_format($tx->amount, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="py-6 text-center text-gray-400">Belum ada transaksi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('trendChart');
if (ctx) {
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_column($chartData, 'label')) !!},
            datasets: [
                {
                    label: 'Penerimaan',
                    data: {!! json_encode(array_column($chartData, 'masuk')) !!},
                    backgroundColor: '#16a34a',
                    borderRadius: 6,
                },
                {
                    label: 'Penyaluran',
                    data: {!! json_encode(array_column($chartData, 'keluar')) !!},
                    backgroundColor: '#f59e0b',
                    borderRadius: 6,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'top', labels: { font: { size: 11 } } } },
            scales: {
                y: { ticks: { callback: v => 'Rp ' + (v/1000).toFixed(0) + 'K', font: { size: 10 } }, grid: { color: '#f3f4f6' } },
                x: { grid: { display: false }, ticks: { font: { size: 10 } } }
            }
        }
    });
}
</script>
@endpush
