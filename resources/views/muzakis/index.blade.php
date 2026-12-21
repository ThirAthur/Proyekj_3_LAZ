@extends('layouts.app')
@section('title', 'Muzaki & Donatur')
@section('page-title', 'Daftar Muzaki & Donatur')
@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-5">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-48">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau nomor telepon…"
                   class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm focus:border-green-500 outline-none">
        </div>
        <button type="submit" class="px-4 py-2 bg-green-700 text-white text-sm rounded-xl font-medium hover:bg-green-800 transition">Cari</button>
        @role('penghimpun')
        <a href="{{ route('muzakis.create') }}"
           class="ml-auto px-4 py-2 bg-yellow-400 text-green-900 text-sm rounded-xl font-semibold hover:bg-yellow-500 transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Muzaki
        </a>
        @endrole
    </form>
</div>
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-green-50">
                <tr class="text-xs font-semibold text-green-800 uppercase tracking-wide">
                    <th class="px-5 py-3 text-left">Nama</th>
                    <th class="px-5 py-3 text-left">Tipe</th>
                    <th class="px-5 py-3 text-left">No. Telepon</th>
                    <th class="px-5 py-3 text-left">Alamat</th>
                    <th class="px-5 py-3 text-right">Jml Transaksi</th>
                    <th class="px-5 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($muzakis as $m)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $m->name }}</td>
                    <td class="px-5 py-3">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">{{ ucfirst($m->type) }}</span>
                    </td>
                    <td class="px-5 py-3 text-gray-500">{{ $m->phone ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500 max-w-xs truncate">{{ $m->address ?? '—' }}</td>
                    <td class="px-5 py-3 text-right font-semibold text-gray-700">{{ $m->transactions_count }}</td>
                    <td class="px-5 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('muzakis.show', $m) }}" class="text-green-700 hover:underline text-xs font-medium">Detail</a>
                            @role('penghimpun')
                            <a href="{{ route('muzakis.edit', $m) }}" class="text-yellow-600 hover:underline text-xs font-medium">Edit</a>
                            @endrole
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="py-12 text-center text-gray-400">Belum ada data muzaki</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($muzakis->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">{{ $muzakis->links() }}</div>
    @endif
</div>
@endsection
