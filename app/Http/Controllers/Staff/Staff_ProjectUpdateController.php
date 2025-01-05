<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CellUser;
use App\Models\ProjectUpdate;
use App\Models\Project;
use Illuminate\Support\Str;
use App\Http\Classes\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class Staff_ProjectUpdateController extends Controller
{
    //
    public function store(Request $request, CellUser $circle, Project $project)
    {
        $request->validate([
            'message' => 'required|max:140'
        ]);

        $new_filename = '';

        $uuid = Str::uuid();

        if ($request->hasFile('file'))
        {
            $uploaded_file = $request->file('file');
            $new_filename = $uuid."-".time()."-".$circle->user_id.".".$uploaded_file->getClientOriginalExtension();

            $document_size = Document::getDocumentSize($uploaded_file);
            $document_type = Document::getDocumentType($uploaded_file);

            $uploaded_file->storeAs('project_updates', $new_filename);


            $formFields['file'] = 'project_updates/'.$new_filename;
            $formFields['filesize'] = $document_size;
            $formFields['filetype'] = $document_type;
        }
        


        $formFields['cell_id'] = $circle->cell_id;
        $formFields['project_id'] = $project->id;
        $formFields['user_id'] = Auth::user()->id;
        $formFields['message'] = $request->message;
       

        
        try
        {
            $create = ProjectUpdate::create($formFields);
            
        }
        catch(\Exception $e)
        {
            $data = [
                'error' => true,
                'status' => 'success',
                'message' => $e->getMessage()
            ];

            return redirect()->back()->with($data);
        }

        return redirect()->back();

    }

    public function delete(Request $request, ProjectUpdate $project_update)
    {
        if ($project_update->file != null)
        {
            if (Storage::exists($project_update->file))
            {
                Storage::delete($project_update->file);
            }
        }

        $project_update->delete();

        return redirect()->back();

    }
}
