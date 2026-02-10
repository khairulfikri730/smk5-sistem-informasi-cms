@extends('admin.layouts.main')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ $title }}</h1>
    <div class="btn-group">
        <a href="{{ route('admin.wakasek.academic-report', ['period' => 'month']) }}" class="btn btn-sm {{ $period == 'month' ? 'btn-primary' : 'btn-outline-primary' }}">Bulan Ini</a>
        <a href="{{ route('admin.wakasek.academic-report', ['period' => 'semester']) }}" class="btn btn-sm {{ $period == 'semester' ? 'btn-primary' : 'btn-outline-primary' }}">Semester Ini</a>
        <a href="{{ route('admin.wakasek.academic-report', ['period' => 'year']) }}" class="btn btn-sm {{ $period == 'year' ? 'btn-primary' : 'btn-outline-primary' }}">Tahun Ini</a>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2 border-0 border-start border-4 border-primary">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Sesi Praktikum</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $summary['total_sesi_praktikum'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-calendar-check fa-2x text-gray-300 display-6 text-primary opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2 border-0 border-start border-4 border-success">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Jam Praktikum</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $summary['total_jam_praktikum'] }} Jam</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-clock fa-2x text-gray-300 display-6 text-success opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2 border-0 border-start border-4 border-info">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Lab Terfavorit</div>
                        <div class="h6 mb-0 font-weight-bold text-gray-800 text-truncate" style="max-width: 150px;">
                            {{ $summary['lab_paling_sering_digunakan']->labor->nama_labor ?? '-' }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-award fa-2x text-gray-300 display-6 text-info opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2 border-0 border-start border-4 border-warning">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Insiden / Gangguan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $summary['gangguan_praktikum'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-exclamation-triangle fa-2x text-gray-300 display-6 text-warning opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Tren Pelaksanaan Praktikum</h6>
            </div>
            <div class="card-body">
                <div class="chart-area" style="height: 350px;">
                    <canvas id="trendChart"></canvas>
                </div>
                <hr>
                <div class="mt-3">
                    <h5 class="font-weight-bold">Analisis Singkat:</h5>
                    <p>
                        Pada periode {{ $period == 'month' ? 'bulan ini' : ($period == 'semester' ? 'semester ini' : 'tahun ini') }}, 
                        kegiatan praktikum terbanyak dilakukan pada mata pelajaran 
                        <strong>{{ $summary['mata_pelajaran_terbanyak']->mata_pelajaran ?? '...' }}</strong> 
                        dengan total <strong>{{ $summary['mata_pelajaran_terbanyak']->total ?? 0 }} sesi</strong>.
                        
                        @if($summary['gangguan_praktikum'] > 0)
                            Terdapat <span class="text-danger fw-bold">{{ $summary['gangguan_praktikum'] }} laporan gangguan</span> yang perlu menjadi perhatian untuk kelancaran akademik ke depan.
                        @else
                            <span class="text-success fw-bold">Tidak ada gangguan signifikan</span> yang dilaporkan, proses pembelajaran berjalan lancar.
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const monthlyData = @json($monthlyData);
    
    // Process data for chart
    const labels = monthlyData.map(d => {
        const date = new Date(d.tahun, d.bulan - 1); // Month is 0-indexed in JS
        return date.toLocaleString('default', { month: 'long', year: 'numeric' });
    });
    
    const data = monthlyData.map(d => d.total_sesi);

    const ctx = document.getElementById('trendChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Sesi Praktikum',
                lineTension: 0.3,
                backgroundColor: "rgba(78, 115, 223, 0.05)",
                borderColor: "rgba(78, 115, 223, 1)",
                pointRadius: 3,
                pointBackgroundColor: "rgba(78, 115, 223, 1)",
                pointBorderColor: "rgba(78, 115, 223, 1)",
                pointHoverRadius: 3,
                pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
                pointHoverBorderColor: "rgba(78, 115, 223, 1)",
                pointHitRadius: 10,
                pointBorderWidth: 2,
                data: data,
            }],
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>
@endsection
