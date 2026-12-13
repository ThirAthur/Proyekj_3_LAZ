@extends('layouts.app')
@section('title', $program->name)
@section('page-title', $program->name)
@section('content')
<div class="max-w-3xl space-y-5">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7">
        <div class="flex items-start justify-between mb-5">
            <div>
                <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold
                    {{ $program->status_color === 'green' ? 'bg-green-100 text-green-700' :
                       ($program->status_color === 'yellow' ? 'bg-yellow-100 text-yellow-700' :
                       ($program->status_color === 'red' ? 'bg-red-100 text-red-700' :
                       ($program->status_color === 'blue' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600'))) }}">
                    {{ $program->status_label }}
                </span>
            </div>
            @role('ketua')
            <div class="flex gap-2">
                <a href="{{ route('programs.edit', $program) }}"
                   class="px-3.5 py-1.5 text-xs text-yellow-700 bg-yellow-100 hover:bg-yellow-200 rounded-xl font-semibold transition">Edit</a>
                <form method="POST" action="{{ route('programs.destroy', $program) }}"
                      onsubmit="return confirm('Hapus program ini?')">
                    @csrf @method('DELETE')
                    <button class="px-3.5 py-1.5 text-xs text-red-700 bg-red-100 hover:bg-red-200 rounded-xl font-semibold transition">Hapus</button>
                </form>
            </div>
            @endrole
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-5 text-sm mb-5">
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Kategori</p>
                <p class="font-medium text-gray-800">{{ ucfirst($program->category) }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Program Induk</p>
                <p class="font-medium text-gray-800">{{ $program->parent?->name ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Diajukan Oleh</p>
                <p class="font-medium text-gray-800">{{ $program->proposedBy?->name ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Target Dana</p>
                <p class="font-semibold text-green-700">Rp {{ number_format($program->target_fund, 0, ',', '.') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Total Tersalurkan</p>
                <p class="font-semibold text-yellow-600">Rp {{ number_format($totalDisburse, 0, ',', '.') }}</p>
            </div>
            @if($program->start_date)
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Waktu Pelaksanaan</p>
                <p class="font-medium text-gray-800">{{ $program->start_date->format('d/m/Y') }}
                    @if($program->end_date) – {{ $program->end_date->format('d/m/Y') }} @endif</p>
            </div>
            @endif
        </div>

        @if($program->purpose)
        <div class="p-4 bg-gray-50 rounded-xl mb-5">
            <p class="text-xs text-gray-400 mb-1">Tujuan Program</p>
            <p class="text-sm text-gray-700">{{ $program->purpose }}</p>
        </div>
        @endif

        {{-- Approve / Reject (ketua only, pending) --}}
        @if(auth()->user()->hasRole('ketua') && $program->status === 'pending_approval')
        <div class="border border-yellow-200 bg-yellow-50 rounded-xl p-4 flex items-center gap-4">
            <svg class="w-5 h-5 text-yellow-500 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
            </svg>
            <div class="flex-1">
                <p class="text-sm font-semibold text-yellow-800">Program menunggu persetujuan Anda</p>
            </div>
            <form method="POST" action="{{ route('programs.approve', $program) }}">
                @csrf
                <button class="px-4 py-2 bg-green-700 text-white text-sm font-semibold rounded-xl hover:bg-green-800 transition">Setujui</button>
            </form>
            <button onclick="document.getElementById('reject-form').classList.toggle('hidden')"
                    class="px-4 py-2 bg-red-100 text-red-700 text-sm font-semibold rounded-xl hover:bg-red-200 transition">Tolak</button>
        </div>
        <form id="reject-form" method="POST" action="{{ route('programs.reject', $program) }}" class="hidden mt-3 space-y-3">
            @csrf
            <textarea name="rejection_reason" required rows="2" placeholder="Alasan penolakan..."
                      class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-red-500 outline-none resize-none"></textarea>
            <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm rounded-xl font-semibold hover:bg-red-700 transition">Konfirmasi Tolak</button>
        </form>
        @endif

        @if($program->status === 'rejected' && $program->rejection_reason)
        <div class="p-4 bg-red-50 border border-red-200 rounded-xl mt-4">
            <p class="text-xs text-red-400 mb-0.5">Alasan Penolakan</p>
            <p class="text-sm text-red-700">{{ $program->rejection_reason }}</p>
        </div>
        @endif
    </div>

    {{-- Penyaluran dari program ini --}}
    @if($program->disbursements->count())
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">Riwayat Penyaluran</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-xs text-gray-400 border-b border-gray-100">
                    <tr>
                        <th class="pb-2 text-left font-medium">No Bukti</th>
                        <th class="pb-2 text-left font-medium">Penerima</th>
                        <th class="pb-2 text-left font-medium">Tanggal</th>
                        <th class="pb-2 text-right font-medium">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($program->disbursements as $d)
                    <tr>
                        <td class="py-2 font-mono text-xs text-gray-500">{{ $d->voucher_number }}</td>
                        <td class="py-2 text-gray-700">{{ $d->recipient_name }}</td>
                        <td class="py-2 text-gray-500">{{ $d->date->format('d/m/Y') }}</td>
                        <td class="py-2 text-right font-semibold text-yellow-600">Rp {{ number_format($d->amount, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
