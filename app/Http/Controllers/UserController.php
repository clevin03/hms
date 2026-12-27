<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    //
    public function index()
    {
        $users = User::with('role')->orderBy('name')->paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.form', ['user' => new User, 'roles' => Role::all()]);
    }

    public function store(Request $request)
    {
        User::create($this->check($request, new User));
        return redirect()->route('users.index')->with('status', 'User created');
    }

    public function check(Request $request, User $user):array
    {
        return $request->validate([
            'name' => 'required|max:100',
            'username' => ['required', 'max:50', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role_id' => 'required|exists:roles,id',
            'password' => [$user->exists ? 'nullable' : 'required', 'min:8', 'confirmed'],
        ]);
    }

    public function edit(User $user)
    {
        return view('users.form', ['user' =>$user, 'roles' =>Role::all()]);
    }

    public function update(Request $request, User $user)
    {
        $data = $this->check($request, $user);
        if (empty($data['password'])) unset($data['password']);
        if ($user->is($request->user())) unset($data['role_id']);

        $user->update($data);
        return redirect()->route('users.index')->with('status', 'User updated');
    }
}
