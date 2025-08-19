<?php

namespace App\Http\Controllers;

use App\DataTables\RolesDataTable;
use App\Models\Permission;
use App\Models\Role;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RolesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    private const SUPER_ADMIN = 'superAdmin';

    public function index(RolesDataTable $dataTable)
    {
        authorizeAction('list_roles');

        return $dataTable->render('dashboard.roles.list');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        authorizeAction('create_roles');

        $permissions = Permission::all();

        return view('dashboard.roles.create', compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'role' => 'required|string|unique:roles,name',
        ]);

        try {
            $role = Role::create([
                'name' => $request->role,
            ]);

            $role->permissions()->sync($request->permissions);

            if ($role) {
                return back()->with('message', 'Role created succesfully');
            }
        } catch (Exception $e) {
            return back()->with('failure', 'Something went wrong');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        authorizeAction('edit_role');

        $role = Role::findOrFail($request->role);

        if ($role->name === self::SUPER_ADMIN) {
            return back()->with('failure', 'This role cannot be edited');
        }

        $permissions = Permission::all();

        return view('dashboard.roles.edit', compact('role', 'permissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $role = Role::findOrFail($id);
        $request->validate([
            'role' => ['required', Rule::unique('roles', 'name')->ignore($id)],
        ]);

        try {
            $update = $role->update([
                'name' => $request->role,
            ]);
            $role->permissions()->sync($request->permissions);

            if ($update) {
                return redirect()->route('roles.index')->with('message', 'Role updated successfully');
            }
        } catch (Exception $e) {
            return back()->with('failure', 'Something went wrong');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        authorizeAction('delete_role');
        $role = Role::find($id);

        try {

            $role = Role::find($id);

            if ($role->name === 'superAdmin') {

                return back()->with('failure', 'This role cannot be deleted');
            }

            if ($role->user->isEmpty()) {
                $role->delete();

                return redirect(route('roles.index'))->with('message', 'Role deleted successfully');
            }

            return back()->with('failure', 'This role is associated with a user ,Try to change the user Role First');
        } catch (Exception $e) {
            return back()->with('failure', 'Something went wrong');
        }
    }
}
