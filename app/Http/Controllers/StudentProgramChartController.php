<?php


namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Program;
use App\Models\Student;
use Illuminate\Support\Facades\DB;


class StudentProgramChartController extends Controller
{
    // ไฟล์ StudentProgramChartController.php

public function index() {
    $results = DB::table('students')
        ->join('programs', 'students.std_pgm_id', '=', 'programs.id')
        ->select(DB::raw('count(*) as student_count'), 'programs.pgm_name as program_name')
        ->groupBy('program_name')
        ->get();

    // แยกข้อมูลเป็น array เพื่อใช้ในกราฟ
    $labels = $results->pluck('program_name'); // ดึงชื่อสาขา
    $dataValues = $results->pluck('student_count'); // ดึงจำนวนนักศึกษา

    return view('chart_view', compact('labels', 'dataValues'));
}
}
