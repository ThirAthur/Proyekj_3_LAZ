@extends('layouts.app')
@section('title', 'Detail Penyaluran')
@section('page-title', 'Detail Penyaluran')
@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7">
        <div class="flex justify-between items-start mb-6">
            <div>
                <p class="text-xs text-gray-400">No Bukti</p>
                <h2 class="text-2xl font-bold font-mono text-gray-900">{{ $disbursement->voucher_number }}</h2>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-400">Jumlah</p>
                <p class="text-2xl font-bold text-yellow-600">Rp {{ number_format($disbursement->amount, 0, ',', '.') }}</p>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-5 text-sm">
            <div><p class="text-xs text-gray-400 mb-0.5">Tanggal</p><p class="font-medium">{{ $disbursement->date->format('d F Y') }}</p></div>
            <div><p class="text-xs text-gray-400 mb-0.5">Penerima</p><p class="font-medium">{{ $disbursement->recipient_name }}</p></div>
            <div><p class="text-xs text-gray-400 mb-0.5">Program</p><p class="font-medium">{{ $disbursement->program?->name ?? '—' }}</p></div>
            <div><p class="text-xs text-gray-400 mb-0.5">Jenis Akun</p><p class="font-medium">{{ $disbursement->coa?->name ?? '—' }}</p></div>
            <div><p class="text-xs text-gray-400 mb-0.5">Cara Bayar</p><p class="font-medium">{{ ucfirst($disbursement->payment_method) }}</p></div>
            <div><p class="text-xs text-gray-400 mb-0.5">Dicatat Oleh</p><p class="font-medium">{{ $disbursement->recordedBy?->name }}</p></div>
            @if($disbursement->classification)
            <div class="col-span-2"><p class="text-xs text-gray-400 mb-0.5">Klasifikasi</p><p class="font-medium">{{ $disbursement->classification }}</p></div>
            @endif
            @if($disbursement->description)
            <div class="col-span-2"><p class="text-xs text-gray-400 mb-0.5">Keterangan</p><p class="font-medium">{{ $disbursement->description }}</p></div>
            @endif
        </div>
        @role('penyalur')
        <div class="mt-5 pt-5 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('disbursements.edit', $disbursement) }}"
               class="px-4 py-2 text-xs font-semibold text-yellow-700 bg-yellow-100 hover:bg-yellow-200 rounded-xl transition">Edit</a>
            <form method="POST" action="{{ route('disbursements.destroy', $disbursement) }}" onsubmit="return confirm('Hapus?')">
                @csrf @method('DELETE')
                <button class="px-4 py-2 text-xs font-semibold text-red-700 bg-red-100 hover:bg-red-200 rounded-xl transition">Hapus</button>
            </form>
        </div>
        @endrole
    </div>
</div>
@endsection
