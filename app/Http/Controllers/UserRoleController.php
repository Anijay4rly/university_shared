<?php

namespace App\Http\Controllers;

use App\Models\UserRole;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;

class UserRoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $userRoles = UserRole::with(['user', 'role'])
            ->when($search, fn ($q) => $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"))
                ->orWhereHas('role', fn ($r) => $r->where('name', 'like', "%{$search}%")))
            ->latest()->paginate(10)->appends(['search' => $search]);
        return view("user-roles.index", compact("userRoles", "search"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::latest()->get();
        $roles = Role::latest()->get();
        return view("user-roles.create", compact("users", "roles"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "user_id" => "required|exists:users,id",
            "role_id" => "required|exists:roles,id",
        ]);

        UserRole::create([
            "user_id" => $request->user_id,
            "role_id" => $request->role_id,
        ]);

        return redirect()->route("user-roles.index")
            ->with("success", "User role assigned successfully");
    }

    /**
     * Display the specified resource.
     */
    public function show(UserRole $userRole)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(UserRole $userRole)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, UserRole $userRole)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UserRole $userRole)
    {
        $userRole->delete();

        return redirect()->route("user-roles.index")
            ->with("success", "User role removed successfully");
    }
}
