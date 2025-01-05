<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CellUser;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;
use App\Http\Classes\CircleClass;
use App\Models\ProjectUpdate;

class Staff_CircleProjectController extends Controller
{
    //
    public function index(CellUser $circle)
    {
       //----- Eligibility Check

        if ($circle == null)
        {
            return redirect()->route('staff.circles.index');
        }

        if ($circle->user_id != Auth::id())
        {
            return redirect()->back();
        }
        //------- End of Eligibility check 
        
        $projects =  Project::where('cell_id', $circle->cell_id)
                            ->orderBy('created_at', 'desc')
                            ->paginate(10);

        return view('staff.projects.index', compact('circle', 'projects'));
    }

    public function create(CellUser $circle)
    {
        //----- Eligibility Check
        if ($circle == null)
        {
            return redirect()->route('staff.circles.index');
        }

        if ($circle->user_id != Auth::id())
        {
            return redirect()->back();
        }
        //------- End of Eligibility check 

        return view('staff.projects.create', compact('circle'));
    }

    public function store(Request $request, CellUser $circle)
    {


        $formFields = $request->validate([
            'name' => 'required',
            'start_date' => ['required', 'date', 'before:end_date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'participation_type' => 'required'
        ]);

        if ($request->budget != '')
        {
            $request->validate([
                'budget' => 'numeric',
                'currency' => 'required'
            ]);
        }


        $formFields['cell_id'] = $circle->cell_id;
        $formFields['budget'] = $request->input('budget');
        $formFields['currency'] = $request->input('currency');
        $formFields['user_id'] = Auth::user()->id;


        try
        {
            $create = Project::create($formFields);

            if ($create) 
            {
                $data = [
                    'error' => true,
                    'status' => 'success',
                    'message' => 'The Project has been successfully created'
                ];
            }
            else
            {   
                $data = [
                    'error' => true,
                    'status' => 'fail',
                    'message' => 'An error occurred creating the Project'
                ];
            }

        }
        catch(\Exception $e)
        {
                $data = [
                    'error' => true,
                    'status' => 'fail',
                    'message' => $e->getMessage()
                ];
        }

        return redirect()->back()->with($data);

    }

    public function show(CellUser $circle, Project $project)
    {

        //----- Eligibility Check
        if ($circle == null)
        {
            return redirect()->route('staff.circles.index');
        }

        if ($circle->user_id != Auth::id())
        {
            return redirect()->back();
        }
        //------- End of Eligibility check 


        $updates = ProjectUpdate::where('cell_id', $circle->cell_id)
                                ->where('project_id', $project->id)
                                ->paginate(50);

        return view('staff.projects.show', compact('circle', 'project', 'updates'));
    }


    public function updates(CellUser $circle, Project $project)
    {

    }



}
