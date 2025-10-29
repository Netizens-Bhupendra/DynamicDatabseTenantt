<?php

namespace Modules\Tenant\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class TenantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tenants = Tenant::get();
        return Inertia::render('Tenant/Index', [
            'tenants' => $tenants,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Tenant/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        $validate = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8'
        ]);

        // make the password hash
        $validate['password'] = Hash::make($validate['password']);
        Tenant::create($validate);

        return redirect()->route('tenants.index')->with('success', 'Tenant created successfully!');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('tenant::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tenant = Tenant::find($id);
        return Inertia::render('Tenant/Edit', [
            'tenant' => $tenant,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {
        $validate = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8'
        ]);

        $tenant = Tenant::find($id);

        // if the password is changed, make the hash
        if (!empty($validate['password'])) {
            $validate['password'] = Hash::make($validate['password']);
        }

        $tenant->update($validate);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        Tenant::find($id)->delete();
        return redirect()->route('tenants.index')->with('success', 'Tenant deleted successfully!');
    }
}
