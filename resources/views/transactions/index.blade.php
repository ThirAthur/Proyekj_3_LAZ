@extends('layouts.app')
@section('title', 'Penerimaan Dana')
@section('page-title', 'Penerimaan Dana')

@section('content')
{{-- Filter + Actions --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-5">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-48">
            <label class="block text-xs font-medium text-gray-500 mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="No bukti, muzaki, keterangan…"
                   class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm focus:border-green-500 focus:ring-2 focus:ring-green-100 outline-none">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Jenis Dana</label>
            <select name="fund_type" class="px-3 py-2 rounded-xl border border-gray-200 text-sm focus:border-green-500 outline-none">
                <option value="">Semua</option>
                <option value="zakat" {{ request('fund_type')=='zakat'?'selected':'' }}>Zakat</option>
                <option value="infaq_umum" {{ request('fund_type')=='infaq_umum'?'selected':'' }}>Infaq Umum</option>
                <option value="infaq_terikat" {{ request('fund_type')=='infaq_terikat'?'selected':'' }}>Infaq Terikat</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
            <select name="verification_status" class="px-3 py-2 rounded-xl border border-gray-200 text-sm focus:border-green-500 outline-none">
                <option value="">Semua</option>
                <option value="pending" {{ request('verification_status')=='pending'?'selected':'' }}>Menunggu Verifikasi</option>
                <option value="verified" {{ request('verification_status')=='verified'?'selected':'' }}>Terverifikasi</option>
                <option value="rejected" {{ request('verification_status')=='rejected'?'selected':'' }}>Ditolak</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                   class="px-3 py-2 rounded-xl border border-gray-200 text-sm focus:border-green-500 outline-none">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}"
                   class="px-3 py-2 rounded-xl border border-gray-200 text-sm focus:border-green-500 outline-none">
        </div>
        <button type="submit"
                class="px-4 py-2 bg-green-700 text-white text-sm rounded-xl hover:bg-green-800 transition font-medium">Filter</button>
        <a href="{{ route('transactions.index') }}"
           class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-xl hover:bg-gray-200 transition font-medium">Reset</a>
        @role('penghimpun')
        <a href="{{ route('transactions.create') }}"
           class="ml-auto px-4 py-2 bg-yellow-400 text-green-900 text-sm rounded-xl hover:bg-yellow-500 transition font-semibold flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Catat Penerimaan
        </a>
        @endrole
    </form>
</div>

{{-- Table --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-green-50">
                <tr class="text-xs font-semibold text-green-800 uppercase tracking-wide">
                    <th class="px-5 py-3 text-left">No Bukti</th>
                    <th class="px-5 py-3 text-left">Tanggal</th>
                    <th class="px-5 py-3 text-left">Muzaki/Donatur</th>
                    <th class="px-5 py-3 text-left">Jenis Dana</th>
                    <th class="px-5 py-3 text-left">Keterangan</th>
                    <th class="px-5 py-3 text-left">Cara Bayar</th>
                    <th class="px-5 py-3 text-left">Status</th>
                    <th class="px-5 py-3 text-right">Jumlah</th>
                    <th class="px-5 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($transactions as $tx)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 font-mono text-xs text-gray-500 font-medium">{{ $tx->receipt_number }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $tx->date->format('d/m/Y') }}</td>
                    <td class="px-5 py-3 text-gray-800 font-medium">{{ $tx->muzaki?->name ?? '—' }}</td>
                    <td class="px-5 py-3">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold
                            {{ $tx->coa?->fund_type === 'zakat' ? 'bg-green-100 text-green-700' : ($tx->coa?->fund_type === 'infaq_umum' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700') }}">
                            {{ $tx->coa?->name ?? '—' }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-gray-500 max-w-xs truncate">{{ $tx->description ?? '—' }}</td>
                    <td class="px-5 py-3">
                        <span class="text-xs {{ $tx->payment_method === 'transfer' ? 'text-blue-600' : 'text-gray-500' }}">
                            {{ ucfirst($tx->payment_method) }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold
                            {{ $tx->verification_color === 'green' ? 'bg-green-100 text-green-700' : ($tx->verification_color === 'red' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                            {{ $tx->verification_label }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-right font-bold text-green-700">
                        Rp {{ number_format($tx->amount, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('transactions.show', $tx) }}"
                               class="text-green-700 hover:text-green-900 font-medium text-xs hover:underline">Detail</a>
                            @role('penghimpun')
                            @if(! $tx->isVerified())
                            <a href="{{ route('transactions.edit', $tx) }}"
                               class="text-yellow-600 hover:text-yellow-800 font-medium text-xs hover:underline">Edit</a>
                            @endif
                            @endrole
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-5 py-12 text-center text-gray-400">
                        <svg class="w-10 h-10 mx-auto mb-2 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0H4"/>
                        </svg>
                        Belum ada data penerimaan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $transactions->links() }}
    </div>
    @endif
</div>
@endsection
