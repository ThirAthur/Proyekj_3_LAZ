@extends('layouts.app')
@section('title', 'Catat Penerimaan Dana')
@section('page-title', 'Catat Penerimaan Dana')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7">
        <form method="POST" action="{{ route('transactions.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">No Bukti *</label>
                    <input type="text" name="receipt_number" value="{{ old('receipt_number', $nextNo) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 focus:ring-2 focus:ring-green-100 outline-none font-mono">
                    @error('receipt_number')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal *</label>
                    <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 focus:ring-2 focus:ring-green-100 outline-none">
                    @error('date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Jenis Akun / COA *</label>
                <select name="coa_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 focus:ring-2 focus:ring-green-100 outline-none">
                    <option value="">Pilih Jenis Akun</option>
                    @foreach($coas as $coa)
                        <option value="{{ $coa->id }}" {{ old('coa_id') == $coa->id ? 'selected' : '' }}>
                            [{{ $coa->code }}] {{ $coa->name }}
                        </option>
                    @endforeach
                </select>
                @error('coa_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Muzaki / Donatur</label>
                <select name="muzaki_id" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 focus:ring-2 focus:ring-green-100 outline-none mb-2">
                    <option value="">— Pilih dari daftar, atau isi nama di bawah —</option>
                    @foreach($muzakis as $muzaki)
                        <option value="{{ $muzaki->id }}" {{ old('muzaki_id') == $muzaki->id ? 'selected' : '' }}>
                            {{ $muzaki->name }}
                        </option>
                    @endforeach
                </select>
                <input type="text" name="muzaki_name" value="{{ old('muzaki_name') }}"
                       placeholder="Atau ketik nama baru muzaki/donatur..."
                       class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 focus:ring-2 focus:ring-green-100 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Program (jika infaq terikat)</label>
                <select name="program_id" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 focus:ring-2 focus:ring-green-100 outline-none">
                    <option value="">— Tidak ada program khusus —</option>
                    @foreach($programs as $program)
                        <option value="{{ $program->id }}" {{ old('program_id') == $program->id ? 'selected' : '' }}>
                            {{ $program->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Jumlah (Rp) *</label>
                    <input type="text" inputmode="decimal" data-rupiah-input name="amount" value="{{ old('amount') }}" placeholder="0,00" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 focus:ring-2 focus:ring-green-100 outline-none">
                    @error('amount')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Cara Pembayaran *</label>
                    <select name="payment_method" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 focus:ring-2 focus:ring-green-100 outline-none">
                        <option value="tunai" {{ old('payment_method')=='tunai'?'selected':'' }}>Tunai</option>
                        <option value="transfer" {{ old('payment_method')=='transfer'?'selected':'' }}>Transfer Bank</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Keterangan</label>
                <textarea name="description" rows="3" placeholder="Contoh: PEN. INFAQ UMUM AN H DEDI S"
                          class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 focus:ring-2 focus:ring-green-100 outline-none resize-none">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Klasifikasi</label>
                <input type="text" name="classification" value="{{ old('classification') }}"
                       placeholder="Contoh: ZAKAT MAL INDIVIDU"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 focus:ring-2 focus:ring-green-100 outline-none">
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('transactions.index') }}"
                   class="px-5 py-2.5 text-sm text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition font-medium">Batal</a>
                <button type="submit"
                        class="px-6 py-2.5 bg-green-700 hover:bg-green-800 text-white text-sm rounded-xl transition font-semibold">
                    Simpan & Hitung Alokasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
