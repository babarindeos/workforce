<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use App\Models\Document;

class Staff_CategoryController extends Controller
{
    //
    public function index()
    {
        $my_categories = Category::where('owner', Auth::id())->orderBy('name', 'asc')->paginate(20);
        return view('staff.categories.index', compact('my_categories'));
    }

    public function create()
    {
        $my_categories = Category::where('owner', Auth::id())->get();       
        return view('staff.categories.create')->with('categories', $my_categories);
    }

    public function store(Request $request)
    {
        $formFields = $request->validate([
            'name' => 'required | string'
        ]);

        $categoryExist = Category::where('name', $request->name)
                                  ->where('owner', Auth::id())
                                  ->exists();
        if ($categoryExist)
        {
            $data = [
                'error' => true,
                'status' => 'fail',
                'message' => 'A Category with that name already exist'
            ];

            return redirect()->back()->with($data);
        }


        $formFields['owner'] = Auth::id();

        try
        {
            $create = Category::create($formFields);

            if ($create)
            {
                $data = [
                    'error' => true,
                    'status' => 'success',
                    'message' => 'The Category has been successfully created'
                ];
            }
            else
            {
                $data = [
                    'error' => true,
                    'status' => 'fail',
                    'message' => 'An error occurred creating the Category'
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


    public function show(Category $category)
    {
        $my_user_id = auth()->user()->id;
        $my_documents = Document::where('uploader', $my_user_id)
                                ->where('category_id', $category->id)
                                ->orderBy('id', 'desc')
                                ->paginate(2);

        return view('staff.categories.show', compact('category'))->with('my_documents', $my_documents);
    }
}
