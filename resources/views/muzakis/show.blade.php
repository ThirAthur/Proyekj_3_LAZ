@extends('layouts.app')
@section('title', $muzaki->name)
@section('page-title', $muzaki->name)
@section('content')
<div class="max-w-3xl space-y-5">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7">
        <div class="flex justify-between items-start mb-5">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700 mb-2">{{ ucfirst($muzaki->type) }}</span>
                <h2 class="text-xl font-bold text-gray-900">{{ $muzaki->name }}</h2>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-400">Total Donasi</p>
                <p class="text-2xl font-bold text-green-700">Rp {{ number_format($totalDonasi, 0, ',', '.') }}</p>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4 text-sm">
            @if($muzaki->phone)
            <div><p class="text-xs text-gray-400 mb-0.5">No. Telepon</p><p class="font-medium">{{ $muzaki->phone }}</p></div>
            @endif
            @if($muzaki->identity_number)
            <div><p class="text-xs text-gray-400 mb-0.5">NIK / NPWP</p><p class="font-medium">{{ $muzaki->identity_number }}</p></div>
            @endif
            @if($muzaki->address)
            <div class="col-span-2"><p class="text-xs text-gray-400 mb-0.5">Alamat</p><p class="font-medium">{{ $muzaki->address }}</p></div>
            @endif
        </div>
        @role('penghimpun')
        <div class="mt-5 pt-5 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('muzakis.edit', $muzaki) }}"
               class="px-4 py-2 text-xs font-semibold text-yellow-700 bg-yellow-100 hover:bg-yellow-200 rounded-xl transition">Edit</a>
            <form method="POST" action="{{ route('muzakis.destroy', $muzaki) }}" onsubmit="return confirm('Hapus muzaki ini?')">
                @csrf @method('DELETE')
                <button class="px-4 py-2 text-xs font-semibold text-red-700 bg-red-100 hover:bg-red-200 rounded-xl transition">Hapus</button>
            </form>
        </div>
        @endrole
    </div>
    @if($muzaki->transactions->count())
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">Riwayat Transaksi</h3>
        <div class="space-y-2">
            @foreach($muzaki->transactions as $tx)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $tx->coa?->name }}</p>
                    <p class="text-xs text-gray-400">{{ $tx->receipt_number }} &bull; {{ $tx->date->format('d/m/Y') }}</p>
                </div>
                <span class="font-bold text-green-700">Rp {{ number_format($tx->amount, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
