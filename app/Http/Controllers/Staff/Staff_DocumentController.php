<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Http\Classes\Document;
use Illuminate\Support\Str;
use App\Models\Document as DocumentModel;
use App\Models\Workflow;
use App\Models\FlowContributor;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;


class Staff_DocumentController extends Controller
{
    //

    public function index(Request $request)
    {
        //$documents = DB::table('workflows')->groupBy('doc_id')->get();
        //$documents = DB::table('flow_contributors')
                     //->join('workflows', 'flow_contributors.doc_id','=','workflows.doc_id')
                     //->select('flow_contributors.user_id', 'workflows.*')
                     //->where('flow_contributors.user_id', auth()->user()->id)
                    // ->get();
        //$documents = FlowContributor::where('user_id', auth()->user()->id)->orderBy('id','desc')->paginate(10);
        //dd($documents->document->private_messages);


        $query = $request->query('search');

        if ($query == null)
        {
            //dd(auth()->id());
            $documents = FlowContributor::where('user_id', auth()->user()->id)->orderBy('id','desc')->paginate(10);
            
        }
        else
        {
                       /*  $documents = FlowContributor::with(['document', 'document.owner', 'document.category'])
                                        ->whereHas('document', function($q) use ($query){
                                            $q->where('title', 'like', "%{$query}%")
                                              ->where('user_id', auth()->user()->id)
                                              ->orWhere('filetype','like',"%{$query}%");
                                        })
                                        ->orWhereHas('document.owner', function($q2) use ($query){
                                            $q2->where('title', 'like', "%{$query}%")
                                               ->orWhere('surname', 'like', "%{$query}%")
                                               ->orWhere('firstname', 'like', "%{$query}%")
                                               ->orWhere('middlename', 'like', "%{$query}%");
                                        })
                                        ->orWhereHas('document.category', function($q3) use ($query){
                                            $q3->where('name', 'like', "%{$query}%");
                                        })
                                        ->where('user_id', auth()->user()->id)
                                        ->distinct('doc_id') 
                                        ->orderBy('created_at', 'desc')
                                        ->paginate(20);  */


                        $documents = FlowContributor::with(['document', 'document.owner', 'document.category'])
                                    ->whereHas('document', function($q) use ($query){
                                        $q->where(function($q2) use ($query) {
                                            $q2->where('title', 'like', "%{$query}%")
                                            ->where('user_id', auth()->user()->id)
                                            ->orWhere('filetype','like',"%{$query}%");
                                        });
                                    })
                                    ->orWhereHas('document.owner', function($q2) use ($query){
                                        $q2->where('title', 'like', "%{$query}%")
                                        ->orWhere('surname', 'like', "%{$query}%")
                                        ->orWhere('firstname', 'like', "%{$query}%")
                                        ->orWhere('middlename', 'like', "%{$query}%");
                                    })
                                    ->orWhereHas('document.category', function($q3) use ($query){
                                        $q3->where('name', 'like', "%{$query}%");
                                    })
                                    ->where('user_id', auth()->user()->id)
                                    ->groupBy('doc_id') //
                                    ->orderBy('created_at', 'desc')
                                    ->paginate(20);

                        
                                    //$documents = FlowContributor::where('user_id', auth()->user()->id)->orderBy('id','desc')->paginate(10);
            
        }


        

        return view('staff.documents.index', compact('documents'));
    }

    public function create()
    {
        // check if the current user has categories if not
        // create a general category and return it
        $userHasCategories = Category::where('owner', Auth::id())->exists();

        if (!$userHasCategories)
        {
            $category = new Category();
            $category->name = "General";
            $category->owner = Auth::id();
            $category->save();
        }

        $userCategories = Category::where('owner', Auth::id())->get();

        

        return view('staff.documents.create')->with('categories', $userCategories);
    }

    
    public function store(Request $request)
    {
        $formFields = $request->validate([
            'document_title' => 'required|string',
            'category' => 'required',
            'document' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png',
            'comment' => 'string|max:140'
        ]);


        $document = '';
        $new_filename = '';
        $document_size = '';
        $document_type = '';

        if ($request->hasFile('document'))
        {
            $currentDateTime = Carbon::now()->format('Ymd_His');
            //$user_fileno = auth()->user()->fileno;   //alternate
            $user_fileno = Auth::user()->fileno;
            $user_fileno = strtolower($user_fileno);

            $user_id = auth()->user()->id;
            $user_id = "user".$user_id;

            $filename = $user_id.'_'.$user_fileno.'_'.$currentDateTime.'.';
            
            $document_file = $request->file('document');

            $document_size = Document::getDocumentSize($document_file);
            $document_type = Document::getDocumentType($document_file);

            $new_filename = $filename.$document_file->getClientOriginalExtension();

            $document_file->storeAs('documents', $new_filename);
            
        }


        $uuid = Str::uuid();

            $store_data = [
                'uuid' => $uuid,
                'title' => $formFields['document_title'],
                'category_id' =>$formFields['category'],
                'document' => 'documents/'.$new_filename,
                'comment' => $formFields['comment'],
                'uploader' => auth()->user()->id,
                'filesize' => $document_size,
                'filetype' => $document_type
            ];

            


            try
            {
                $create = DocumentModel::create($store_data);

                if ($create)
                {
                    $data = [
                        'error' => true,
                        'status' => 'success',
                        'message' => 'Document has been successfully submitted'
                    ];


                    // add document owner and creator into workflow contributor automatically
                    FlowContributor::create([
                        'doc_id' => $create->id,
                        'user_id' => Auth::user()->id,
                        'added_by' => Auth::id()
                    ]);
                }
                else
                {
                    $data = [
                        'error' => true,
                        'status' => 'fail',
                        'message' => 'An error occurred submitting the document'
                    ];
                }
            }
            catch(\Exception $e)
            {
                $data = [
                    'error' => true,
                    'status' => 'fail',
                    'message' => 'An error occurred submitting the document: '.$e->getMessage()
                ];
            }



            return redirect()->back()->with($data);




    }

