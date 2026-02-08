<?php


namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Program;
use App\Models\Student;
use Illuminate\Support\Facades\DB;


class StudentProgramChartController extends Controller
{
    public function index(){
       // ปรับปรุงบรรทัดที่ 16-21 เป็นโค้ดชุดนี้
$studentCount = DB::table('students') // เปลี่ยนจาก 'student' เป็น 'students'
    ->select('programs.pgm_name', DB::raw('count(*) as student_count'))
    ->join('programs', 'students.std_pgm_id', '=', 'programs.id') // เปลี่ยนเป็น programs
    ->groupBy('programs.pgm_name')
    ->pluck('student_count', 'pgm_name');
        $labels = $studentCount->keys();
        $data = $studentCount->values();
        return view('student.student_program_chart',compact('labels','data'));
    }
}
