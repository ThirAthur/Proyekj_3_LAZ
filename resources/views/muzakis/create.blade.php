@extends('layouts.app')
@section('title', 'Tambah Muzaki')
@section('page-title', 'Tambah Muzaki / Donatur')
@section('content')
<div class="max-w-lg">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7">
        <form method="POST" action="{{ route('muzakis.store') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none">
            </div>
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Tipe *</label>
                    <select name="type" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none">
                        <option value="individu" {{ old('type')=='individu'?'selected':'' }}>Individu</option>
                        <option value="lembaga" {{ old('type')=='lembaga'?'selected':'' }}>Lembaga</option>
                        <option value="perusahaan" {{ old('type')=='perusahaan'?'selected':'' }}>Perusahaan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Alamat</label>
                <textarea name="address" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none resize-none">{{ old('address') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">NIK / NPWP</label>
                <input type="text" name="identity_number" value="{{ old('identity_number') }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-green-500 outline-none">
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('muzakis.index') }}"
                   class="px-5 py-2.5 text-sm text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition font-medium">Batal</a>
                <button type="submit"
                        class="px-6 py-2.5 bg-green-700 hover:bg-green-800 text-white text-sm rounded-xl transition font-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
