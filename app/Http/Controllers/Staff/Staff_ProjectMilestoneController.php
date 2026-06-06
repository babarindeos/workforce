<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CellUser;
use App\Models\Project;
use App\Models\ProjectMilestone;

class Staff_ProjectMilestoneController extends Controller
{
    //
    public function index(CellUser $circle, Project $project)
    {
        
        $project_circle_milestones = ProjectMilestone::where('cell_id', $circle->cell->id)
                                                      ->where('project_id', $project->id)
                                                      ->get();
        
        return view('staff.projects.milestones', compact('circle', 'project', 'project_circle_milestones'));
    }

    public function store(Request $request, CellUser $circle, Project $project)
    {
        $formFields = $request->validate([
            'milestone_date' => 'required|date',
            'milestone' => 'required|string',
            'description' => 'nullable'
        ]);

        $formFields['cell_id'] = $circle->cell->id;
        $formFields['project_id'] = $project->id;
        $formFields['date'] = $formFields['milestone_date'];
        $formFields['user_id'] = auth()->id();

        ProjectMilestone::create($formFields);

        
        return redirect()->back()->with('success', 'Milestone has been added successfully.');
    }
}
