<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CellUser;
use App\Models\Project;
use App\Models\ProjectIndividualParticipant;
use App\Models\ProjectCircleParticipant;

class Staff_ProjectParticipantController extends Controller
{
    //
    public function index(CellUser $circle, Project $project)
    {
        
         $candidates = CellUser::where('cell_id', $circle->cell_id)
                                   ->get();

         $my_circles = CellUser::where('user_id', $circle->user_id)
                            ->get();

        $project_individual_participants = '';
        $project_circle_participants = '';

        if ($project->participation_type == 1)
        {
            $project_individual_participants = ProjectIndividualParticipant::where('project_id', $project->id)
                                                                ->get();
        }
        else
        {
            $project_circle_participants = ProjectCircleParticipant::where('project_id', $project->id)
                                                        ->get();
        }  

        foreach($project_circle_participants as $pp)
        {
            //dd($pp->cell);

        }
           

    
       

        return view('staff.projects.participants', compact('circle', 
                                                           'project', 
                                                           'candidates', 
                                                           'my_circles',
                                                           'project_individual_participants',
                                                           'project_circle_participants'));
    }

    public function store_individual_participant(Request $request, CellUser $circle, Project $project)
    {
            $request->validate([
                'candidate' => 'required'
            ]);

            $formFields = [
                'cell_id' => $circle->cell_id,
                'project_id' => $project->id,
                'user_id' => $request->candidate
            ];

            try
            {
                $create = ProjectIndividualParticipant::create($formFields);
            }
            catch(\Exception $e)
            {
                $data = [
                    'error' => true,
                    'status' => 'fail',
                    'message' => $e->getMessage()
                ];

                return redirect()->back()->with($data);
            }

            return redirect()->back();

    }


    public function store_circle_participant(Request $request, CellUser $circle, Project $project)
    {
        
            $request->validate([
                'circle' => 'required'
            ]);

            $formFields = [
                'cell_id' => $circle->cell_id,
                'project_id' => $project->id,
                'circle' => $request->circle
            ];

            dd($formFields);
            try
            {
                $create = ProjectCircleParticipant::create($formFields);
            }
            catch(\Exception $e)
            {
                $data = [
                    'error' => true,
                    'status' => 'fail',
                    'message' => $e->getMessage()
                ];

                return redirect()->back()->with($data);
            }

            return redirect()->back();


    }

    public function delete_individual_participant(Request $request, ProjectIndividualParticipant $participant)
    {
        $participant->delete();

        return redirect()->back();
    }


    public function delete_circle_participant(Request $request, ProjectCircleParticipant $circle)
    {
        $circle->delete();

        return redirect()->back();
    }
}
