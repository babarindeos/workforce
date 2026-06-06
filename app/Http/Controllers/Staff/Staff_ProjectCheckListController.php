<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProjectChecklist;
use App\Models\CellUser;
use App\Models\Project;

class Staff_ProjectCheckListController extends Controller
{
    //
    public function index(CellUser $circle, Project $project)
    {
        $project_circle_checklists = ProjectChecklist::where('cell_id', $circle->cell_id)
                                ->where('project_id', $project->id)
                                ->get();

         return view('staff.projects.checklists', compact('circle', 
                                                           'project', 
                                                            'project_circle_checklists'));
    }


    public function store(Request $request, CellUser $circle, Project $project)
    {
        $request->validate([
            'item' => 'required|string|max:255',
        ]);

        ProjectChecklist::create([
            'cell_id' => $circle->cell_id,
            'project_id' => $project->id,
            'item' => $request->item,
            'user_id' => auth()->id(),
        ]);

        //route('staff.circles.projects.checklists.index', 
                                    //['circle'=>$circle->id, 'project'=>$project->id])
                        // ->with('success', 'Checklist item created successfully.')

        return redirect()->back()->with('success', 'Checklist item added successfully.');
    }

    
    public function edit(CellUser $circle, Project $project, ProjectChecklist $checklist)
    {
         return view('staff.projects.checklist_edit', compact('circle', 
                                                           'project', 
                                                           ))->with('project_circle_checklist', $checklist);
    }


    public function update(Request $request, CellUser $circle, Project $project, ProjectChecklist $checklist)
    {
        $request->validate([
            'item' => 'required|string|max:255'
        ]);

        //dd($request);

        $checklist->update([
            'item' => $request->item,
            'checked' => $request->status ? true : false
        ]);

        return redirect()->route('staff.circles.projects.checklists.index', ['circle'=>$circle->id, 'project'=>$project->id]);
    }


    public function destroy(Request $request, CellUser $circle, Project $project, ProjectChecklist $checklist)
    {
            $checklist->delete();

            return redirect()->back();
    }
}
