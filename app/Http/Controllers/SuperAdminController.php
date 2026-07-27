<?php

namespace App\Http\Controllers;

use App\Models\Company;

class SuperAdminController extends Controller
{
    public function index()
    {
        $companies = Company::latest()->paginate(10);

        return view('dashboard.superAdmin', compact('companies'));
    }
}
