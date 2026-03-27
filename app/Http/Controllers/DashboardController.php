<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    $role = auth()->user()->role;

    return match($role) {
        1 => view('superadmin.dashboard'),
        2 => view('admin_administrasi.dashboard'),
        3 => view('admin_program.dashboard'),
        4 => view('user.dashboard'),
        default => abort(403),
    };
}
}
