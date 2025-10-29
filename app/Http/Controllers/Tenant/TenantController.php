<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::get();
        return Inertia::render('Tenant/Index', ['tenants' => $tenants]);
    }

    public function create()
    {
        return Inertia::render('Tenant/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:tenants,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        // Step 1: Save tenant first — this will generate UUID
        $tenant = new Tenant();
        $tenant->name = $request->name;
        $tenant->email = $request->email;
        $tenant->password = Hash::make($request->password);
        $tenant->save();


        // Step 2: Now UUID exists, set db_name
        $tenant->db_name = 'tenant_' . str_replace('-', '_', $tenant->id);
        $tenant->save();

        return redirect()->route('tenants.index')
            ->with('success', 'Tenant created successfully!');
    }
}
