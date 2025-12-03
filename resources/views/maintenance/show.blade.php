@extends('layouts.app')

@section('title', 'Detail Laporan Kerusakan')

@section('content')
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Detail Laporan Kerusakan</h1>
                <p class="mt-2 text-gray-600">Laporan #{{ $breakdownReport->id }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('maintenance.reports') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Kembali ke Daftar
                </a>
                @if($breakdownReport->status === 'new')
                    <form action="{{ route('maintenance.start-repair', $breakdownReport) }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                            Mulai Perbaikan
                        </button>
                    </form>
                @endif
                @if($breakdownReport->status === 'in_progress')
                    <a href="{{ route('maintenance.show-complete-form', $breakdownReport) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                        Selesaikan Perbaikan
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Status & Urgency Badges -->
    <div class="mb-6 flex gap-4">
        @php
            $statusColors = [
                'new' => 'bg-yellow-100 text-yellow-800',
                'in_progress' => 'bg-orange-100 text-orange-800',
                'done' => 'bg-green-100 text-green-800'
            ];
            $statusLabels = [
                'new' => 'Baru',
                'in_progress' => 'Sedang Diperbaiki',
                'done' => 'Selesai'
            ];
        @endphp
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$breakdownReport->status] }}">
            {{ $statusLabels[$breakdownReport->status] }}
        </span>
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $breakdownReport->urgency === 'urgent' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800' }}">
            {{ $breakdownReport->urgency === 'urgent' ? 'Urgent' : 'Tidak Urgent' }}
        </span>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Left Column - Basic Information -->
        <div class="space-y-6">
            <!-- Basic Information -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Dasar</h3>
                    <dl class="grid grid-cols-1 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Tanggal Laporan</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $breakdownReport->reported_at->format('d/m/Y H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Mesin</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $breakdownReport->machine->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Pelapor</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $breakdownReport->reporter->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Line</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $breakdownReport->line }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Shift</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $breakdownReport->shift }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Nomor Mesin/Pos</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $breakdownReport->machine_number }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Problem Description -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Deskripsi Masalah</h3>
                    <p class="text-sm text-gray-900">{{ $breakdownReport->problem_description }}</p>
                </div>
            </div>
        </div>

        <!-- Right Column - Maintenance Information -->
        <div class="space-y-6">
            @if($breakdownReport->status !== 'new')
                <!-- Repair Timeline -->
                <div class="bg-white shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Timeline Perbaikan</h3>
                        <dl class="grid grid-cols-1 gap-4">
                            @if($breakdownReport->repair_start_at)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Mulai Perbaikan</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $breakdownReport->repair_start_at->format('d/m/Y H:i') }}</dd>
                                </div>
                            @endif
                            @if($breakdownReport->repair_end_at)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Selesai Perbaikan</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $breakdownReport->repair_end_at->format('d/m/Y H:i') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Durasi Perbaikan</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        @php
                                            $duration = $breakdownReport->repair_start_at->diff($breakdownReport->repair_end_at);
                                            echo $duration->format('%h jam %i menit');
                                        @endphp
                                    </dd>
                                </div>
                            @endif
                            @if($breakdownReport->maintenanceLeader)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Leader Teknisi</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $breakdownReport->maintenanceLeader->name }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </div>
            @endif

            @if($breakdownReport->status === 'done')
                <!-- Maintenance Details -->
                <div class="bg-white shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Detail Perbaikan</h3>
                        
                        <!-- Event Types -->
                        @if($breakdownReport->eventTypes->count() > 0)
                            <div class="mb-4">
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Jenis Kerusakan</h4>
                                <div class="flex flex-wrap gap-1">
                                    @foreach($breakdownReport->eventTypes as $eventType)
                                        <span class="inline-flex items-center px-2 py-1 rounded text-xs bg-blue-100 text-blue-800">
                                            {{ $eventType->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Cause Types -->
                        @if($breakdownReport->causeTypes->count() > 0)
                            <div class="mb-4">
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Penyebab Kerusakan</h4>
                                <div class="flex flex-wrap gap-1">
                                    @foreach($breakdownReport->causeTypes as $causeType)
                                        <span class="inline-flex items-center px-2 py-1 rounded text-xs bg-orange-100 text-orange-800">
                                            {{ $causeType->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Parts Replaced -->
                        @if($breakdownReport->breakdownParts->count() > 0)
                            <div class="mb-4">
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Part yang Diganti</h4>
                                <div class="space-y-2">
                                    @foreach($breakdownReport->breakdownParts as $part)
                                        <div class="flex justify-between items-center text-sm">
                                            <span>{{ $part->partType->name }}</span>
                                            <span class="text-gray-600">Qty: {{ $part->quantity }}</span>
                                            @if($part->notes)
                                                <span class="text-gray-500 text-xs">({{ $part->notes }})</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Responsibility -->
                        @if($breakdownReport->breakdownResponsibility)
                            <div class="mb-4">
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Tanggung Jawab</h4>
                                @php
                                    $responsibilityLabels = [
                                        'design_workshop' => 'Design/Workshop',
                                        'supplier_part' => 'Supplier Part',
                                        'production_assy' => 'Produksi/Assy',
                                        'operator_mtc' => 'Operator MTC',
                                        'other' => 'Lain-lain'
                                    ];
                                @endphp
                                <p class="text-sm text-gray-900">{{ $responsibilityLabels[$breakdownReport->breakdownResponsibility->responsibility] }}</p>
                                @if($breakdownReport->breakdownResponsibility->notes)
                                    <p class="text-sm text-gray-600 mt-1">{{ $breakdownReport->breakdownResponsibility->notes }}</p>
                                @endif
                            </div>
                        @endif

                        <!-- Machine Status -->
                        @if($breakdownReport->machine_operational)
                            <div class="mb-4">
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Status Mesin</h4>
                                <span class="inline-flex items-center px-2 py-1 rounded text-xs {{ $breakdownReport->machine_operational === 'yes' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $breakdownReport->machine_operational === 'yes' ? 'Mesin Langsung Proses' : 'Mesin Tidak Langsung Proses' }}
                                </span>
                            </div>
                        @endif

                        <!-- Technician Notes -->
                        @if($breakdownReport->technician_notes)
                            <div>
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Catatan Teknisi</h4>
                                <p class="text-sm text-gray-900">{{ $breakdownReport->technician_notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
