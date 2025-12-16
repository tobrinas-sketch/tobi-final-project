<?php

namespace App\Http\Controllers;

use App\Models\SystemParameter;
use App\Models\Administrator;
use Illuminate\Http\Request;

class SystemParameterController extends Controller
{
    /**
     * Display a listing of system parameters.
     */
    public function index()
    {
        $parameters = SystemParameter::all();
        return view('system_parameters.index', compact('parameters'));
    }

    /**
     * Show the form for creating a new system parameter.
     */
    public function create()
    {
        return view('system_parameters.create');
    }

    /**
     * Store a newly created system parameter in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:system_parameters,name',
            'value' => 'required|string|max:1000',
        ]);

        SystemParameter::create($validated);

        return redirect()->route('system-parameters.index')->with('success', 'System parameter created successfully.');
    }

    /**
     * Display the specified system parameter.
     */
    public function show(SystemParameter $parameter)
    {
        return view('system_parameters.show', compact('parameter'));
    }

    /**
     * Show the form for editing the specified system parameter.
     */
    public function edit(SystemParameter $parameter)
    {
        return view('system_parameters.edit', compact('parameter'));
    }

    /**
     * Update the specified system parameter in storage.
     */
    public function update(Request $request, SystemParameter $parameter)
    {
        $validated = $request->validate([
            'value' => 'required|string|max:1000',
        ]);

        $parameter->update($validated);

        return redirect()->route('system-parameters.index')->with('success', 'System parameter updated successfully.');
    }

    /**
     * Remove the specified system parameter from storage.
     */
    public function destroy(SystemParameter $parameter)
    {
        $parameter->delete();

        return redirect()->route('system_parameters.index')->with('success', 'System parameter deleted successfully.');
    }
}
