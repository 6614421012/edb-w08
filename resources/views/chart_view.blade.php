@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto my-10 px-4">
    <div class="bg-white shadow-2xl rounded-3xl overflow-hidden p-8">
        <h2 class="text-3xl font-bold text-center text-red-500 mb-8">student</h2>
        
        <div class="relative" style="height:50vh; width:100%">
            <canvas id="myStudentChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('myStudentChart');

    new Chart(ctx, {
        type: 'bar', // กำหนดเป็นกราฟแท่ง
        data: {
            labels: {!! json_encode($labels) !!}, // ชื่อสาขาจาก Controller
            datasets: [{
                label: 'จำนวนนักศึกษา (คน)',
                data: {!! json_encode($dataValues) !!}, // ตัวเลขจาก Controller
                backgroundColor: 'rgba(244, 114, 131, 0.8)', // สีชมพูเหมือนในรูปตัวอย่าง
                borderColor: 'rgba(244, 114, 131, 1)',
                borderWidth: 1,
                borderRadius: 5 // ทำมุมโค้งให้แท่งกราฟดูทันสมัย
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });
</script>
@endsection