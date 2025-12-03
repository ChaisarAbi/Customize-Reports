@extends('layouts.app')

@section('title', 'Analitik & Grafik')

@section('content')
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Analitik & Grafik</h1>
        <p class="mt-2 text-gray-600">Analisis data kerusakan mesin untuk pengambilan keputusan.</p>
    </div>

    <!-- Statistics Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Laporan</dt>
                            <dd class="text-lg font-medium text-gray-900 stat-total-reports">{{ $monthlyStats->sum('total_reports') }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-red-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Laporan Urgent</dt>
                            <dd class="text-lg font-medium text-gray-900 stat-urgent-reports">{{ $monthlyStats->sum('urgent_reports') }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Rata-rata Waktu Perbaikan</dt>
                            <dd class="text-lg font-medium text-gray-900 stat-avg-repair-time">
                                @php
                                    $avgTime = $monthlyStats->avg('avg_repair_time');
                                    echo $avgTime ? round($avgTime) . ' menit' : 'N/A';
                                @endphp
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Mesin Terbanyak Kerusakan</dt>
                            <dd class="text-lg font-medium text-gray-900 stat-top-machine">
                                @if($machineBreakdowns->count() > 0)
                                    {{ $machineBreakdowns->first()->machine->name }}
                                @else
                                    N/A
                                @endif
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="bg-white shadow rounded-lg mb-8">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Filter Analitik</h3>
            <form id="analyticsFilter" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Month Comparison -->
                <div>
                    <label for="month1" class="block text-sm font-medium text-gray-700">Bulan Pertama</label>
                    <select id="month1" name="month1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih Bulan</option>
                        @php
                            $months = [];
                            for ($i = 1; $i <= 12; $i++) {
                                $months[$i] = date('F', mktime(0, 0, 0, $i, 1));
                            }
                        @endphp
                        @foreach($months as $key => $month)
                            <option value="{{ $key }}">{{ $month }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="month2" class="block text-sm font-medium text-gray-700">Bulan Kedua</label>
                    <select id="month2" name="month2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih Bulan</option>
                        @foreach($months as $key => $month)
                            <option value="{{ $key }}">{{ $month }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="year" class="block text-sm font-medium text-gray-700">Tahun</label>
                    <select id="year" name="year" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih Tahun</option>
                        @php
                            $currentYear = date('Y');
                            for ($i = $currentYear; $i >= $currentYear - 5; $i--) {
                                echo "<option value='$i'>$i</option>";
                            }
                        @endphp
                    </select>
                </div>
                <!-- Weekly Filter -->
                <div>
                    <label for="weekFilter" class="block text-sm font-medium text-gray-700">Filter Per Minggu</label>
                    <select id="weekFilter" name="weekFilter" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Minggu</option>
                        <option value="1">Minggu 1</option>
                        <option value="2">Minggu 2</option>
                        <option value="3">Minggu 3</option>
                        <option value="4">Minggu 4</option>
                        <option value="5">Minggu 5</option>
                    </select>
                </div>
                <div class="md:col-span-2 flex items-end">
                    <button type="button" onclick="applyFilters()" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Terapkan Filter
                    </button>
                    <button type="button" onclick="resetFilters()" class="ml-3 inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Reset
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Charts Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Monthly Breakdown Chart -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Laporan Kerusakan Bulanan</h3>
                    <div class="text-sm text-gray-500" id="chartPeriod"></div>
                </div>
                <div class="h-64">
                    <canvas id="monthlyBreakdownChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Machine Breakdown Frequency -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Frekuensi Kerusakan Mesin</h3>
                <div class="h-64">
                    <canvas id="machineBreakdownChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Event Type Frequency -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Jenis Kerusakan Terbanyak</h3>
                <div class="h-64">
                    <canvas id="eventTypeChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Urgency Distribution -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Distribusi Urgensi</h3>
                <div class="h-64">
                    <canvas id="urgencyChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Tables -->
    <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Machines Table -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Mesin dengan Kerusakan Terbanyak</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mesin</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Kerusakan</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($machineBreakdowns as $machine)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $machine->machine->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $machine->breakdown_count }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Event Type Frequency Table -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Jenis Kerusakan Terbanyak</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Kerusakan</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Frekuensi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($eventTypeFrequency as $eventType)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $eventType->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $eventType->category }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $eventType->frequency }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Monthly Breakdown Chart
    const monthlyCtx = document.getElementById('monthlyBreakdownChart').getContext('2d');
    const monthlyChart = new Chart(monthlyCtx, {
        type: 'line',
        data: {
            labels: [
                @foreach($monthlyStats as $stat)
                    '{{ date("M Y", mktime(0, 0, 0, $stat->month, 1, $stat->year)) }}',
                @endforeach
            ],
            datasets: [{
                label: 'Total Laporan',
                data: [
                    @foreach($monthlyStats as $stat)
                        {{ $stat->total_reports }},
                    @endforeach
                ],
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.1
            }, {
                label: 'Laporan Urgent',
                data: [
                    @foreach($monthlyStats as $stat)
                        {{ $stat->urgent_reports }},
                    @endforeach
                ],
                borderColor: 'rgb(239, 68, 68)',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Machine Breakdown Chart - Modified colors
    const machineCtx = document.getElementById('machineBreakdownChart').getContext('2d');
    const machineChart = new Chart(machineCtx, {
        type: 'bar',
        data: {
            labels: [
                @foreach($machineBreakdowns as $machine)
                    '{{ $machine->machine->name }}',
                @endforeach
            ],
            datasets: [{
                label: 'Jumlah Kerusakan',
                data: [
                    @foreach($machineBreakdowns as $machine)
                        {{ $machine->breakdown_count }},
                    @endforeach
                ],
                backgroundColor: [
                    'rgba(59, 130, 246, 0.8)',   // Blue
                    'rgba(239, 68, 68, 0.8)',    // Red
                    'rgba(16, 185, 129, 0.8)',   // Green
                    'rgba(245, 158, 11, 0.8)',   // Yellow
                    'rgba(139, 92, 246, 0.8)',   // Purple
                    'rgba(236, 72, 153, 0.8)',   // Pink
                    'rgba(6, 182, 212, 0.8)',    // Cyan
                    'rgba(132, 204, 22, 0.8)',   // Lime
                    'rgba(249, 115, 22, 0.8)',   // Orange
                    'rgba(99, 102, 241, 0.8)'    // Indigo
                ],
                borderColor: [
                    'rgb(59, 130, 246)',
                    'rgb(239, 68, 68)',
                    'rgb(16, 185, 129)',
                    'rgb(245, 158, 11)',
                    'rgb(139, 92, 246)',
                    'rgb(236, 72, 153)',
                    'rgb(6, 182, 212)',
                    'rgb(132, 204, 22)',
                    'rgb(249, 115, 22)',
                    'rgb(99, 102, 241)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Jumlah Kerusakan'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Nama Mesin'
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Event Type Chart
    const eventCtx = document.getElementById('eventTypeChart').getContext('2d');
    const eventChart = new Chart(eventCtx, {
        type: 'doughnut',
        data: {
            labels: [
                @foreach($eventTypeFrequency as $eventType)
                    '{{ $eventType->name }}',
                @endforeach
            ],
            datasets: [{
                data: [
                    @foreach($eventTypeFrequency as $eventType)
                        {{ $eventType->frequency }},
                    @endforeach
                ],
                backgroundColor: [
                    '#3B82F6', '#EF4444', '#10B981', '#F59E0B', '#8B5CF6',
                    '#EC4899', '#06B6D4', '#84CC16', '#F97316', '#6366F1'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    // Urgency Chart (Sample data - you might need to calculate this)
    const urgencyCtx = document.getElementById('urgencyChart').getContext('2d');
    const urgencyChart = new Chart(urgencyCtx, {
        type: 'pie',
        data: {
            labels: ['Urgent', 'Tidak Urgent'],
            datasets: [{
                data: [{{ $monthlyStats->sum('urgent_reports') }}, {{ $monthlyStats->sum('total_reports') - $monthlyStats->sum('urgent_reports') }}],
                backgroundColor: ['#EF4444', '#10B981']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    // Filter Functions
    function applyFilters() {
        const month1 = document.getElementById('month1').value;
        const month2 = document.getElementById('month2').value;
        const year = document.getElementById('year').value;
        const weekFilter = document.getElementById('weekFilter').value;
        
        // Build query parameters
        const params = new URLSearchParams();
        if (month1) params.append('month1', month1);
        if (month2) params.append('month2', month2);
        if (year) params.append('year', year);
        if (weekFilter) params.append('week', weekFilter);
        
        // Show loading state
        const applyBtn = document.querySelector('button[onclick="applyFilters()"]');
        const originalText = applyBtn.innerHTML;
        applyBtn.innerHTML = '<span class="animate-spin mr-2">⟳</span> Memproses...';
        applyBtn.disabled = true;
        
        // Fetch filtered data
        fetch(`/maintenance/analytics/filter?${params.toString()}`)
            .then(response => response.json())
            .then(data => {
                // Update charts with filtered data
                updateCharts(data);
                
                // Update chart period display
                updateChartPeriod(month1, month2, year, weekFilter);
                
                // Restore button
                applyBtn.innerHTML = originalText;
                applyBtn.disabled = false;
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat memproses filter.');
                applyBtn.innerHTML = originalText;
                applyBtn.disabled = false;
            });
    }

    function resetFilters() {
        document.getElementById('month1').value = '';
        document.getElementById('month2').value = '';
        document.getElementById('year').value = '';
        document.getElementById('weekFilter').value = '';
        
        // Reload page to show original data
        window.location.href = '/maintenance/analytics';
    }

    function updateChartPeriod(month1, month2, year, week) {
        const periodElement = document.getElementById('chartPeriod');
        let periodText = 'Semua Periode';
        
        if (year) {
            periodText = `Tahun ${year}`;
            
            if (month1 && month2) {
                const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                                   'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                periodText = `Perbandingan ${monthNames[month1-1]} vs ${monthNames[month2-1]} ${year}`;
            } else if (month1) {
                const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                                   'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                periodText = `${monthNames[month1-1]} ${year}`;
            }
            
            if (week) {
                periodText += ` - Minggu ${week}`;
            }
        }
        
        periodElement.textContent = periodText;
    }

    function updateCharts(data) {
        // Update Monthly Breakdown Chart
        if (data.monthlyStats) {
            monthlyChart.data.labels = data.monthlyStats.map(stat => 
                `${new Date(stat.year, stat.month - 1).toLocaleString('id-ID', { month: 'short' })} ${stat.year}`
            );
            monthlyChart.data.datasets[0].data = data.monthlyStats.map(stat => stat.total_reports);
            monthlyChart.data.datasets[1].data = data.monthlyStats.map(stat => stat.urgent_reports);
            monthlyChart.update();
        }

        // Update Machine Breakdown Chart
        if (data.machineBreakdowns) {
            machineChart.data.labels = data.machineBreakdowns.map(machine => machine.machine.name);
            machineChart.data.datasets[0].data = data.machineBreakdowns.map(machine => machine.breakdown_count);
            
            // Update colors for new data
            const colors = [
                'rgba(59, 130, 246, 0.8)', 'rgba(239, 68, 68, 0.8)', 'rgba(16, 185, 129, 0.8)',
                'rgba(245, 158, 11, 0.8)', 'rgba(139, 92, 246, 0.8)', 'rgba(236, 72, 153, 0.8)',
                'rgba(6, 182, 212, 0.8)', 'rgba(132, 204, 22, 0.8)', 'rgba(249, 115, 22, 0.8)',
                'rgba(99, 102, 241, 0.8)'
            ];
            machineChart.data.datasets[0].backgroundColor = colors.slice(0, data.machineBreakdowns.length);
            machineChart.update();
        }

        // Update Event Type Chart
        if (data.eventTypeFrequency) {
            eventChart.data.labels = data.eventTypeFrequency.map(event => event.name);
            eventChart.data.datasets[0].data = data.eventTypeFrequency.map(event => event.frequency);
            eventChart.update();
        }

        // Update Urgency Chart
        if (data.urgencyData) {
            urgencyChart.data.datasets[0].data = [data.urgencyData.urgent, data.urgencyData.non_urgent];
            urgencyChart.update();
        }

        // Update statistics
        if (data.stats) {
            document.querySelectorAll('.stat-total-reports').forEach(el => {
                el.textContent = data.stats.total_reports || 0;
            });
            document.querySelectorAll('.stat-urgent-reports').forEach(el => {
                el.textContent = data.stats.urgent_reports || 0;
            });
            document.querySelectorAll('.stat-avg-repair-time').forEach(el => {
                el.textContent = data.stats.avg_repair_time ? `${Math.round(data.stats.avg_repair_time)} menit` : 'N/A';
            });
            document.querySelectorAll('.stat-top-machine').forEach(el => {
                el.textContent = data.stats.top_machine || 'N/A';
            });
        }
    }

    // Initialize chart period display
    updateChartPeriod('', '', '', '');
});
</script>
@endsection
