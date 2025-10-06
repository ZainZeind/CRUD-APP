@extends('layouts.app')

@section('title','Dashboard')
@section('content')
<h1>Dashboard Jumlah Mata Kuliah per Dosen</h1>

<canvas id="mkChart" height="120"></canvas>

<script>
    const ctx = document.getElementById('mkChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($labels) !!},
            datasets: [{
                label: 'Jumlah Mata Kuliah',
                data: {!! json_encode($values) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endsection
