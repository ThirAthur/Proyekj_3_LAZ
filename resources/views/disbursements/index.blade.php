@extends('layouts.app')
@section('title', 'Penyaluran Dana')
@section('page-title', 'Penyaluran Dana')
@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-5">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-48">
            <label class="block text-xs font-medium text-gray-500 mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="No bukti, penerima…"
                   class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm focus:border-green-500 outline-none">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Program</label>
            <select name="program_id" class="px-3 py-2 rounded-xl border border-gray-200 text-sm focus:border-green-500 outline-none">
                <option value="">Semua Program</option>
                @foreach($programs as $prog)
                <option value="{{ $prog->id }}" {{ request('program_id')==$prog->id?'selected':'' }}>{{ $prog->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Dari</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                   class="px-3 py-2 rounded-xl border border-gray-200 text-sm focus:border-green-500 outline-none">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Sampai</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}"
                   class="px-3 py-2 rounded-xl border border-gray-200 text-sm focus:border-green-500 outline-none">
        </div>
        <button type="submit" class="px-4 py-2 bg-green-700 text-white text-sm rounded-xl hover:bg-green-800 transition font-medium">Filter</button>
        <a href="{{ route('disbursements.index') }}" class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-xl hover:bg-gray-200 transition font-medium">Reset</a>
        <a href="{{ route('disbursements.export', request()->query()) }}"
           class="px-4 py-2 bg-green-50 text-green-800 border border-green-300 text-sm rounded-xl hover:bg-green-100 transition font-semibold flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
            Download Excel
        </a>
        @role('penyalur')
        <a href="{{ route('disbursements.create') }}"
           class="ml-auto px-4 py-2 bg-yellow-400 text-green-900 text-sm rounded-xl hover:bg-yellow-500 transition font-semibold flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Catat Penyaluran
        </a>
        @endrole
    </form>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-yellow-50">
                <tr class="text-xs font-semibold text-yellow-800 uppercase tracking-wide">
                    <th class="px-5 py-3 text-left">No Bukti</th>
                    <th class="px-5 py-3 text-left">Tanggal</th>
                    <th class="px-5 py-3 text-left">Penerima</th>
                    <th class="px-5 py-3 text-left">Program</th>
                    <th class="px-5 py-3 text-left">Keterangan</th>
                    <th class="px-5 py-3 text-right">Jumlah</th>
                    <th class="px-5 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($disbursements as $d)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 font-mono text-xs text-gray-500">{{ $d->voucher_number }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $d->date->format('d/m/Y') }}</td>
                    <td class="px-5 py-3 font-medium text-gray-800">{{ $d->recipient_name }}</td>
                    <td class="px-5 py-3 text-gray-600 max-w-xs truncate">{{ $d->program?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500 max-w-xs truncate">{{ $d->description ?? '—' }}</td>
                    <td class="px-5 py-3 text-right font-bold text-yellow-600">Rp {{ number_format($d->amount, 0, ',', '.') }}</td>
                    <td class="px-5 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            @if($d->proof_path)
                            <a href="{{ $d->proof_url }}" target="_blank" class="text-blue-600 hover:underline text-xs font-medium">Bukti</a>
                            @endif
                            <a href="{{ route('disbursements.show', $d) }}" class="text-green-700 hover:underline text-xs font-medium">Detail</a>
                            @role('penyalur')
                            <a href="{{ route('disbursements.edit', $d) }}" class="text-yellow-600 hover:underline text-xs font-medium">Edit</a>
                            @endrole
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="py-12 text-center text-gray-400">Belum ada data penyaluran</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($disbursements->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">{{ $disbursements->links() }}</div>
    @endif
</div>
@endsection
