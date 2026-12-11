<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $permissions = Permission::when($search, fn ($q) => $q->where('name', 'like', "%{$search}%")
            ->orWhere('slug', 'like', "%{$search}%"))
            ->latest()->paginate(10)->appends(['search' => $search]);
        return view("permissions.index", compact("permissions", "search"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("permissions.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "name" => "required|unique:permissions",
        ]);

        Permission::create([
            "name" => $request->name,
        ]);

        return redirect()->route("permissions.index")
            ->with("success", "Permission created successfully");
    }

    /**
     * Display the specified resource.
     */
    public function show(Permission $permission)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Permission $permission)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Permission $permission)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permission $permission)
    {
        $permission->delete();

        return redirect()->route("permissions.index")
            ->with("success", "Permission deleted successfully");
    }
}
