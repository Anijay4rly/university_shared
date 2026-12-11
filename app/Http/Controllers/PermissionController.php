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
            "name" => "required|string|max:255|unique:permissions,name",
            "slug" => "required|string|max:255|unique:permissions,slug",
        ]);

        Permission::create([
            "name" => $request->name,
            "slug" => $request->slug,
        ]);

        return redirect()->route("permissions.index")
            ->with("success", "Permission created successfully");
    }

    /**
     * Display the specified resource.
     */
    public function show(Permission $permission)
    {
        $permission->load('roles');

        return view('permissions.show', compact('permission'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Permission $permission)
    {
        return view('permissions.edit', compact('permission'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            "name" => "required|string|max:255|unique:permissions,name," . $permission->id,
            "slug" => "required|string|max:255|unique:permissions,slug," . $permission->id,
        ]);

        $permission->update([
            "name" => $request->name,
            "slug" => $request->slug,
        ]);

        return redirect()->route("permissions.index")
            ->with("success", "Permission updated successfully");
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
