@extends('admin.layouts.main')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ $title }}</h1>
    <div>
        <a href="{{ route('admin.wakasek.usage-intensity', ['period' => 'week']) }}" class="btn btn-sm {{ $period == 'week' ? 'btn-primary' : 'btn-light' }}">Minggu Ini</a>
        <a href="{{ route('admin.wakasek.usage-intensity', ['period' => 'month']) }}" class="btn btn-sm {{ $period == 'month' ? 'btn-primary' : 'btn-light' }}">Bulan Ini</a>
        <a href="{{ route('admin.wakasek.usage-intensity', ['period' => 'semester']) }}" class="btn btn-sm {{ $period == 'semester' ? 'btn-primary' : 'btn-light' }}">Semester Ini</a>
    </div>
</div>

<div class="row">
    <!-- Chart Section -->
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Grafik Penggunaan Harian</h6>
            </div>
            <div class="card-body">
                <div class="chart-area" style="position: relative; height: 300px;">
                    <canvas id="dailyUsageChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Peak Hours Section -->
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Jam Sibuk</h6>
            </div>
            <div class="card-body">
                <div class="chart-pie pt-4 pb-2" style="position: relative; height: 250px;">
                    <canvas id="peakHoursChart"></canvas>
                </div>
                <div class="mt-4 text-center small">
                    <span class="mr-2">
                        <i class="fas fa-circle text-primary"></i> Waktu Paling Padat
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Comparison Table -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Perbandingan Penggunaan Antar Laboratorium</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Laboratorium</th>
                        <th>Penanggung Jawab</th>
                        <th>Total Sesi</th>
                        <th>Persentase</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($labComparisonData as $lab)
                    <tr>
                        <td>{{ $lab->nama_labor }}</td>
                        <td>{{ $lab->penanggungJawabUser->nama ?? 'Belum ditentukan' }}</td>
                        <td>{{ $lab->jadwal_count }}</td>
                        <td>
                            @php
                                // Calculate simple percentage relative to max possible sessions (say 100 as baseline for now)
                                $percent = $lab->jadwal_count > 0 ? min(100, ($lab->jadwal_count / 50) * 100) : 0;
                            @endphp
                            <div class="progress">
                                <div class="progress-bar bg-info" role="progressbar" style="width: {{ $percent }}%" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">{{ round($percent) }}%</div>
                            </div>
                        </td>
                        <td>
                            @if($lab->jadwal_count > 10)
                                <span class="badge bg-success">Sangat Aktif</span>
                            @elseif($lab->jadwal_count > 0)
                                <span class="badge bg-warning text-dark">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Jarang Digunakan</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Prepare Data for Daily Usage
    const labUsageData = @json($labUsageData);
    
    // Process data for Chart.js
    const labels = [];
    const datasets = [];
    const colors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796', '#5a5c69'];
    
    // We need to extract all unique dates and lab names
    // This is a simplified logic, assuming labUsageData is grouped by Lab ID
    let colorIdx = 0;
    
    Object.keys(labUsageData).forEach(labId => {
        const labRecords = labUsageData[labId];
        if (labRecords.length > 0) {
            const laborName = labRecords[0].labor.nama_labor;
            const dataPoints = labRecords.map(r => ({x: r.date, y: r.count}));
            
            datasets.push({
                label: laborName,
                data: dataPoints,
                backgroundColor: colors[colorIdx % colors.length],
                borderColor: colors[colorIdx % colors.length],
                borderWidth: 1,
                fill: false
            });
            colorIdx++;
        }
    });

    // Extract all unique dates across all labs for consistent X-axis
    const allDates = new Set();
    Object.values(labUsageData).forEach(labRecords => {
        labRecords.forEach(record => allDates.add(record.date));
    });
    const sortedDates = Array.from(allDates).sort();

    // Daily Usage Line/Bar Chart
    const ctxDaily = document.getElementById('dailyUsageChart').getContext('2d');
    new Chart(ctxDaily, {
        type: 'bar',
        data: {
            labels: sortedDates,
            datasets: datasets
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    type: 'category',
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Peak Hours Chart
    const peakHoursData = @json($peakHours);
    const hourLabels = peakHoursData.map(d => d.hour + ':00');
    const hourCounts = peakHoursData.map(d => d.count);
    
    const ctxPeak = document.getElementById('peakHoursChart').getContext('2d');
    new Chart(ctxPeak, {
        type: 'doughnut',
        data: {
            labels: hourLabels,
            datasets: [{
                data: hourCounts,
                backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'],
                hoverBackgroundColor: ['#2e59d9', '#17a673', '#2c9faf', '#dda20a', '#be2617'],
                hoverBorderColor: "rgba(234, 236, 244, 1)",
            }],
        },
        options: {
            maintainAspectRatio: false,
            tooltips: {
                backgroundColor: "rgb(255,255,255)",
                bodyFontColor: "#858796",
                borderColor: '#dddfeb',
                borderWidth: 1,
                xPadding: 15,
                yPadding: 15,
                displayColors: false,
                caretPadding: 10,
            },
            legend: {
                display: true
            },
            cutoutPercentage: 80,
        },
    });
</script>
@endsection
