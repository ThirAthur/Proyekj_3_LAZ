@props(['disbursement' => null])

<div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-4">
    <p class="text-xs font-semibold text-green-800 uppercase tracking-wide">Data Mustahik / Penerima Manfaat</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Mustahik / Penerima *</label>
            <input type="text" name="recipient_name" value="{{ old('recipient_name', $disbursement?->recipient_name) }}" required
                   class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white text-sm focus:border-green-500 outline-none">
            @error('recipient_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">NIK <span class="text-xs font-normal text-gray-400">(Opsional)</span></label>
            <input type="text" name="recipient_nik" value="{{ old('recipient_nik', $disbursement?->recipient_nik) }}" maxlength="20"
                   placeholder="16 digit NIK (boleh dikosongkan)"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white text-sm focus:border-green-500 outline-none font-mono">
            @error('recipient_nik')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">No. Kartu Keluarga</label>
            <input type="text" name="recipient_kk" value="{{ old('recipient_kk', $disbursement?->recipient_kk) }}" maxlength="20"
                   placeholder="16 digit No. KK"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white text-sm focus:border-green-500 outline-none font-mono">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal Lahir</label>
            <input type="date" name="birth_date" value="{{ old('birth_date', $disbursement?->birth_date?->format('Y-m-d')) }}"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white text-sm focus:border-green-500 outline-none">
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Gender</label>
                <select name="gender" class="w-full px-3 py-2.5 rounded-xl border border-gray-300 bg-white text-sm focus:border-green-500 outline-none">
                    <option value="">—</option>
                    <option value="L" {{ old('gender', $disbursement?->gender) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('gender', $disbursement?->gender) === 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Agama</label>
                <select name="religion" class="w-full px-3 py-2.5 rounded-xl border border-gray-300 bg-white text-sm focus:border-green-500 outline-none">
                    <option value="">—</option>
                    @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Lainnya'] as $agm)
                    <option value="{{ $agm }}" {{ old('religion', $disbursement?->religion) === $agm ? 'selected' : '' }}>{{ $agm }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Alamat KTP</label>
            <textarea name="ktp_address" rows="2" placeholder="Alamat sesuai KTP"
                      class="w-full px-3.5 py-2 rounded-xl border border-gray-300 bg-white text-sm focus:border-green-500 outline-none resize-none">{{ old('ktp_address', $disbursement?->ktp_address) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Kelurahan KTP</label>
            <input type="text" name="ktp_subdistrict" value="{{ old('ktp_subdistrict', $disbursement?->ktp_subdistrict) }}"
                   placeholder="Nama kelurahan/desa"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white text-sm focus:border-green-500 outline-none">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Alamat Domisili</label>
            <textarea name="domicile_address" rows="2" placeholder="Alamat tempat tinggal saat ini"
                      class="w-full px-3.5 py-2 rounded-xl border border-gray-300 bg-white text-sm focus:border-green-500 outline-none resize-none">{{ old('domicile_address', $disbursement?->domicile_address) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Kelurahan Domisili</label>
            <input type="text" name="domicile_subdistrict" value="{{ old('domicile_subdistrict', $disbursement?->domicile_subdistrict) }}"
                   placeholder="Nama kelurahan/desa"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white text-sm focus:border-green-500 outline-none">
        </div>
    </div>
</div>
