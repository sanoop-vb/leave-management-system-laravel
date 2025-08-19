<?php

namespace App\Http\Controllers;

use App\DataTables\UsersDataTable;
use App\Http\Requests\UserCreationRequest;
use App\Jobs\SendSetPasswordEmailJob;
use App\Models\Role;
use App\Models\User;
use Exception;
use Illuminate\Support\Str;

class UserController extends Controller
{
    //
    public function index(UsersDataTable $dataTable)
    {
        authorizeAction('user_list');

        // $users = User::with('role')->get();
        return $dataTable->render('dashboard.users.list');
        // return view('dashboard.users.list', compact('users'));
    }

    public function create()
    {
        authorizeAction('user_create');

        $roles = Role::where('name', '!=', 'superAdmin')->get();

        return view('dashboard.users.create', compact('roles'));
    }

    public function edit($id)
    {
        authorizeAction('edit_user');

        $user = User::findOrFail($id);
        $roles = Role::where('name', '!=', 'superAdmin')->get();

        return view('dashboard.users.edit', compact('user', 'roles'));
    }

    public function update(UserCreationRequest $request)
    {

        try {
            $user = User::findOrFail($request->user);
            $update = $user->update([
                'name' => $request->userName,
                'email' => $request->email,
                'role_id' => $request->role,
            ]);

            if ($update) {
                return redirect(route('users.index'))->with('message', 'User updated successfully');
            }
        } catch (Exception $e) {
            return back()->with('message', 'Something went wrong');
        }
    }

    public function store(UserCreationRequest $request)
    {

        try {
            $user = new User();
            $user->name = $request->userName;
            $user->email = $request->email;
            $user->password = null;
            $user->role_id = $request->role;
            $user->set_password_token = Str::random(40);
            if ($user->save()) {
                SendSetPasswordEmailJob::dispatch($user);

                return back()->with('message', 'User created successfully');
            }

            return back()->with('message', 'Unable to create the user');
        } catch (Exception $e) {
            return back()->with('message', 'Something went wrong');
        }
    }

    public function destroy($id)
    {
        authorizeAction('delete_user');

        try {
            $user = User::findOrFail($id);
            $user->delete();

            return back()->with('message', 'User deleted successfully');
        } catch (Exception $e) {
            return back()->with('message', 'Something went wrong');
        }
    }
}