    public function show($document)
    {
        $document = DocumentModel::where('uploader', auth()->user()->id)
                                    ->where('id', $document)->first();
        

        if ($document == null)
        {
            return redirect()->back();
        }
        
        $workflowCount = Workflow::where('doc_id', $document->id)->count();  
        
        $workflow_contributors = FlowContributor::where('doc_id', $document->id)->get();
        
        if ($document == null)
        {
            return redirect()->route('staff.documents.mydocuments');
        }
        
        return view('staff.documents.show', compact('document', 'workflowCount', 'workflow_contributors'));
    }

    public function mydocuments(Request $request)
    {

        $query = $request->query('search');

        $my_user_id = auth()->user()->id;
        

        if ($query == null)
        {
            $mydocuments = DocumentModel::where('uploader', $my_user_id)->orderBy('id', 'desc')->paginate(2);
        }
        else
        {
            $mydocuments = DocumentModel::with('category')
                                         ->where('uploader', $my_user_id)
                                         ->where('title', 'like', "%{$query}%")
                                         ->orWhereHas('category', function($q) use ($query){
                                            $q->where('name', 'like', "%{$query}%");
                                         })
                                         ->orderBy('id', 'desc')
                                         ->paginate(2);
        }

        
        return view('staff.documents.my_documents')->with('documents', $mydocuments);
    }


     public function edit(DocumentModel $document)
    {
        

        $categories =  Category::where('owner', Auth::id())->get();
        return view('staff.documents.edit', compact('document', 'categories'));
    }


    public function update(Request $request, DocumentModel $document)
    {
         $formFields = $request->validate([
            'document_title' => 'required|string',
            'category' => 'required',
            'comment' => 'string|max:140'
        ]);


        //$document = '';
        $new_filename = $document->document;
        $document_size = $document->filesize;
        $document_type = $document->filetype;

        if ($request->hasFile('document'))
        {
            $currentDateTime = Carbon::now()->format('Ymd_His');
            //$user_fileno = auth()->user()->fileno;   //alternate
            $user_fileno = Auth::user()->fileno;
            $user_fileno = strtolower($user_fileno);

            $user_id = auth()->user()->id;
            $user_id = "user".$user_id;

            $filename = $user_id.'_'.$user_fileno.'_'.$currentDateTime.'.';
            
            $document_file = $request->file('document');

            $document_size = Document::getDocumentSize($document_file);
            $document_type = Document::getDocumentType($document_file);

            $new_filename = $filename.$document_file->getClientOriginalExtension();

            $document_file->storeAs('documents', $new_filename);
            
        }


        $uuid = Str::uuid();

            $update_data = [
                'title' => $formFields['document_title'],
                'category_id' =>$formFields['category'],
                'document' => $request->hasFile('document') ? 'documents/'.$new_filename : $new_filename,
                'comment' => $formFields['comment'],
                'filesize' => $document_size,
                'filetype' => $document_type
            ];

            


            try
            {
                $update = $document->update($update_data);

                if ($update)
                {
                    $data = [
                        'error' => true,
                        'status' => 'success',
                        'message' => 'Document has been successfully updated'
                    ];                    
                }
                else
                {
                    $data = [
                        'error' => true,
                        'status' => 'fail',
                        'message' => 'An error occurred updating the document'
                    ];
                }
            }
            catch(\Exception $e)
            {
                $data = [
                    'error' => true,
                    'status' => 'fail',
                    'message' => 'An error occurred updating the document: '.$e->getMessage()
                ];
            }



            return redirect()->back()->with($data);

    }

    







}
