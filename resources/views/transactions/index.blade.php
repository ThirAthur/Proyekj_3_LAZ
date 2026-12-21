@extends('layouts.app')
@section('title', 'Penerimaan Dana')
@section('page-title', 'Penerimaan Dana')

@section('content')
{{-- Quick Status Tabs --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <div class="flex flex-wrap gap-2">
        @foreach(['' => 'Semua', 'pending' => 'Menunggu Verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'] as $st => $label)
        <a href="{{ route('transactions.index', array_filter(array_merge(request()->except('page'), ['verification_status' => $st ?: null]))) }}"
           class="px-3.5 py-1.5 text-xs font-semibold rounded-full border transition
           {{ request('verification_status', '') === $st ? 'bg-green-700 text-white border-green-700' : 'bg-white text-gray-600 border-gray-200 hover:border-green-400' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>
    @role('penghimpun')
    <a href="{{ route('transactions.create') }}"
       class="px-4 py-2 bg-yellow-400 text-green-900 text-sm rounded-xl hover:bg-yellow-500 transition font-semibold flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Catat Penerimaan
    </a>
    @endrole
</div>

{{-- Filter --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-4">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        @if(request('verification_status'))
            <input type="hidden" name="verification_status" value="{{ request('verification_status') }}">
        @endif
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
                    <td class="px-4 py-2.5 font-mono text-xs text-gray-500 font-medium whitespace-nowrap">{{ $tx->receipt_number }}</td>
                    <td class="px-4 py-2.5 text-gray-700 whitespace-nowrap">{{ $tx->date->format('d/m/Y') }}</td>
                    <td class="px-4 py-2.5 text-gray-800 font-medium">{{ $tx->muzaki?->name ?? '—' }}</td>
                    <td class="px-4 py-2.5">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold
                            {{ $tx->coa?->fund_type === 'zakat' ? 'bg-green-100 text-green-700' : ($tx->coa?->fund_type === 'infaq_umum' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700') }}">
                            {{ $tx->coa?->name ?? '—' }}
                        </span>
                    </td>
                    <td class="px-4 py-2.5 text-gray-500 max-w-xs truncate">{{ $tx->description ?? '—' }}</td>
                    <td class="px-4 py-2.5 whitespace-nowrap">
                        <span class="text-xs {{ $tx->payment_method === 'transfer' ? 'text-blue-600' : 'text-gray-500' }}">
                            {{ ucfirst($tx->payment_method) }}
                        </span>
                    </td>
                    <td class="px-4 py-2.5 whitespace-nowrap">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold
                            {{ $tx->verification_color === 'green' ? 'bg-green-100 text-green-700' : ($tx->verification_color === 'red' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                            {{ $tx->verification_label }}
                        </span>
                        @if($tx->isRejected() && $tx->verification_note)
                        <p class="text-[11px] text-red-600 mt-0.5 max-w-[180px] truncate" title="{{ $tx->verification_note }}">
                            {{ $tx->verification_note }}
                        </p>
                        @endif
                    </td>
                    <td class="px-4 py-2.5 text-right font-bold text-green-700 whitespace-nowrap">
                        Rp {{ number_format($tx->amount, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-2.5 text-center whitespace-nowrap">
                        <div class="flex items-center justify-center gap-2">
                            @role('keuangan')
                            @if(! $tx->isVerified())
                            <form method="POST" action="{{ route('transactions.verify', $tx) }}" class="inline">
                                @csrf
                                <button type="submit"
                                        class="px-2.5 py-1 bg-green-700 text-white text-xs font-semibold rounded-lg hover:bg-green-800 transition">
                                    Verifikasi
                                </button>
                            </form>
                            <button type="button"
                                    onclick="openRejectModal('{{ route('transactions.reject', $tx) }}', '{{ $tx->receipt_number }}')"
                                    class="px-2.5 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-lg hover:bg-red-200 transition">
                                Tolak
                            </button>
                            @endif
                            @endrole
                            @role('penghimpun')
                            @if(! $tx->isVerified())
                            <a href="{{ route('transactions.edit', $tx) }}"
                               class="text-yellow-600 hover:text-yellow-800 font-semibold text-xs hover:underline">Edit</a>
                            <form method="POST" action="{{ route('transactions.destroy', $tx) }}" class="inline"
                                  onsubmit="return confirm('Hapus transaksi {{ $tx->receipt_number }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-semibold text-xs hover:underline">Hapus</button>
                            </form>
                            @endif
                            @endrole
                            @if($tx->proof_path)
                            <a href="{{ $tx->proof_url }}" target="_blank"
                               class="text-blue-600 hover:text-blue-800 font-medium text-xs hover:underline">Bukti</a>
                            @endif
                            <a href="{{ route('transactions.show', $tx) }}"
                               class="text-green-700 hover:text-green-900 font-medium text-xs hover:underline">Detail</a>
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

@role('keuangan')
{{-- Modal Tolak Transaksi --}}
<div id="reject-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="bg-white rounded-2xl shadow-lg max-w-md w-full p-6">
        <h3 class="text-base font-bold text-gray-900 mb-1">Tolak Transaksi <span id="reject-receipt" class="font-mono text-red-600"></span></h3>
        <p class="text-xs text-gray-500 mb-4">Masukkan alasan penolakan agar penghimpun dapat memperbaikinya.</p>
        <form id="reject-modal-form" method="POST" action="">
            @csrf
            <textarea name="verification_note" required rows="3" placeholder="Alasan penolakan transaksi..."
                      class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-red-500 outline-none resize-none mb-4"></textarea>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeRejectModal()"
                        class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-semibold rounded-xl hover:bg-gray-200 transition">Batal</button>
                <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-xl hover:bg-red-700 transition">Konfirmasi Tolak</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openRejectModal(actionUrl, receiptNo) {
        const modal = document.getElementById('reject-modal');
        document.getElementById('reject-modal-form').action = actionUrl;
        document.getElementById('reject-receipt').textContent = receiptNo;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    function closeRejectModal() {
        const modal = document.getElementById('reject-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
@endrole
@endsection
