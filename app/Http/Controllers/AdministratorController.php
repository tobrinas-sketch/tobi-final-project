<?php

namespace App\Http\Controllers;

use App\Models\Administrator;
use App\Models\User;
use App\Models\SystemParameter;
use Illuminate\Http\Request;

class AdministratorController extends Controller
{
    /**
     * Display a listing of administrators.
     */
    public function index()
    {
        $administrators = Administrator::with('user')->get();
        return view('administrators.index', compact('administrators'));
    }

    /**
     * Show the form for creating a new administrator.
     */
    public function create()
    {
        $users = User::all();
        return view('administrators.create', compact('users'));
    }

    /**
     * Store a newly created administrator in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:administrators,user_id',
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:100',
            'contact_info' => 'required|string|max:255',
        ]);

        Administrator::create($validated);

        return redirect()->route('administrators.index')->with('success', 'Administrator created successfully.');
    }

    /**
     * Display the specified administrator.
     */
    public function show(Administrator $administrator)
    {
        return view('administrators.show', compact('administrator'));
    }

    /**
     * Show the form for editing the specified administrator.
     */
    public function edit(Administrator $administrator)
    {
        $users = User::all();
        return view('administrators.edit', compact('administrator', 'users'));
    }

    /**
     * Update the specified administrator in storage.
     */
    public function update(Request $request, Administrator $administrator)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:100',
            'contact_info' => 'required|string|max:255',
        ]);

        $administrator->update($validated);

        return redirect()->route('administrators.show', $administrator)->with('success', 'Administrator updated successfully.');
    }

    /**
     * Remove the specified administrator from storage.
     */
    public function destroy(Administrator $administrator)
    {
        $administrator->delete();

        return redirect()->route('administrators.index')->with('success', 'Administrator deleted successfully.');
    }
}
