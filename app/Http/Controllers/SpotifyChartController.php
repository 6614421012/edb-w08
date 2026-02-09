<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SpotifyChartController extends Controller
{
    public function index()
    {
        // ดึงข้อมูลเพลงยอดนิยม 10 อันดับแรกที่มีคะแนนสูงที่สุด
        $spotifyData = DB::table('spotify_most_streamed_2024')
            ->select('track', 'track_score')
            ->orderBy('track_score', 'desc')
            ->limit(10)
            ->get();

        // เตรียมข้อมูลส่งไปที่ View
        $labels = $spotifyData->pluck('track'); // รายชื่อเพลง
        $dataset = $spotifyData->pluck('track_score'); // คะแนน Track Score

        return view('spotify_chart', compact('labels', 'dataset'));
    }
}