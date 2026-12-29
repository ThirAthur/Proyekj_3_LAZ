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
            <div><p class="text-xs text-gray-400 mb-0.5">Tgl Penyerahan</p><p class="font-medium">{{ $disbursement->date->format('d F Y') }}</p></div>
            <div><p class="text-xs text-gray-400 mb-0.5">Program</p><p class="font-medium">{{ $disbursement->program?->name ?? '—' }}</p></div>
            <div><p class="text-xs text-gray-400 mb-0.5">Kode Program</p><p class="font-medium font-mono">{{ $disbursement->program_code ?: '—' }}</p></div>
            <div><p class="text-xs text-gray-400 mb-0.5">Tipe Program</p><p class="font-medium">{{ $disbursement->program_type_label }}</p></div>
            <div><p class="text-xs text-gray-400 mb-0.5">Nama Mustahik</p><p class="font-medium">{{ $disbursement->recipient_name }}</p></div>
            <div><p class="text-xs text-gray-400 mb-0.5">No. Kartu Keluarga</p><p class="font-medium font-mono">{{ $disbursement->recipient_kk ?: '—' }}</p></div>
            <div><p class="text-xs text-gray-400 mb-0.5">NIK</p><p class="font-medium font-mono">{{ $disbursement->recipient_nik ?: '—' }}</p></div>
            <div><p class="text-xs text-gray-400 mb-0.5">Tanggal Lahir</p><p class="font-medium">{{ $disbursement->birth_date?->format('d F Y') ?: '—' }}</p></div>
            <div><p class="text-xs text-gray-400 mb-0.5">Gender</p><p class="font-medium">{{ $disbursement->gender_label }}</p></div>
            <div><p class="text-xs text-gray-400 mb-0.5">Agama</p><p class="font-medium">{{ $disbursement->religion ?: '—' }}</p></div>
            <div><p class="text-xs text-gray-400 mb-0.5">Alamat KTP</p><p class="font-medium">{{ $disbursement->ktp_address ?: '—' }}</p></div>
            <div><p class="text-xs text-gray-400 mb-0.5">Kelurahan KTP</p><p class="font-medium">{{ $disbursement->ktp_subdistrict ?: '—' }}</p></div>
            <div><p class="text-xs text-gray-400 mb-0.5">Alamat Domisili</p><p class="font-medium">{{ $disbursement->domicile_address ?: '—' }}</p></div>
            <div><p class="text-xs text-gray-400 mb-0.5">Kelurahan Domisili</p><p class="font-medium">{{ $disbursement->domicile_subdistrict ?: '—' }}</p></div>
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

    @if($disbursement->proof_path)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7 mt-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-semibold text-gray-700">Bukti Lampiran</h3>
            <a href="{{ $disbursement->proof_url }}" target="_blank"
               class="text-xs font-semibold text-green-700 hover:underline">Buka di tab baru &rarr;</a>
        </div>
        @if($disbursement->isProofPdf())
            <a href="{{ $disbursement->proof_url }}" target="_blank"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-red-50 text-red-700 rounded-xl text-sm font-semibold hover:bg-red-100 transition">
                Lihat Dokumen PDF
            </a>
        @else
            <a href="{{ $disbursement->proof_url }}" target="_blank">
                <img src="{{ $disbursement->proof_url }}" alt="Bukti Penyaluran {{ $disbursement->voucher_number }}"
                     class="max-h-96 rounded-xl border border-gray-200 object-contain">
            </a>
        @endif
    </div>
    @endif
</div>
@endsection
