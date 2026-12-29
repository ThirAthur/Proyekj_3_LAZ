@extends('layouts.app')
@section('title', 'Edit Transaksi')
@section('page-title', 'Edit Penerimaan Dana')
@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7">
        <form method="POST" action="{{ route('transactions.update', $transaction) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">No Bukti *</label>
                    <input type="text" name="receipt_number" value="{{ old('receipt_number', $transaction->receipt_number) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none font-mono">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal *</label>
                    <input type="date" name="date" value="{{ old('date', $transaction->date->format('Y-m-d')) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none">
                </div>
            </div>
            <x-fund-classification-picker
                mode="in"
                :coas="$coas"
                :selected-classification="old('classification', $transaction->classification ?? '')"
                :selected-coa-id="old('coa_id', $transaction->coa_id)" />
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Muzaki/Donatur</label>
                <select name="muzaki_id" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none">
                    <option value="">—</option>
                    @foreach($muzakis as $m)
                        <option value="{{ $m->id }}" {{ $transaction->muzaki_id == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">NIK Donatur <span class="text-xs font-normal text-gray-400">(Opsional)</span></label>
                <input type="text" name="donor_nik" value="{{ old('donor_nik', $transaction->donor_nik) }}" maxlength="20"
                       placeholder="Boleh dikosongkan"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none font-mono">
                @error('donor_nik')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Jumlah (Rp) *</label>
                    <input type="text" inputmode="decimal" data-rupiah-input name="amount" value="{{ old('amount', $transaction->amount) }}" placeholder="0,00" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Cara Bayar *</label>
                    <select name="payment_method" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none">
                        <option value="tunai" {{ $transaction->payment_method=='tunai'?'selected':'' }}>Tunai</option>
                        <option value="transfer" {{ $transaction->payment_method=='transfer'?'selected':'' }}>Transfer</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Keterangan</label>
                <textarea name="description" rows="3"
                          class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none resize-none">{{ old('description', $transaction->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Bukti Transaksi (Opsional)</label>
                @if($transaction->proof_path)
                <p class="text-xs text-gray-500 mb-1.5">
                    Bukti saat ini:
                    <a href="{{ $transaction->proof_url }}" target="_blank" class="text-green-700 font-semibold hover:underline">Lihat lampiran</a>
                </p>
                @endif
                <input type="file" name="proof_file" accept=".jpg,.jpeg,.png,.pdf"
                       class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 border border-gray-300 rounded-xl p-1.5">
                <p class="text-xs text-gray-400 mt-1">Format: JPG, JPEG, PNG, atau PDF (maks. 5 MB). Kosongkan jika tidak ingin mengganti.</p>
                @error('proof_file')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('transactions.show', $transaction) }}"
                   class="px-5 py-2.5 text-sm text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition font-medium">Batal</a>
                <button type="submit"
                        class="px-6 py-2.5 bg-green-700 hover:bg-green-800 text-white text-sm rounded-xl transition font-semibold">Perbarui</button>
            </div>
        </form>
    </div>
</div>
@endsection
