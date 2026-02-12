<?php

namespace App\Http\Controllers;

use App\Models\UserModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function index()
    {
        $users = UserModel::all();
        return view('user.index', compact('users'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'username' => 'required|max:255|unique:users',
            'password' => 'required|min:5',
            'role' => 'required|in:administrator,petugas'
        ]);

        $validate['password'] = Hash::make($validate['password']);

        UserModel::create($validate);

        return redirect()->route('user.index')->with('success', 'User Successfuly Created');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = UserModel::findOrFail($id);

        $validate = $request->validate([
            'username' => 'required|max:255|unique:users,username,' . $id,
            'role' => 'required|in:administrator,petugas'
        ]);

        if ($request->filled('password')) {
            $validate['password'] = Hash::make($request->password);
        }

        $user->update($validate);

        return redirect()->route('user.index')->with('success', 'User Successfully Updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = UserModel::findOrFail($id);
        $user->delete();

        return redirect()->route('user.index')->with('success', 'User Successfully Deleted');
    }
}
