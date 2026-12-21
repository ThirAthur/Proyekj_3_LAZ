@extends('layouts.app')

@section('title', 'Laporan LSPD')

@section('page-title', 'Laporan Sumber & Penggunaan Dana')

@section('content')

@php

    // Semua nominal dari controller menggunakan satuan sen.

    $rupiah = static function (int $sen): string {

        $nilai = abs($sen);

        $bulat = intdiv($nilai, 100);

        $desimal = $nilai % 100;

        $hasil = 'Rp ' . number_format(
            $bulat,
            0,
            ',',
            '.'
        );

        if ($desimal > 0) {
            $hasil .= ',' . str_pad(
                (string) $desimal,
                2,
                '0',
                STR_PAD_LEFT
            );
        }

        return $sen < 0
            ? '(' . $hasil . ')'
            : $hasil;
    };

    $bagianLaporan = [
        [
            'kode' => '40000000',
            'judul' => 'PENERIMAAN DANA',
            'kelompok' => $kelompokPenerimaan,
            'total' => $totalPenerimaan,
            'judul_total' => 'TOTAL PENERIMAAN DANA',
            'jenis' => 'masuk',
        ],
        [
            'kode' => '50000000',
            'judul' => 'PENYALURAN DANA',
            'kelompok' => $kelompokPenyaluran,
            'total' => $totalPenyaluran,
            'judul_total' => 'TOTAL PENYALURAN DANA',
            'jenis' => 'keluar',
        ],
    ];

@endphp

