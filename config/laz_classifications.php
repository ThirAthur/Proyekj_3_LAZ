<?php

return [
    'categories' => [
        'zakat' => [
            'label' => 'Zakat',
            'spec_label' => 'Spesifikasi Tipe Zakat',
            'spec_placeholder' => 'Pilih Tipe Zakat...',
            'items' => [
                ['label' => 'ZAKAT PERUSAHAAN/BADAN', 'coa_in' => '40100001', 'coa_out' => '50100100'],
                ['label' => 'ZAKAT MAL INDIVIDU', 'coa_in' => '40100002', 'coa_out' => '50100100'],
                ['label' => 'DAKWAH/ZAKAT FITRAH', 'coa_in' => '40100003', 'coa_out' => '50100800'],
                ['label' => 'BAGI HASIL BANK ZAKAT', 'coa_in' => '40100004', 'coa_out' => '50100100'],
            ],
        ],
        'infaq_umum' => [
            'label' => 'Infaq Umum / Tidak Terikat',
            'spec_label' => 'Spesifikasi Infaq Tidak Terikat',
            'spec_placeholder' => 'Pilih Jenis Infaq Tidak Terikat...',
            'items' => [
                ['label' => 'INFAQ UMUM', 'coa_in' => '40200001', 'coa_out' => '50200100'],
                ['label' => 'INFAQ TIDAK TERIKAT-CSR', 'coa_in' => '40200002', 'coa_out' => '50200200'],
                ['label' => 'BAGI HASIL BANK INFAQ', 'coa_in' => '40200003', 'coa_out' => '50200100'],
            ],
        ],
        'zakat_infaq_program' => [
            'label' => 'Zakat & Infaq Program',
            'spec_label' => 'Spesifikasi Program Tujuan',
            'spec_placeholder' => 'Pilih Program...',
            'items' => [
                ['label' => 'PENDIDIKAN/ARRUHAMA', 'coa_in' => '40300001', 'coa_out' => '50300100'],
                ['label' => 'PENDIDIKAN/MUJAHID TARBIYAH', 'coa_in' => '40300001', 'coa_out' => '50300100'],
                ['label' => 'PENDIDIKAN/SEBAR ALAT SEKOLAH', 'coa_in' => '40300001', 'coa_out' => '50300100'],
                ['label' => 'DAKWAH/SEDEKAH SISWA/PENA DAKWAH', 'coa_in' => '40300002', 'coa_out' => '50300200'],
                ['label' => 'DAKWAH/JUMAT BERKAH', 'coa_in' => '40300002', 'coa_out' => '50300200'],
                ['label' => 'DAKWAH/SEBAR KITAB HADIS', 'coa_in' => '40300002', 'coa_out' => '50300200'],
                ['label' => 'DAKWAH/PENA DAKWAH', 'coa_in' => '40300002', 'coa_out' => '50300200'],
                ['label' => 'DAKWAH/BERKAH RAMADAN', 'coa_in' => '40300007', 'coa_out' => '50300700'],
                ['label' => 'DAKWAH/ZAKAT FITRAH', 'coa_in' => '40100003', 'coa_out' => '50100800'],
                ['label' => 'DAKWAH/QSB', 'coa_in' => '40300002', 'coa_out' => '50300200'],
                ['label' => 'PROGRAM SOSKES', 'coa_in' => '40300003', 'coa_out' => '50300300'],
                ['label' => 'PROGRAM EKONOMI', 'coa_in' => '40300004', 'coa_out' => '50300400'],
                ['label' => 'KEMANUSIAAN UMUM/PANGAN BERKAH', 'coa_in' => '40300005.2', 'coa_out' => '50300500.2'],
                ['label' => 'KEMANUSIAAN UMUM/PEDULI YATIM', 'coa_in' => '40300011', 'coa_out' => '50301100'],
                ['label' => 'KEMANUSIAAN UMUM', 'coa_in' => '40300005.2', 'coa_out' => '50300500.2'],
                ['label' => 'KEMANUSIAAN LUAR NEGERI', 'coa_in' => '40300005.1', 'coa_out' => '50300500.1'],
                ['label' => 'PEMBANGUNAN', 'coa_in' => '40300008', 'coa_out' => '50300800'],
                ['label' => 'AQIQAH', 'coa_in' => '40300009', 'coa_out' => '50300900'],
                ['label' => 'FIDYAH', 'coa_in' => '40300010', 'coa_out' => '50301000'],
                ['label' => 'INFAQ TERIKAT-CSR', 'coa_in' => '40300012', 'coa_out' => '50301200'],
            ],
        ],
        'pengelola_titipan' => [
            'label' => 'Dana Pengelola, Sabilillah & Titipan',
            'spec_label' => 'Spesifikasi Dana Pengelola / Titipan',
            'spec_placeholder' => 'Pilih Jenis Dana...',
            'items' => [
                ['label' => 'AMIL/PENGELOLAAN', 'coa_in' => '40500001', 'coa_out' => '60100001'],
                ['label' => 'DANA SABILILLAH PC', 'coa_in' => '40600001', 'coa_out' => '70100000'],
                ['label' => 'TITIPAN WAKAF TUNAI', 'coa_in' => '40600002', 'coa_out' => '70200000'],
                ['label' => 'TITIPAN DANA DAKWAH PC', 'coa_in' => '40600002', 'coa_out' => '70200000'],
                ['label' => 'INFAQ TITIPAN', 'coa_in' => '40600002', 'coa_out' => '70200000'],
            ],
        ],
    ],
];
