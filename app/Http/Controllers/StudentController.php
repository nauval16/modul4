<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index() {
    $students = [
        [
            'name' => 'Nauval Rafi',
            'major' => 'Information System',
            'age' => 21,
            'courses' => ['Pemrograman web', 'Database', 'Cloud Computing'],
        ],
        [
            'name' => 'Alok',
            'major' => 'Informatika',
            'age' => 22,
            'courses' => ['Pemrograman web', 'UI Design', 'Cloud Computing'],
        ],
    ];

    return view('students.index', compact('students'));
}
}
