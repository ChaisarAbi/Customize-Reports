@extends('layouts.app')

@section('title', 'Detail Laporan')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-4xl font-bold text-grey-100 mb-2">Detail Laporan Kerusakan</h1>
                <p class="text-lg text-grey-400">Informasi lengkap laporan kerusakan mesin.</p>
            </div>
            <a href="{{ route('operator.reports') }}" class="inline-flex items-center px-6 py-3 border border-grey-600 text-sm font-medium rounded-xl text-grey-300 bg-grey-800 hover:bg-grey-700 hover:border-grey-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-all duration-200 shadow-lg">
                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar
            </a>
        </div>
    </div>

    <!-- Report Information -->
    <div class="bg-grey-800 shadow-2xl rounded-2xl mb-8 border border-grey-700">
        <div class="px-6 py-6 sm:p-8">
            <h3 class="text-xl font-semibold text-grey-100 mb-6">Informasi Laporan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-grey-900 rounded-xl p-4 border border-grey-600">
                    <label class="block text-sm font-medium text-grey-400">Tanggal Laporan</label>
                    <p class="mt-2 text-base text-grey-100 font-medium">{{ $breakdownReport->reported_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="bg-grey-900 rounded-xl p-4 border border-grey-600">
                    <label class="block text-sm font-medium text-grey-400">Mesin</label>
                    <p class="mt-2 text-base text-grey-100 font-medium">{{ $breakdownReport->machine->name }}</p>
                </div>
                <div class="bg-grey-900 rounded-xl p-4 border border-grey-600">
                    <label class="block text-sm font-medium text-grey-400">Bagian</label>
                    <p class="mt-2 text-base text-grey-100 font-medium">{{ $breakdownReport->department }}</p>
                </div>
                <div class="bg-grey-900 rounded-xl p-4 border border-grey-600">
                    <label class="block text-sm font-medium text-grey-400">Line</label>
                    <p class="mt-2 text-base text-grey-100 font-medium">{{ $breakdownReport->line }}</p>
                </div>
                <div class="bg-grey-900 rounded-xl p-4 border border-grey-600">
                    <label class="block text-sm font-medium text-grey-400">Shift</label>
                    <p class="mt-2 text-base text-grey-100 font-medium">{{ $breakdownReport->shift }}</p>
                </div>
                <div class="bg-grey-900 rounded-xl p-4 border border-grey-600">
                    <label class="block text-sm font-medium text-grey-400">Nomor Mesin/Pos</label>
                    <p class="mt-2 text-base text-grey-100 font-medium">{{ $breakdownReport->machine_number ?? '-' }}</p>
                </div>
                <div class="bg-grey-900 rounded-xl p-4 border border-grey-600">
                    <label class="block text-sm font-medium text-grey-400">Status</label>
                    @php
                        $statusColors = [
                            'new' => 'bg-yellow-500 text-yellow-900',
                            'in_progress' => 'bg-orange-500 text-orange-900',
                            'done' => 'bg-green-500 text-green-900'
                        ];
                        $statusLabels = [
                            'new' => 'Baru',
                            'in_progress' => 'Sedang Diperbaiki',
                            'done' => 'Selesai'
                        ];
                    @endphp
                    <span class="mt-2 inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold {{ $statusColors[$breakdownReport->status] }}">
                        {{ $statusLabels[$breakdownReport->status] }}
                    </span>
                </div>
                <div class="bg-grey-900 rounded-xl p-4 border border-grey-600">
                    <label class="block text-sm font-medium text-grey-400">Urgensi</label>
                    <span class="mt-2 inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold {{ $breakdownReport->urgency === 'urgent' ? 'bg-red-500 text-red-900' : 'bg-grey-500 text-grey-900' }}">
                        {{ $breakdownReport->urgency === 'urgent' ? 'Urgent' : 'Tidak Urgent' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Problem Description -->
    <div class="bg-grey-800 shadow-2xl rounded-2xl mb-8 border border-grey-700">
        <div class="px-6 py-6 sm:p-8">
            <h3 class="text-xl font-semibold text-grey-100 mb-6">Bagian yang Bermasalah</h3>
            <div class="bg-grey-900 rounded-xl p-6 border border-grey-600">
                <p class="text-base text-grey-100 whitespace-pre-line leading-relaxed">{{ $breakdownReport->problem_area }}</p>
            </div>
        </div>
    </div>

    <!-- Maintenance Information (if available) -->
    @if($breakdownReport->status === 'done' || $breakdownReport->status === 'in_progress')
    <div class="bg-grey-800 shadow-2xl rounded-2xl mb-8 border border-grey-700">
        <div class="px-6 py-6 sm:p-8">
            <h3 class="text-xl font-semibold text-grey-100 mb-6">Informasi Perbaikan</h3>

            @if($breakdownReport->repair_start_at)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-grey-900 rounded-xl p-4 border border-grey-600">
                    <label class="block text-sm font-medium text-grey-400">Mulai Perbaikan</label>
                    <p class="mt-2 text-base text-grey-100 font-medium">{{ $breakdownReport->repair_start_at->format('d/m/Y H:i') }}</p>
                </div>
                @if($breakdownReport->repair_end_at)
                <div class="bg-grey-900 rounded-xl p-4 border border-grey-600">
                    <label class="block text-sm font-medium text-grey-400">Selesai Perbaikan</label>
                    <p class="mt-2 text-base text-grey-100 font-medium">{{ $breakdownReport->repair_end_at->format('d/m/Y H:i') }}</p>
                </div>
                @endif
            </div>
            @endif

            @if($breakdownReport->eventTypes->count() > 0)
            <div class="mb-6">
                <label class="block text-sm font-medium text-grey-400 mb-4">Jenis Kerusakan</label>
                <div class="space-y-3">
                    @foreach($breakdownReport->eventTypes as $eventType)
                    <div class="flex items-center bg-grey-900 rounded-xl p-4 border border-grey-600">
                        <svg class="h-5 w-5 text-primary-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="text-base text-grey-100 font-medium">{{ $eventType->name }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if($breakdownReport->causeTypes->count() > 0)
            <div class="mb-6">
                <label class="block text-sm font-medium text-grey-400 mb-4">Penyebab Kerusakan</label>
                <div class="space-y-3">
                    @foreach($breakdownReport->causeTypes as $causeType)
                    <div class="flex items-center bg-grey-900 rounded-xl p-4 border border-grey-600">
                        <svg class="h-5 w-5 text-primary-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="text-base text-grey-100 font-medium">{{ $causeType->name }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if($breakdownReport->breakdownParts->count() > 0)
            <div class="mb-6">
                <label class="block text-sm font-medium text-grey-400 mb-4">Part yang Diganti</label>
                <div class="overflow-x-auto bg-grey-900 rounded-xl border border-grey-600">
                    <table class="min-w-full divide-y divide-grey-600">
                        <thead class="bg-grey-800">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-grey-300 uppercase tracking-wider">Part</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-grey-300 uppercase tracking-wider">Qty</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-grey-300 uppercase tracking-wider">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="bg-grey-900 divide-y divide-grey-700">
                            @foreach($breakdownReport->breakdownParts as $part)
                            <tr class="hover:bg-grey-800 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-grey-100 font-medium">
                                    {{ $part->partType->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-grey-100">
                                    {{ $part->quantity }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-grey-100">
                                    {{ $part->notes ?? '-' }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            @if($breakdownReport->breakdownResponsibility)
            <div class="mb-6">
                <label class="block text-sm font-medium text-grey-400">Tanggung Jawab</label>
                <div class="bg-grey-900 rounded-xl p-4 border border-grey-600">
                    <p class="text-base text-grey-100 font-medium">{{ $breakdownReport->breakdownResponsibility->name }}</p>
                </div>
            </div>
            @endif

            @if($breakdownReport->maintenance_notes)
            <div>
                <label class="block text-sm font-medium text-grey-400 mb-4">Catatan Teknisi</label>
                <div class="bg-grey-900 rounded-xl p-6 border border-grey-600">
                    <p class="text-base text-grey-100 whitespace-pre-line leading-relaxed">{{ $breakdownReport->maintenance_notes }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endif

    <!-- Action Buttons -->
    <div class="flex justify-end space-x-4">
        <a href="{{ route('operator.reports') }}" class="inline-flex items-center px-6 py-3 border border-grey-600 text-sm font-medium rounded-xl text-grey-300 bg-grey-800 hover:bg-grey-700 hover:border-grey-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-all duration-200 shadow-lg">
            Kembali ke Daftar
        </a>
    </div>
</div>
@endsection