<style>

    /* =====================================================
       CONTAINER
    ===================================================== */

    .lspd-page {
        --green-dark: #14532d;
        --green: #15803d;
        --green-light: #f0fdf4;
        --border: #e2e8f0;
        --text: #1e293b;
        --muted: #64748b;
        color: var(--text);
    }

    .lspd-panel {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 16px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.025);
        margin-bottom: 20px;
    }

    /* =====================================================
       FILTER
    ===================================================== */

    .lspd-filter {
        padding: 22px;
    }

    .lspd-filter-title {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .lspd-form {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 14px;
    }

    .lspd-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .lspd-field label {
        color: var(--muted);
        font-size: 13px;
        font-weight: 600;
    }

    .lspd-field select,
    .lspd-field input {
        min-width: 150px;
        height: 42px;
        padding: 8px 14px;
        background: white;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        color: var(--text);
    }

    .lspd-field select:focus,
    .lspd-field input:focus {
        outline: 2px solid #86efac;
        border-color: var(--green);
    }

    .lspd-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 42px;
        padding: 0 18px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .lspd-button-primary {
        background: #15803d;
        color: white;
    }

    .lspd-button-primary:hover {
        background: #166534;
    }

    .lspd-button-print {
        background: #1e293b;
        color: white;
    }

    .lspd-button-print:hover {
        background: #0f172a;
    }

    .lspd-button-reset {
        background: white;
        color: #475569;
        border: 1px solid #cbd5e1;
    }

    .lspd-button-reset:hover {
        background: #f8fafc;
    }

    /* =====================================================
       RINGKASAN
    ===================================================== */

    .lspd-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    .lspd-summary-card {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 22px;
    }

    .lspd-summary-label {
        font-size: 13px;
        color: var(--muted);
        font-weight: 500;
        margin-bottom: 10px;
    }

    .lspd-summary-value {
        font-size: 23px;
        font-weight: 750;
        line-height: 1.4;
        overflow-wrap: anywhere;
        font-variant-numeric: tabular-nums;
    }

    .lspd-text-green {
        color: #15803d;
    }

    .lspd-text-orange {
        color: #c2410c;
    }

    .lspd-text-red {
        color: #b91c1c;
    }

    .lspd-text-blue {
        color: #1d4ed8;
    }

    /* =====================================================
       INFORMASI
    ===================================================== */

    .lspd-warning {
        padding: 14px 18px;
        background: #fffbeb;
        color: #92400e;
        border: 1px solid #fde68a;
        border-radius: 12px;
        font-size: 13px;
        margin-bottom: 16px;
        overflow-wrap: anywhere;
    }

    .lspd-error {
        padding: 14px 18px;
        background: #fef2f2;
        color: #b91c1c;
        border-radius: 12px;
        margin-bottom: 16px;
        font-size: 13px;
    }

    /* =====================================================
       HEADER LAPORAN
    ===================================================== */

    .lspd-report {
        overflow: hidden;
    }

    .lspd-heading {
        text-align: center;
        padding: 30px 15px;
        background: white;
        border-bottom: 1px solid var(--border);
    }

    .lspd-heading h1 {
        font-size: 21px;
        font-weight: 800;
        color: #14532d;
        margin: 0 0 6px;
    }

    .lspd-heading h2 {
        font-size: 17px;
        font-weight: 700;
        color: #334155;
        margin: 0 0 8px;
    }

    .lspd-heading p {
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        margin: 0;
    }

    /* =====================================================
       TABEL LAPORAN
    ===================================================== */

    .lspd-table-wrapper {
        overflow-x: auto;
        width: 100%;
    }

    .lspd-table {
        border-collapse: collapse;
        width: 100%;
        min-width: 850px;
        font-size: 13px;
    }

    .lspd-table th,
    .lspd-table td {
        border: 1px solid #e2e8f0;
        padding: 11px 14px;
        vertical-align: middle;
    }

    .lspd-table thead th {
        background: #14532d;
        color: white;
        font-weight: 700;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        text-align: left;
    }

    .lspd-table .lspd-code {
        width: 135px;
        white-space: nowrap;
        font-family: monospace;
        font-size: 13px;
    }

    .lspd-table .lspd-money {
        width: 185px;
        text-align: right;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .lspd-table thead .lspd-money {
        text-align: right;
    }

    .lspd-table .lspd-section-masuk td {
        background: #166534;
        color: white;
        font-weight: 700;
        font-size: 14px;
        padding-top: 14px;
        padding-bottom: 14px;
    }

    .lspd-table .lspd-section-keluar td {
        background: #334155;
        color: white;
        font-weight: 700;
        font-size: 14px;
        padding-top: 14px;
        padding-bottom: 14px;
    }

    .lspd-table .lspd-group-masuk td {
        background: #dcfce7;
        color: #14532d;
        font-weight: 700;
    }

    .lspd-table .lspd-group-keluar td {
        background: #e2e8f0;
        color: #1e293b;
        font-weight: 700;
    }

    .lspd-table .lspd-detail td {
        background: white;
        color: #334155;
    }

    .lspd-table .lspd-detail:hover td {
        background: #f0fdf4;
    }

    .lspd-table .lspd-detail-name {
        padding-left: 28px;
    }

    .lspd-table .lspd-sub-name {
        padding-left: 45px;
    }

    .lspd-table .lspd-subheading td {
        background: #f1f5f9;
        font-weight: 700;
        color: #334155;
    }

    .lspd-table .lspd-zero {
        color: #94a3b8;
    }

    .lspd-table .lspd-total-masuk td {
        background: #15803d;
        color: white;
        font-weight: 800;
        font-size: 14px;
        padding-top: 16px;
        padding-bottom: 16px;
    }

    .lspd-table .lspd-total-keluar td {
        background: #475569;
        color: white;
        font-weight: 800;
        font-size: 14px;
        padding-top: 16px;
        padding-bottom: 16px;
    }

    .lspd-table .lspd-surplus td {
        background: #dcfce7;
        color: #14532d;
        font-size: 16px;
        font-weight: 800;
        padding-top: 20px;
        padding-bottom: 20px;
        border-top: 3px double #15803d;
    }

    .lspd-table .lspd-defisit td {
        background: #fee2e2;
        color: #991b1b;
        font-size: 16px;
        font-weight: 800;
        padding-top: 20px;
        padding-bottom: 20px;
        border-top: 3px double #b91c1c;
    }

    .lspd-footer {
        padding: 18px 22px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.7;
    }

    /* =====================================================
       RESPONSIVE
    ===================================================== */

    @media (max-width: 768px) {

        .lspd-summary {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .lspd-summary-value {
            font-size: 21px;
        }

        .lspd-form {
            flex-direction: column;
            align-items: stretch;
        }

        .lspd-field input,
        .lspd-field select,
        .lspd-button {
            width: 100%;
        }

        .lspd-heading h1 {
            font-size: 17px;
        }

        .lspd-heading h2 {
            font-size: 15px;
        }

        .lspd-heading p {
            font-size: 12px;
        }

    }

    /* =====================================================
       CETAK LAPORAN
    ===================================================== */

    @media print {

        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        body {
            background: white !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        body * {
            visibility: hidden;
        }

        #lspd-print,
        #lspd-print * {
            visibility: visible;
        }

        #lspd-print {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            overflow: visible !important;
        }

        .lspd-no-print {
            display: none !important;
        }

        .lspd-table-wrapper {
            overflow: visible !important;
        }

        .lspd-table {
            min-width: 0 !important;
            width: 100% !important;
            font-size: 8pt !important;
        }

        .lspd-table th,
        .lspd-table td {
            border: 1px solid #555 !important;
            padding: 4px 5px !important;
            font-size: 8pt !important;
            color: #000 !important;
            white-space: normal;
        }

        .lspd-table .lspd-money {
            width: 22%;
            white-space: nowrap;
        }

        .lspd-table .lspd-code {
            width: 15%;
        }

        .lspd-table .lspd-detail-name {
            padding-left: 12px !important;
        }

        .lspd-table .lspd-sub-name {
            padding-left: 22px !important;
        }

        .lspd-table thead {
            display: table-header-group;
        }

        .lspd-table tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .lspd-table thead th,
        .lspd-table .lspd-section-masuk td,
        .lspd-table .lspd-section-keluar td,
        .lspd-table .lspd-total-masuk td,
        .lspd-table .lspd-total-keluar td {
            background: #d1d5db !important;
            color: black !important;
        }

        .lspd-heading {
            padding: 0 0 15px !important;
        }

        .lspd-heading h1 {
            font-size: 14pt !important;
            color: black !important;
        }

        .lspd-heading h2 {
            font-size: 12pt !important;
            color: black !important;
        }

        .lspd-heading p {
            font-size: 10pt !important;
            color: black !important;
        }

        .lspd-footer {
            font-size: 8pt !important;
            color: black !important;
            padding: 10px 0 !important;
        }

        #lspd-print * {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

    }

</style>

<div class="lspd-page">

    {{-- =====================================================
        VALIDASI
    ====================================================== --}}

    @if ($errors->any())

        <div class="lspd-error lspd-no-print">

            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach

        </div>

    @endif

    {{-- =====================================================
        FILTER LAPORAN
    ====================================================== --}}

    <div class="lspd-panel lspd-filter lspd-no-print">

        <h3 class="lspd-filter-title">
            Filter Periode Laporan
        </h3>

        <form
            action="{{ route('reports.lspd') }}"
            method="GET"
            class="lspd-form"
        >

            {{-- Bulan --}}

            <div class="lspd-field">

                <label for="month">
                    Bulan
                </label>

                <select name="month" id="month" required>

                    @foreach ($namaBulan as $nomor => $nama)

                        <option
                            value="{{ $nomor }}"
                            @selected($month == $nomor)
                        >
                            {{ $nama }}
                        </option>

                    @endforeach

                </select>

            </div>

            {{-- Tahun --}}

            <div class="lspd-field">

                <label for="year">
                    Tahun
                </label>

                <input
                    type="number"
                    name="year"
                    id="year"
                    value="{{ $year }}"
                    min="1900"
                    max="9998"
                    required
                >

            </div>

            {{-- Tombol tampilkan --}}

            <button
                type="submit"
                class="lspd-button lspd-button-primary"
            >
                Tampilkan Laporan
            </button>

            {{-- Tombol reset --}}

            <a
                href="{{ route('reports.lspd') }}"
                class="lspd-button lspd-button-reset"
            >
                Reset
            </a>

            {{-- Tombol cetak --}}

            <button
                type="button"
                onclick="window.print()"
                class="lspd-button lspd-button-print"
            >

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="17"
                    height="17"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path d="M6 9V2h12v7"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect x="6" y="14" width="12" height="8"/>
                </svg>

                Cetak / PDF

            </button>

        </form>

    </div>

    {{-- =====================================================
        RINGKASAN LAPORAN
    ====================================================== --}}

    <div class="lspd-summary lspd-no-print">

        {{-- Total penerimaan --}}

        <div class="lspd-summary-card">

            <p class="lspd-summary-label">
                Total Penerimaan Dana
            </p>

            <p class="lspd-summary-value lspd-text-green">
                {{ $rupiah($totalPenerimaan) }}
            </p>

        </div>

        {{-- Total penyaluran --}}

        <div class="lspd-summary-card">

            <p class="lspd-summary-label">
                Total Penyaluran Dana
            </p>

            <p class="lspd-summary-value lspd-text-orange">
                {{ $rupiah($totalPenyaluran) }}
            </p>

        </div>

        {{-- Surplus atau defisit --}}

        <div class="lspd-summary-card">

            <p class="lspd-summary-label">

                @if ($surplusDefisit > 0)
                    Surplus Dana
                @elseif ($surplusDefisit < 0)
                    Defisit Dana
                @else
                    Surplus / Defisit
                @endif

            </p>

            <p class="lspd-summary-value
                {{ $surplusDefisit < 0
                    ? 'lspd-text-red'
                    : 'lspd-text-blue' }}">

                {{ $rupiah($surplusDefisit) }}

            </p>

        </div>

    </div>

    {{-- =====================================================
        LAPORAN UTAMA
    ====================================================== --}}

    <div
        class="lspd-panel lspd-report"
        id="lspd-print"
    >

        {{-- Header laporan --}}

        <div class="lspd-heading">

            <h1>
                LAPORAN SUMBER DAN PENGGUNAAN DANA
            </h1>

            <h2>
                LAZ PERSIS KLP BANJARAN
            </h2>

            <p>
                PERIODE {{ strtoupper($periode) }}
            </p>

        </div>

        {{-- Peringatan master akun belum lengkap --}}

        @if (!empty($kodeTidakAda))

            <div class="lspd-warning">

                <strong>Perhatian!</strong>

                Kode COA berikut belum tersedia di database:

                {{ implode(', ', array_unique($kodeTidakAda)) }}

                <br>

                Periksa kembali master COA sebelum menggunakan
                laporan ini sebagai laporan resmi.

            </div>

        @endif

        {{-- Peringatan akun di luar format Excel --}}

        @if ($adaAkunTambahan)

            <div class="lspd-warning">

                Terdapat transaksi dengan kode COA di luar
                susunan LSPD Excel. Nominal tersebut tetap
                dihitung dan ditampilkan dalam kelompok tambahan.

            </div>

        @endif

        {{-- =================================================
            TABEL LAPORAN
        ================================================== --}}

        <div class="lspd-table-wrapper">

            <table class="lspd-table">

                <thead>

                    <tr>

                        <th class="lspd-code">
                            Kode COA
                        </th>

                        <th>
                            Keterangan
                        </th>

                        <th class="lspd-money">
                            Nominal
                        </th>

                        <th class="lspd-money">
                            Subtotal
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach ($bagianLaporan as $bagian)

                        {{-- Judul penerimaan atau penyaluran --}}

                        <tr class="lspd-section-{{ $bagian['jenis'] }}">

                            <td class="lspd-code">

                                {{ $bagian['kode'] }}

                            </td>

                            <td colspan="3">

                                {{ $bagian['judul'] }}

                            </td>

                        </tr>

                        {{-- Perulangan kelompok akun --}}

                        @foreach ($bagian['kelompok'] as $kelompok)

                            <tr class="lspd-group-{{ $bagian['jenis'] }}">

                                <td class="lspd-code">

                                    {{ $kelompok['code'] }}

                                </td>

                                <td>

                                    {{ $kelompok['name'] }}

                                </td>

                                <td class="lspd-money">

                                    @if (
                                        $kelompok['direct'] != 0 ||
                                        $kelompok['code'] === '60000000'
                                    )

                                        {{ $rupiah($kelompok['direct']) }}

                                    @endif

                                </td>

                                <td class="lspd-money">

                                    {{ $rupiah($kelompok['subtotal']) }}

                                </td>

                            </tr>

                            {{-- Perulangan detail akun --}}

                            @foreach ($kelompok['items'] as $item)

                                <tr class="{{ $item['is_heading']
                                    ? 'lspd-subheading'
                                    : 'lspd-detail' }}">

                                    <td class="lspd-code">

                                        {{ $item['code'] }}

                                    </td>

                                    <td class="{{ $item['is_sub']
                                        ? 'lspd-sub-name'
                                        : 'lspd-detail-name' }}">

                                        {{ $item['name'] }}

                                    </td>

                                    <td class="lspd-money">

                                        @if (
                                            !$item['is_heading'] ||
                                            $item['amount'] != 0
                                        )

                                            <span class="{{ $item['amount'] == 0
                                                ? 'lspd-zero'
                                                : '' }}">

                                                {{ $rupiah($item['amount']) }}

                                            </span>

                                        @endif

                                    </td>

                                    <td class="lspd-money"></td>

                                </tr>

                            @endforeach

                        @endforeach

                        {{-- Total penerimaan atau penyaluran --}}

                        <tr class="lspd-total-{{ $bagian['jenis'] }}">

                            <td colspan="3">

                                {{ $bagian['judul_total'] }}

                            </td>

                            <td class="lspd-money">

                                {{ $rupiah($bagian['total']) }}

                            </td>

                        </tr>

                    @endforeach

                    {{-- Surplus dan defisit --}}

                    <tr class="{{ $surplusDefisit >= 0
                        ? 'lspd-surplus'
                        : 'lspd-defisit' }}">

                        <td colspan="3">

                            SURPLUS / DEFISIT

                        </td>

                        <td class="lspd-money">

                            {{ $rupiah($surplusDefisit) }}

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

        {{-- Keterangan laporan --}}

        <div class="lspd-footer">

            <p>
                Penerimaan dana dihitung berdasarkan transaksi
                yang telah diverifikasi oleh bagian keuangan.
            </p>

            <p>
                Seluruh nominal disajikan dalam satuan Rupiah (Rp).
            </p>

            <p>
                Tanggal pembuatan laporan:
                {{ now()->format('d/m/Y H:i') }}
            </p>

        </div>

    </div>

</div>

@endsection