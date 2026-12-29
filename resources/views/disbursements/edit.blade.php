@extends('layouts.app')
@section('title', 'Edit Penyaluran')
@section('page-title', 'Edit Penyaluran Dana')
@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7">
        <form method="POST" action="{{ route('disbursements.update', $disbursement) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">No Bukti *</label>
                    <input type="text" name="voucher_number" value="{{ old('voucher_number', $disbursement->voucher_number) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none font-mono">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal Penyerahan *</label>
                    <input type="date" name="date" value="{{ old('date', $disbursement->date->format('Y-m-d')) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Program *</label>
                    <select name="program_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none">
                        @foreach($programs as $prog)
                        <option value="{{ $prog->id }}" {{ $disbursement->program_id==$prog->id?'selected':'' }}>{{ $prog->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kode Program</label>
                    <input type="text" name="program_code" value="{{ old('program_code', $disbursement->program_code) }}" maxlength="50"
                           placeholder="Contoh: PRG-01"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none font-mono">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Tipe Program</label>
                <select name="program_type" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none">
                    <option value="">— Pilih Tipe Program —</option>
                    <option value="langsung" {{ old('program_type', $disbursement->program_type) === 'langsung' ? 'selected' : '' }}>Langsung</option>
                    <option value="tidak_langsung" {{ old('program_type', $disbursement->program_type) === 'tidak_langsung' ? 'selected' : '' }}>Tidak Langsung</option>
                </select>
            </div>
            <x-fund-classification-picker
                mode="out"
                :coas="$coas"
                :selected-classification="old('classification', $disbursement->classification ?? '')"
                :selected-coa-id="old('coa_id', $disbursement->coa_id)" />
            @include('disbursements._mustahik-fields', ['disbursement' => $disbursement])
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Jumlah (Rp) *</label>
                    <input type="text" inputmode="decimal" data-rupiah-input name="amount" value="{{ old('amount', $disbursement->amount) }}" placeholder="0,00" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Cara Bayar</label>
                    <select name="payment_method" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none">
                        <option value="tunai" {{ $disbursement->payment_method=='tunai'?'selected':'' }}>Tunai</option>
                        <option value="transfer" {{ $disbursement->payment_method=='transfer'?'selected':'' }}>Transfer</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Keterangan</label>
                <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none resize-none">{{ old('description', $disbursement->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Bukti Penyaluran (Opsional)</label>
                @if($disbursement->proof_path)
                <p class="text-xs text-gray-500 mb-1.5">
                    Bukti saat ini:
                    <a href="{{ $disbursement->proof_url }}" target="_blank" class="text-green-700 font-semibold hover:underline">Lihat lampiran</a>
                </p>
                @endif
                <input type="file" name="proof_file" accept=".jpg,.jpeg,.png,.pdf"
                       class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-yellow-50 file:text-yellow-800 hover:file:bg-yellow-100 border border-gray-300 rounded-xl p-1.5">
                <p class="text-xs text-gray-400 mt-1">Format: JPG, JPEG, PNG, atau PDF (maks. 5 MB). Kosongkan jika tidak ingin mengganti.</p>
                @error('proof_file')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('disbursements.show', $disbursement) }}"
                   class="px-5 py-2.5 text-sm text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition font-medium">Batal</a>
                <button type="submit"
                        class="px-6 py-2.5 bg-green-700 hover:bg-green-800 text-white text-sm rounded-xl transition font-semibold">Perbarui</button>
            </div>
        </form>
    </div>
</div>
@endsection
