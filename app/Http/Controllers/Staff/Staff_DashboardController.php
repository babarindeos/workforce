<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Workflow;
use App\Models\PrivateMessage;
use Illuminate\Support\Facades\Auth;
use App\Models\Profile;
use App\Models\Document;
use App\Models\FlowContributor;

class Staff_DashboardController extends Controller
{

    public function __construct()
    {
        // check if the user profile has been filled
       
    }

    //
    public function index()
    {
        
        $profileExists = Profile::where('user_id', Auth::user()->id)->exists();

        // if user profile does not exist, create it
        if (!$profileExists)
        {
            return redirect()->route('staff.profile.create');
        }

        // get notification
        $workflow_notifications = Workflow::where('recipient_id', Auth::user()->id)
                                            ->where('read', false)
                                            ->orderBy('id', 'desc')->paginate(5);

        $private_message_notifications = PrivateMessage::where('recipient_id', Auth::user()->id)
                                                       ->where('read', false)
                                                       ->orderBy('id', 'desc')->paginate(5);

        $recent_workflows = Workflow::latest()->take(5)->get();      
        
        $current_user =  Auth::user()->id;
        //dd($current_user);

        $recent_workflows = Workflow::where('recipient_id','=', $current_user)->latest()->take(5)->get();

        $recent_documents = FlowContributor::where('user_id', auth()->user()->id)->latest()->take(3)->get();

        $my_documents = Document::where('uploader', Auth::user()->id)->orderBy('created_at', 'desc')->get();
        
        $my_documents_count = $my_documents->count();
        
        return view('staff.dashboard', compact('workflow_notifications', 'recent_workflows', 'recent_documents', 'private_message_notifications', 'my_documents', 'my_documents_count'  ));

    }
}
