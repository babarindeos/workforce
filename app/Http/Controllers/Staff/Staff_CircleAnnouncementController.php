<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CellUser;
use App\Models\Announcement;
use Carbon\Carbon;
use App\Http\Classes\Document;
use Illuminate\Support\Facades\Auth;
use App\Models\AnnouncementComment;
use App\Http\Classes\CircleClass;
use App\Http\Classes\AnnouncementClass;

class Staff_CircleAnnouncementController extends Controller
{
    //
    public function announcements(CellUser $circle)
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

        $announcements = Announcement::where('cell_id', $circle->cell_id)
                                      ->orderBy('id', 'desc')
                                      ->paginate();
       


        return view('staff.circles.announcements')->with(['circle' => $circle, 'announcements' => $announcements]);
    }

    public function create_announcement(CellUser $circle)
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

        return view('staff.circles.create_announcement', compact('circle'));
    }

    public function store_announcement(Request $request, CellUser $circle)
    {
        $formfields = $request->validate([
            'subject' => 'required',
            'message' => 'required|max:1000'
        ]);

        $formfields['cell_id'] = $circle->cell_id;
        $formfields['link'] = $request->input('link');

        $file = '';
        $fileSize = '';
        $fileType = '';
        try
        {
            if ($request->hasFile('file'))
            {
                $currentDateTime = Carbon::now()->format('Ymd_His');
                $filename = $currentDateTime.'_'.$circle->cell_id.'_'.auth()->user()->id;
                $filename = $filename.".";
    
                $file = $request->file('file');
                $fileSize = Document::getDocumentSize($file);
                $fileType = Document::getDocumentType($file);
    
                $new_filename = $filename.$file->getClientOriginalExtension();
    
                $file->storeAs('announcements', $new_filename);    
            }

            $formfields['file'] = 'announcements/'.$new_filename;
            $formfields['filesize'] = $fileSize;
            $formfields['filetype'] = $fileType;
            $formfields['user_id'] = Auth::user()->id;


            $created = Announcement::create($formfields);

            if ($created)
            {
                $data = [
                    'error' => true,
                    'status' => 'success',
                    'message' => 'The Announcement has been successfully published'
                ];
            }
            else
            {
                $data = [
                    'error' => true,
                    'status' => 'fail',
                    'message' => 'An error occurred creating the Announcement'
                ];

            }

    
        }
        catch(\Exception $e)
        {

                $data = [
                    'error' => true,
                    'status' => 'fail',
                    'message' => 'An error occurred -'.$e->getMessage()
                ];

        }

        return redirect()->back()->with($data);

    }


    public function show_announcement(CellUser $circle, Announcement $announcement)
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

        $comments = AnnouncementComment::where('cell_id', $circle->cell_id)->orderBy('id', 'desc')->get();

        $msg_body = $announcement->message;

        return view('staff.circles.show_announcement', compact('circle', 'announcement', 'comments', 'msg_body'));
    }


    public function store_announcement_comment(Request $request, CellUser $circle, Announcement $announcement)
    {
        $formfields = $request->validate([
            'message' => 'required'
        ]);

        try
        {
            $formfields['cell_id'] = $circle->cell_id;
            $formfields['user_id'] = Auth::user()->id;

            AnnouncementComment::create($formfields);
        }
        catch(\Exception $e)
        {

        }

        return redirect()->back();
    }


    public function delete_announcement_comment(CellUser $circle, AnnouncementComment $comment)
    {
        
        if ($comment->user_id != Auth::id())
        {
            return redirect()->back();
        }

        try
        {
            $comment->delete();
        }
        catch(\Exception $e)
        {

        }

        return redirect()->back();
    }

    public function edit_announcement(CellUser $circle, Announcement $announcement)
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

        return view('staff.circles.edit_announcement', compact('circle', 'announcement'));
    }   

    public function update_announcement(Request $request, CellUser $circle, Announcement $announcement)
    {
        $formfields = $request->validate([
            'subject' => 'required',
            'message' => 'required|max:1000'
        ]);


        $file = '';
        $fileSize = '';
        $fileType = '';

        //dd($request->hasFile('file'));

        try
        {
            if ($request->hasFile('file'))
            {
                $currentDateTime = Carbon::now()->format('Ymd_His');
                $filename = $currentDateTime.'_'.$circle->cell_id.'_'.auth()->user()->id;
                $filename = $filename.".";
    
                $file = $request->file('file');
                $fileSize = Document::getDocumentSize($file);
                $fileType = Document::getDocumentType($file);
    
                $new_filename = $filename.$file->getClientOriginalExtension();    
                $file->storeAs('announcements', $new_filename);    


                $formfields['file'] = 'announcements/'.$new_filename;
                $formfields['filesize'] = $fileSize;
                $formfields['filetype'] = $fileType;
                $formfields['user_id'] = Auth::user()->id;

            }

            $updated = $announcement->update($formfields);

            if ($updated)
            {
                $data = [
                    'error' => true,
                    'status' => 'success',
                    'message' => 'The Announcement has been successfully updated'
                ];
            }
            else
            {
                $data = [
                    'error' => true,
                    'status' => 'fail',
                    'message' => 'An error occurred updating the Announcement'
                ];

            }

        }
        catch(\Exception $e)
        {
            $data = [
                        'error' => true,
                        'status' => 'fail',
                        'message' => 'An error occurred -'.$e->getMessage()
                    ];

        }

        return redirect()->back()->with($data);
    }


    public function delete_uploaded_file(CellUser $circle, Announcement $announcement)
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

        try
        {
            AnnouncementClass::delete_uploaded_file($announcement);
        }
        catch(\Exception $e)
        {

        }

        return redirect()->back();
    }   

    public function delete_announcement(CellUser $circle, Announcement $announcement)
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

        try
        {
            AnnouncementClass::delete_announcement($announcement);
        }
        catch(\Exception $e)
        {

        }

        return redirect()->back();
    }

}
