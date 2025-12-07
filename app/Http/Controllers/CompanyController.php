<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CompanyController extends Controller
{
    public function create()
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Only SuperAdmin can create companies.');
        }

        return view('companies.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            return back()->withErrors(['error' => 'Only SuperAdmin can create companies.']);
        }

        $request->validate([
            'company_name' => 'required|string|max:255',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|unique:users,email',
            'admin_password' => 'required|string|min:8|confirmed',
        ]);

        $company = Company::create([
            'name' => $request->company_name,
        ]);

        $adminRole = Role::where('name', 'Admin')->first();

        User::create([
            'name' => $request->admin_name,
            'email' => $request->admin_email,
            'password' => Hash::make($request->admin_password),
            'company_id' => $company->id,
            'role_id' => $adminRole->id,
        ]);

        return redirect()->route('dashboard')->with('success', 'Company and Admin created successfully!');
    }
}