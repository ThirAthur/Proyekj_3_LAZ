@extends('layouts.app')
@section('title', 'Detail Transaksi ' . $transaction->receipt_number)
@section('page-title', 'Detail Penerimaan')

@section('content')
<div class="max-w-3xl space-y-5">
    {{-- Header card --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7">
        <div class="flex items-start justify-between mb-6">
            <div>
                <p class="text-xs text-gray-400 mb-1">No Bukti</p>
                <div class="flex items-center gap-3">
                    <h2 class="text-2xl font-bold text-gray-900 font-mono">{{ $transaction->receipt_number }}</h2>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                        {{ $transaction->verification_color === 'green' ? 'bg-green-100 text-green-700' : ($transaction->verification_color === 'red' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                        {{ $transaction->verification_label }}
                    </span>
                </div>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-400 mb-1">Jumlah</p>
                <p class="text-2xl font-bold text-green-700">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-5 text-sm">
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Tanggal</p>
                <p class="font-medium text-gray-800">{{ $transaction->date->format('d F Y') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Muzaki/Donatur</p>
                <p class="font-medium text-gray-800">{{ $transaction->muzaki?->name ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-0.5">NIK Donatur</p>
                <p class="font-medium font-mono text-gray-800">{{ $transaction->donor_nik ?: ($transaction->muzaki?->identity_number ?: '—') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Jenis Akun</p>
                <p class="font-medium text-gray-800">{{ $transaction->coa?->name ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Cara Bayar</p>
                <p class="font-medium text-gray-800">{{ ucfirst($transaction->payment_method) }}</p>
            </div>
            @if($transaction->program)
            <div class="col-span-2">
                <p class="text-xs text-gray-400 mb-0.5">Program</p>
                <p class="font-medium text-gray-800">{{ $transaction->program->name }}</p>
            </div>
            @endif
            @if($transaction->description)
            <div class="col-span-2">
                <p class="text-xs text-gray-400 mb-0.5">Keterangan</p>
                <p class="font-medium text-gray-800">{{ $transaction->description }}</p>
            </div>
            @endif
            @if($transaction->classification)
            <div class="col-span-2">
                <p class="text-xs text-gray-400 mb-0.5">Klasifikasi</p>
                <p class="font-medium text-gray-800">{{ $transaction->classification }}</p>
            </div>
            @endif
        </div>

        <div class="mt-5 pt-5 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
            <div>
                <span>Dicatat oleh: {{ $transaction->recordedBy?->name ?? '—' }} &bull; {{ $transaction->created_at->format('d/m/Y H:i') }}</span>
                @if($transaction->verifiedBy)
                <span class="block mt-1">
                    {{ $transaction->isRejected() ? 'Ditolak' : 'Diverifikasi' }} oleh: {{ $transaction->verifiedBy->name }}
                    @if($transaction->verified_at) &bull; {{ $transaction->verified_at->format('d/m/Y H:i') }} @endif
                </span>
                @endif
            </div>
            @role('penghimpun')
            @if(! $transaction->isVerified())
            <div class="flex items-center gap-3">
                <a href="{{ route('transactions.edit', $transaction) }}"
                   class="text-yellow-600 hover:text-yellow-800 font-semibold text-xs">Edit</a>
                <form method="POST" action="{{ route('transactions.destroy', $transaction) }}"
                      onsubmit="return confirm('Hapus transaksi ini?')">
                    @csrf @method('DELETE')
                    <button class="text-red-500 hover:text-red-700 font-semibold text-xs">Hapus</button>
                </form>
            </div>
            @endif
            @endrole
        </div>

        @if($transaction->isRejected() && $transaction->verification_note)
        <div class="p-4 bg-red-50 border border-red-200 rounded-xl mt-4">
            <p class="text-xs text-red-400 mb-0.5">Alasan Penolakan</p>
            <p class="text-sm text-red-700">{{ $transaction->verification_note }}</p>
        </div>
        @endif

        {{-- Verifikasi / Tolak (keuangan only, selama belum verified) --}}
        @role('keuangan')
        @if(! $transaction->isVerified())
        <div class="mt-5 border border-yellow-200 bg-yellow-50 rounded-xl p-4 flex items-center gap-4">
            <svg class="w-5 h-5 text-yellow-500 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
            </svg>
            <div class="flex-1">
                <p class="text-sm font-semibold text-yellow-800">
                    {{ $transaction->isRejected() ? 'Transaksi ditolak (dapat diverifikasi ulang jika sudah sesuai)' : 'Transaksi menunggu verifikasi keuangan' }}
                </p>
            </div>
            <form method="POST" action="{{ route('transactions.verify', $transaction) }}">
                @csrf
                <button class="px-4 py-2 bg-green-700 text-white text-sm font-semibold rounded-xl hover:bg-green-800 transition">Verifikasi</button>
            </form>
            <button type="button" onclick="document.getElementById('reject-tx-form').classList.toggle('hidden')"
                    class="px-4 py-2 bg-red-100 text-red-700 text-sm font-semibold rounded-xl hover:bg-red-200 transition">Tolak</button>
        </div>
        <form id="reject-tx-form" method="POST" action="{{ route('transactions.reject', $transaction) }}" class="hidden mt-3 space-y-3">
            @csrf
            <textarea name="verification_note" required rows="2" placeholder="Alasan penolakan transaksi..."
                      class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-red-500 outline-none resize-none"></textarea>
            <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm rounded-xl font-semibold hover:bg-red-700 transition">Konfirmasi Tolak</button>
        </form>
        @endif
        @endrole
    </div>

    {{-- Bukti Lampiran --}}
    @if($transaction->proof_path)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-semibold text-gray-700">Bukti Lampiran</h3>
            <a href="{{ $transaction->proof_url }}" target="_blank"
               class="text-xs font-semibold text-green-700 hover:underline">Buka di tab baru &rarr;</a>
        </div>
        @if($transaction->isProofPdf())
            <a href="{{ $transaction->proof_url }}" target="_blank"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-red-50 text-red-700 rounded-xl text-sm font-semibold hover:bg-red-100 transition">
                Lihat Dokumen PDF
            </a>
        @else
            <a href="{{ $transaction->proof_url }}" target="_blank">
                <img src="{{ $transaction->proof_url }}" alt="Bukti Transaksi {{ $transaction->receipt_number }}"
                     class="max-h-96 rounded-xl border border-gray-200 object-contain">
            </a>
        @endif
    </div>
    @endif

    {{-- Alokasi dana --}}
    @if($transaction->allocations->count())
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7">
        <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
            <span class="w-2 h-4 bg-green-500 rounded-full inline-block"></span>
            Alokasi Dana Otomatis
        </h3>
        <div class="space-y-2.5">
            @foreach($transaction->allocations as $alloc)
            <div class="flex items-center justify-between p-3 bg-green-50 rounded-xl">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-green-200 flex items-center justify-center text-green-800 text-xs font-bold">
                        {{ number_format($alloc->percentage, 0) }}%
                    </span>
                    <span class="text-sm text-gray-700">{{ $alloc->pos_name }}</span>
                </div>
                <span class="font-bold text-green-800">Rp {{ number_format($alloc->amount, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
