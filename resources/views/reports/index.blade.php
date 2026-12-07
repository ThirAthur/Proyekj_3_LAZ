@extends('layouts.app')
@section('title', 'Laporan')
@section('page-title', 'Laporan Keuangan')
@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-5 max-w-3xl">
    <a href="{{ route('reports.lspd') }}"
       class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7 hover:border-green-400 hover:shadow-md transition group">
        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-green-200 transition">
            <svg class="w-6 h-6 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <h3 class="text-base font-semibold text-gray-900 mb-1">Laporan LSPD</h3>
        <p class="text-sm text-gray-500">Laporan Sumber dan Penggunaan Dana per bulan</p>
    </a>
    <a href="{{ route('reports.rekap') }}"
       class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7 hover:border-green-400 hover:shadow-md transition group">
        <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-yellow-200 transition">
            <svg class="w-6 h-6 text-yellow-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
            </svg>
        </div>
        <h3 class="text-base font-semibold text-gray-900 mb-1">Rekap Alokasi Dana</h3>
        <p class="text-sm text-gray-500">Rincian pembagian dana ke setiap pos zakat/infaq</p>
    </a>
</div>
@endsection
