<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::all(); 
        return view('Projects.project', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_code' => 'required|unique:projects,project_code|max:255',
            'name'         => 'required|max:255',
            'status'       => 'required|in:planned,active,on_hold,completed,cancelled',
            'start_date'   => 'required|date',
        ]);

        Project::create($validated);

        return redirect()->route('projects.index')->with('success', 'Project succesvol toegevoegd!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $project = Project::findOrFail($id);
        return view('Projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'project_code' => 'required|max:255|unique:projects,project_code,' . $id,
            'name'         => 'required|max:255',
            'status'       => 'required|in:planned,active,on_hold,completed,cancelled',
            'start_date'   => 'required|date',
        ]);

        $project = Project::findOrFail($id);
        $project->update($validated);

        return redirect()->route('projects.index')->with('success', 'Project succesvol aangepast!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project succesvol verwijderd!');
    }
}
