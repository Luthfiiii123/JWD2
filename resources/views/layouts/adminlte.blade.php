@extends('adminlte::page')

@section('title', 'Dashboard Admin')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
        <p>Selamat datang di Aplikasi Catatan</p>
         <div class="row">
            <div class="col-md-12">
                <div class="card card-dark">
                    <div class="card-header">
                        <h3 class="card-title">Jumlah Catatan Berdasarkan Kategori</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="catatanChart" height="100"></canvas>
                    </div>
                </div>
            </div>
         </div>
@stop

@section('css')
<!-- tambahkan css jika perlu -->
@stop

@section('js')
<!-- tambahkan js jika perlu -->
 <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

 <script>
    const ctx = document.getElementById('catatanChart').getContext('2d');

    const labels = @json($labels);
    const totals = @json($totals);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Total Catatan',
                data: totals,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
 </script>
@stop