<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StmController extends Controller
{
    public function index() {
        return view('stm.index');
    }
}
