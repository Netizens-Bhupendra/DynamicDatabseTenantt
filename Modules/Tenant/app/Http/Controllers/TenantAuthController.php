<?php

namespace Modules\Tenant\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Inertia\Inertia;

class TenantAuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('tenant::index');
    }

    public function showLogin()
    {
        return Inertia::render('Tenant/Login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);


        $tenant = Tenant::where('email', $credentials['email'])->first();

        if (!$tenant || !Hash::check($credentials['password'], $tenant->password)) {
            return back()->withErrors([
                'email' => 'Invalid email or password.',
            ]);
        }

        session(['tenant_id' => $tenant->id]);

        return redirect()->route('products.index');
    }

    public function logout()
    {
        Session::forget('tenant_id');
        return redirect()->route('tenant.login')->with('success', 'Logged out successfully.');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tenant::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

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
        return view('tenant::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}
}
