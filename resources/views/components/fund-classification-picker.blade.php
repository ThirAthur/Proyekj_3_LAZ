@props([
    'mode' => 'in', // 'in' for penerimaan, 'out' for penyaluran
    'coas',
    'selectedClassification' => '',
    'selectedCoaId' => '',
])

@php
    $categories = config('laz_classifications.categories');
    $coaCodeMap = $coas->pluck('id', 'code');
@endphp

<div class="space-y-4 p-4 rounded-xl bg-green-50/60 border border-green-200" data-fund-picker data-mode="{{ $mode }}">
    <div>
        <label class="block text-sm font-medium text-green-900 mb-1.5">Kategori Zakat / Infaq *</label>
        <select data-fund-category
                class="w-full px-3.5 py-2.5 rounded-xl border border-green-300 bg-white text-sm focus:border-green-600 focus:ring-2 focus:ring-green-100 outline-none">
            <option value="">— Pilih Kategori Dana —</option>
            @foreach($categories as $key => $cat)
                <option value="{{ $key }}">{{ $cat['label'] }}</option>
            @endforeach
        </select>
    </div>

    <div data-spec-wrapper class="hidden">
        <label data-spec-label class="block text-sm font-medium text-green-900 mb-1.5">Spesifikasi *</label>
        <select name="classification" data-spec-select
                class="w-full px-3.5 py-2.5 rounded-xl border border-yellow-400 bg-white text-sm focus:border-green-600 focus:ring-2 focus:ring-yellow-100 outline-none">
            <option value="">Pilih Spesifikasi...</option>
        </select>
        @error('classification')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">
            {{ $mode === 'out' ? 'Jenis Akun Penyaluran (COA) *' : 'Jenis Akun / COA *' }}
        </label>
        <select name="coa_id" required data-coa-select
                class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white text-sm focus:border-green-500 focus:ring-2 focus:ring-green-100 outline-none">
            <option value="">Pilih Jenis Akun</option>
            @foreach($coas as $coa)
                <option value="{{ $coa->id }}" data-coa-code="{{ $coa->code }}"
                        {{ (string) $selectedCoaId === (string) $coa->id ? 'selected' : '' }}>
                    [{{ $coa->code }}] {{ $coa->name }}
                </option>
            @endforeach
        </select>
        @error('coa_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const categories = @json($categories);
    const coaCodeMap = @json($coaCodeMap);

    document.querySelectorAll('[data-fund-picker]').forEach((picker) => {
        const mode = picker.dataset.mode;
        const catSelect = picker.querySelector('[data-fund-category]');
        const specWrapper = picker.querySelector('[data-spec-wrapper]');
        const specLabel = picker.querySelector('[data-spec-label]');
        const specSelect = picker.querySelector('[data-spec-select]');
        const coaSelect = picker.querySelector('[data-coa-select]');
        const initialClassification = @json($selectedClassification);

        const populateSpecs = (catKey, preselectLabel = '') => {
            specSelect.innerHTML = '';
            if (!catKey || !categories[catKey]) {
                specWrapper.classList.add('hidden');
                specSelect.removeAttribute('required');
                return;
            }

            const cat = categories[catKey];
            specLabel.textContent = cat.spec_label + ' *';
            specWrapper.classList.remove('hidden');
            specSelect.setAttribute('required', 'required');

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = cat.spec_placeholder;
            specSelect.appendChild(placeholder);

            cat.items.forEach((item) => {
                const opt = document.createElement('option');
                opt.value = item.label;
                opt.textContent = item.label;
                opt.dataset.coaCode = mode === 'out' ? item.coa_out : item.coa_in;
                if (preselectLabel && preselectLabel === item.label) {
                    opt.selected = true;
                }
                specSelect.appendChild(opt);
            });
        };

        catSelect.addEventListener('change', () => {
            populateSpecs(catSelect.value);
        });

        specSelect.addEventListener('change', () => {
            const selectedOpt = specSelect.options[specSelect.selectedIndex];
            const coaCode = selectedOpt?.dataset?.coaCode;
            if (coaCode && coaCodeMap[coaCode]) {
                coaSelect.value = coaCodeMap[coaCode];
            }
        });

        // Preselect on edit / validation error
        if (initialClassification) {
            for (const [key, cat] of Object.entries(categories)) {
                if (cat.items.some((i) => i.label === initialClassification)) {
                    catSelect.value = key;
                    populateSpecs(key, initialClassification);
                    break;
                }
            }
        }
    });
});
</script>
@endpush
