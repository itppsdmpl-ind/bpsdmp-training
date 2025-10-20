{{-- resources/views/landing.blade.php --}}
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Realisasi Daya Serap Anggaran 2025 - Badan Pengembangan SDM Perhubungan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f7f9fc; }
        .card-kpi { border-radius: .75rem; }
        .progress { height: 14px; }
        .small-muted { font-size: .85rem; color:#6c757d; }
    </style>
</head>
<body>
@php
    // Default data kalau controller belum mengirimkan data
    $months = $months ?? ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep'];
    $realizations = $realizations ?? [120000000, 90000000, 150000000, 130000000, 110000000, 140000000, 160000000, 100000000, 170000000];
    $programs = $programs ?? [
        ['name'=>'Pelatihan SDM Regional','budget'=>700000000,'realisasi'=>560000000],
        ['name'=>'Sertifikasi Kompetensi','budget'=>300000000,'realisasi'=>240000000],
        ['name'=>'Riset & Pengembangan','budget'=>400000000,'realisasi'=>320000000],
        ['name'=>'Kerjasama Internasional','budget'=>200000000,'realisasi'=>150000000],
    ];
    $total_budget = $total_budget ?? array_sum(array_column($programs,'budget'));
    $total_realisasi = $total_realisasi ?? array_sum(array_column($programs,'realisasi'));
    $absorption_rate = $total_budget > 0 ? round(($total_realisasi / $total_budget) * 100,2) : 0;
    $monthly_total = array_sum($realizations);
@endphp

<div class="container py-4">
    <header class="d-flex align-items-center mb-4">
        <div>
            <h2 class="mb-0">Realisasi Daya Serap Anggaran 2025</h2>
            <div class="small-muted">Badan Pengembangan SDM Perhubungan — Sampai dengan September 2025</div>
        </div>
    </header>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card card-kpi p-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="small-muted">Total Anggaran</div>
                        <h4 class="mb-0">Rp {{ number_format($total_budget,0,',','.') }}</h4>
                    </div>
                    <div class="text-end">
                        <div class="small-muted">Sampai Sep</div>
                        <div class="text-success fw-semibold">Tahun 2025</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card card-kpi p-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="small-muted">Total Realisasi</div>
                        <h4 class="mb-0">Rp {{ number_format($total_realisasi,0,',','.') }}</h4>
                    </div>
                    <div class="text-end">
                        <div class="small-muted">Periode</div>
                        <div class="text-primary fw-semibold">Jan - Sep</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card card-kpi p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small-muted">Tingkat Serap</div>
                        <h4 class="mb-0">{{ $absorption_rate }}%</h4>
                    </div>
                    <div style="width:45%">
                        <div class="small-muted text-end">Bulan ini (Sep)</div>
                        @php $sep = $realizations[count($realizations)-1] ?? 0; $sep_pct = $total_budget>0 ? round(($sep/$total_budget)*100,1):0; @endphp
                        <div class="progress mt-2">
                            <div class="progress-bar bg-info" role="progressbar" style="width: {{ min($sep_pct,100) }}%" aria-valuenow="{{ $sep_pct }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="small-muted text-end mt-1">{{ number_format($sep,0,',','.') }} ({{ $sep_pct }}%)</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row gy-4">
        <div class="col-12 col-lg-8">
            <div class="card p-3">
                <h5 class="mb-3">Tren Realisasi per Bulan (Jan - Sep)</h5>
                <canvas id="monthlyChart" height="120"></canvas>
                <div class="small-muted mt-2">Total realisasi bulanan: Rp {{ number_format($monthly_total,0,',','.') }}</div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card p-3 mb-3">
                <h6 class="mb-2">Distribusi Realisasi per Program</h6>
                <canvas id="programPie" height="200"></canvas>
            </div>

            <div class="card p-3">
                <h6 class="mb-3">Rincian Program</h6>
                <div class="list-group">
                    @foreach($programs as $p)
                        @php
                            $pct = $p['budget']>0 ? round(($p['realisasi']/$p['budget'])*100,1) : 0;
                        @endphp
                        <div class="list-group-item">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ $p['name'] }}</h6>
                                <small class="small-muted">{{ $pct }}%</small>
                            </div>
                            <div class="small-muted mb-2">Realisasi: Rp {{ number_format($p['realisasi'],0,',','.') }} / Rp {{ number_format($p['budget'],0,',','.') }}</div>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" style="width: {{ min($pct,100) }}%" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <footer class="mt-4 text-muted small text-center">
        Data untuk publikasi internal — Badan Pengembangan SDM Perhubungan. Periode: Januari — September 2025.
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const months = {!! json_encode($months) !!};
    const monthlyData = {!! json_encode($realizations) !!};
    const programLabels = {!! json_encode(array_column($programs,'name')) !!};
    const programData = {!! json_encode(array_map(function($p){return $p['realisasi'];}, $programs)) !!};

    // Monthly bar chart
    new Chart(document.getElementById('monthlyChart'), {
        type: 'bar',
        data: {
            labels: months,
            datasets: [{
                label: 'Realisasi (Rp)',
                data: monthlyData,
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54,162,235,1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    ticks: {
                        callback: function(value){ return 'Rp ' + value.toLocaleString('id-ID'); }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context){
                            return 'Rp ' + Number(context.parsed.y).toLocaleString('id-ID');
                        }
                    }
                },
                legend: { display: false }
            },
            responsive: true,
            maintainAspectRatio: false
        }
    });

    // Program pie chart
    new Chart(document.getElementById('programPie'), {
        type: 'doughnut',
        data: {
            labels: programLabels,
            datasets: [{
                data: programData,
                backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545','#6f42c1','#fd7e14'],
                hoverOffset: 6
            }]
        },
        options: {
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context){
                            const value = Number(context.parsed);
                            return context.label + ': Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                },
                legend: { position: 'bottom' }
            },
            responsive: true,
            maintainAspectRatio: false
        }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>