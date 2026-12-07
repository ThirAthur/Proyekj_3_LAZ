@extends('layouts.app')
@section('title', 'Program')
@section('page-title', 'Daftar Program')
@section('content')
<div class="flex justify-between items-center mb-5">
    <div class="flex gap-3">
        @foreach(['','pending_approval','approved','rejected','completed'] as $st)
        <a href="{{ route('programs.index', $st ? ['status'=>$st] : []) }}"
           class="px-3.5 py-1.5 text-xs font-semibold rounded-full border transition
           {{ request('status')===$st ? 'bg-green-700 text-white border-green-700' : 'bg-white text-gray-600 border-gray-200 hover:border-green-400' }}">
            {{ $st ? ucwords(str_replace('_',' ',$st)) : 'Semua' }}
        </a>
        @endforeach
    </div>
    <a href="{{ route('programs.create') }}"
       class="px-4 py-2 bg-yellow-400 text-green-900 text-sm rounded-xl hover:bg-yellow-500 transition font-semibold flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Ajukan Program
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($programs as $program)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex flex-col">
        <div class="flex items-start justify-between mb-3">
            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold
                {{ $program->status_color === 'green' ? 'bg-green-100 text-green-700' :
                   ($program->status_color === 'yellow' ? 'bg-yellow-100 text-yellow-700' :
                   ($program->status_color === 'red' ? 'bg-red-100 text-red-700' :
                   ($program->status_color === 'blue' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600'))) }}">
                {{ $program->status_label }}
            </span>
            @if($program->is_main)
            <span class="inline-block px-2 py-0.5 rounded-full text-xs bg-yellow-100 text-yellow-700 font-semibold">Utama</span>
            @endif
        </div>
        <h3 class="font-semibold text-gray-900 mb-1">{{ $program->name }}</h3>
        <p class="text-xs text-gray-500 mb-3">{{ ucfirst($program->category) }} &bull; Diajukan: {{ $program->proposedBy?->name ?? '—' }}</p>
        @if($program->target_fund > 0)
        <div class="mb-3">
            <div class="flex justify-between text-xs text-gray-400 mb-1">
                <span>Target Dana</span>
                <span class="font-medium text-gray-700">Rp {{ number_format($program->target_fund, 0, ',', '.') }}</span>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-1.5">
                <div class="bg-green-500 h-1.5 rounded-full"
                     style="width: {{ min(100, ($program->allocated_fund / max(1, $program->target_fund)) * 100) }}%"></div>
            </div>
        </div>
        @endif
        <a href="{{ route('programs.show', $program) }}"
           class="mt-auto text-center py-2 text-sm text-green-700 font-semibold border border-green-200 rounded-xl hover:bg-green-50 transition">
            Lihat Detail
        </a>
    </div>
    @empty
    <div class="col-span-3 py-16 text-center text-gray-400">
        <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
        </svg>
        Belum ada program
    </div>
    @endforelse
</div>
@if($programs->hasPages())
<div class="mt-5">{{ $programs->links() }}</div>
@endif
@endsection
