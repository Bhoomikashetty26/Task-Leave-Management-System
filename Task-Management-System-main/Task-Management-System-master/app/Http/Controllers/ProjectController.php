<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    // Get all projects (used for populating the table)
    public function getProjects()
    {
        $projects = Project::all();
        return response()->json($projects);
    }

    // Get a single project by ID (used for editing)
    public function show($id)
    {
        $project = Project::findOrFail($id);
        return response()->json($project);
    }

    // Store a new project
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'status' => 'required|string|max:50',
        ]);

        $project = Project::create($validated);

        return response()->json([
            'message' => 'Project created successfully',
            'project' => $project,
        ]);
    }

    // Update an existing project
    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'status' => 'required|string|max:50',
        ]);

        $project->update($validated);

        return response()->json([
            'message' => 'Project updated successfully',
            'project' => $project,
        ]);
    }

    // Delete a project
    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return response()->json(['message' => 'Project deleted']);
    }
}
