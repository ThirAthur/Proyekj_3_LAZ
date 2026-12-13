@extends('layouts.app')
@section('title', 'Edit Penyaluran')
@section('page-title', 'Edit Penyaluran Dana')
@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7">
        <form method="POST" action="{{ route('disbursements.update', $disbursement) }}" class="space-y-5">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">No Bukti *</label>
                    <input type="text" name="voucher_number" value="{{ old('voucher_number', $disbursement->voucher_number) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none font-mono">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal *</label>
                    <input type="date" name="date" value="{{ old('date', $disbursement->date->format('Y-m-d')) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Program *</label>
                <select name="program_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none">
                    @foreach($programs as $prog)
                    <option value="{{ $prog->id }}" {{ $disbursement->program_id==$prog->id?'selected':'' }}>{{ $prog->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Jenis Akun *</label>
                <select name="coa_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none">
                    @foreach($coas as $coa)
                    <option value="{{ $coa->id }}" {{ $disbursement->coa_id==$coa->id?'selected':'' }}>[{{ $coa->code }}] {{ $coa->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Penerima *</label>
                <input type="text" name="recipient_name" value="{{ old('recipient_name', $disbursement->recipient_name) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none">
            </div>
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
