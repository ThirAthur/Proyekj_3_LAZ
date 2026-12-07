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
                <h2 class="text-2xl font-bold text-gray-900 font-mono">{{ $transaction->receipt_number }}</h2>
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
            <span>Dicatat oleh: {{ $transaction->recordedBy?->name ?? '—' }} &bull; {{ $transaction->created_at->format('d/m/Y H:i') }}</span>
            <div class="flex items-center gap-3">
                <a href="{{ route('transactions.edit', $transaction) }}"
                   class="text-yellow-600 hover:text-yellow-800 font-semibold text-xs">Edit</a>
                <form method="POST" action="{{ route('transactions.destroy', $transaction) }}"
                      onsubmit="return confirm('Hapus transaksi ini?')">
                    @csrf @method('DELETE')
                    <button class="text-red-500 hover:text-red-700 font-semibold text-xs">Hapus</button>
                </form>
            </div>
        </div>
    </div>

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
