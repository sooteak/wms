<?php

namespace App\Http\Controllers;

use App\Models\Material;

class DashboardController extends Controller
{
    public function index()
    {
        $materials = Material::all();

        return view('dashboard.index', compact('materials'));
    }
}
