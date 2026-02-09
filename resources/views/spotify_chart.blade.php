@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto my-10 px-4">
    <div class="bg-slate-900 shadow-2xl rounded-3xl overflow-hidden p-8 border border-green-500/20">
        <h1 class="text-4xl font-extrabold text-center text-white mb-2">Spotify <span class="text-green-500">2024</span></h1>
        <p class="text-gray-400 text-center mb-10 tracking-widest uppercase text-sm">Most Streamed Tracks Score Analysis</p>
        
        <div class="relative w-full" style="height: 500px;">
            <canvas id="spotifyBarChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('spotifyBarChart').getContext('2d');
    
    // สร้าง Gradient สีเขียวแบบ Spotify
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(30, 215, 96, 1)');   // สีเขียวสว่าง
    gradient.addColorStop(1, 'rgba(15, 83, 38, 0.8)');  // สีเขียวเข้ม

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($labels) !!}, // ดึงตัวแปรจาก Controller
            datasets: [{
                label: 'Track Score',
                data: {!! json_encode($dataset) !!}, // ดึงตัวแปรจาก Controller
                backgroundColor: gradient,
                borderColor: '#1DB954',
                borderWidth: 1,
                borderRadius: 8, // ทำมุมแท่งกราฟให้โค้งมน
                hoverBackgroundColor: '#1ed760',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    labels: { color: '#ffffff', font: { size: 14, weight: 'bold' } }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255, 255, 255, 0.05)' },
                    ticks: { color: '#94a3b8' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#94a3b8', font: { size: 12 } }
                }
            }
        }
    });
</script>
@endsection