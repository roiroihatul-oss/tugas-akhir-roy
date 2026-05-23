<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    public function index() {
        return view('admin.dashboard', ['totalMateri' => 20, 'totalKuis' => 50]);
    }
}