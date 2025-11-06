<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ZoneController extends Controller
{
    public function index()
    {
        return view('admin.zones.index');
    }

    public function create()
    {
        return view('admin.zones.create');
    }

    public function store(Request $request)
    {
        return view('admin.zones.store');
    }
}
