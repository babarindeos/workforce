<x-staff-layout>

    <div class="flex flex-col border-0 w-[95%] mx-auto">
        <section class="border-b border-gray-200 py-2 mt-2">
                <div class="text-2xl font-semibold ">
                    Circles               
                </div>
                
        </section>

        <!-- section //-->
        <section class="py-2 border-0">

            <!-- navigation //-->
            <div class="flex flex-col md:flex-row space-y-4 md:space-y-0 md:justify-between md:items-center border-0 ">
                    <div>
                        <div class="text-xl text-gray-800 font-semibold">
                            {{ $circle->cell->name }} ({{ $circle->cell->code }})
                        </div>
                        <div class="text-gray-600 font-medium text-lg">
                            {{ $project->name }}

                        </div>

                        

                    </div>
                    <div class="flex flex-row space-x-4">
                            @include('partials._circle_submenu')
                    </div>
            </div>
            <!-- end of navigation //-->
            
        </section>
        <!-- section //-->


        <!-- Project Section  //-->
         

        <section class="py-2 mt-2">
            <div class="flex flex-col md:flex-row border-0">
                <div class="flex md:w-[30%] border-0 px-2 py-2 overflow-y-auto h-100 mr-2"><!-- left panel //-->
                        
                    
                        <!-- Project Side Menu //-->
                        <div class="flex flex-col w-full mt-2">
                                <a href="{{ route('staff.circles.projects.show',['circle'=>$circle->id, 'project'=>$project->id]) }}"  
                                    class='p-4 border-b font-medium hover:bg-green-100 hover:border-green-100'>
                                    Project Updates
                                </a>

                                <a class='p-4 border-b font-medium'>
                                    Participants
                                </a>

                                <a class='p-4 border-b font-medium'>
                                    Tasks
                                </a>

                                <a class='p-4 border-b font-medium'>
                                    Check Lists
                                </a>

                                <a class='p-4 border-b font-medium'>
                                    Milestones
                                </a>

                                <a class='p-4 border-b font-medium'>
                                    Financials
                                </a>

                                <a class='p-4 border-b font-medium'>
                                    Status
                                </a>
                           
                                <a class='p-4 border-b font-medium'>
                                    Progress
                                </a>

                                <a class='p-4 border-b font-medium'>
                                    Project Setup
                                </a>
                        </div>
                        <!-- end of project side menu  //-->


                </div><!-- end of left pane //-->


                <div class="flex flex-col md:border-l  md:w-[60%] px-3 py-2"><!-- Right pane //-->
                    <form action="{{ route('staff.circles.projects.project_updates.store', ['circle'=>$circle->id, 'project'=>$project->id]) }}" 
                          method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class='py-2 text-lg'>
                                Project Updates
                            </div>


                            <!-- textarea //-->
                            <div class="flex flex-col items-start py-1">
                                    <textarea name="message" rows="3" class="overflow-hidden border border-1 border-gray-400 bg-gray-50
                                            w-full p-2 rounded-md 
                                            focus:outline-none
                                            focus:border-blue-500 
                                            focus:ring
                                            focus:ring-blue-100" 
                                            
                                            value="{{ old('message') }}"
                                            required
                                            style="font-family:'Lato';font-size:16px;font-weight:500;"                                                                     
                                            maxlength="140">  </textarea>
                                            @error('message')
                                                <span class="text-red-700 text-sm">
                                                    {{$message}}
                                                </span>
                                            @enderror
                                            
                            </div>
                            <!-- end of textarea //-->
                            <div class='text-xs'>Max: 140 Characters</div>

                            <!-- button //-->
                            <div class="flex justify-between w-full border-0">

                                        <div class="flex border-0 text-xs text-gray-500">
                                                    <!-- document file //-->
                                                    <div class="flex flex-col border-red-900 w-[80%] md:w-[80%] py-2">
                                                                
                                                                
                                                                <input type="file" name="file" class="border border-1 border-gray-400 bg-gray-50
                                                                                                        w-full p-1 rounded-md 
                                                                                                        focus:outline-none
                                                                                                        focus:border-blue-500 
                                                                                                        focus:ring
                                                                                                        focus:ring-blue-100" 
                                                                
                                                                style="font-family:'Lato';font-size:16px;font-weight:500;"
                                                                accept=".jpg, .jpeg, .png, .pdf, .doc, .docx, .xls, .xlsx"
                                                                />
                                                                    
                                        
                                                                @error('file')
                                                                    <span class="text-red-700 text-sm">
                                                                        {{$message}}
                                                                    </span>
                                                                @enderror
                                                                
                                                            </div>
                                                            <!-- end of document file //-->
                                        </div>
                                        
                                        <div class="flex border-0 flex-col justify-center items-center">    
                                            <button type="submit" class="border border-1 border-green-500
                                                                         bg-green-500 text-white rounded-md py-2 px-4 text-xs font-semibold">
                                                    Submit
                                            </button>
                                        </div>
                            </div>
                            <!-- end of button //-->
                    </form>



                    <!-- list of updates //-->
                    <div class="flex flex-col border-0 border-blue-900 h-50 overflow-y-auto py-2 mt-2">
                            
                        @foreach ($updates as $update)
                            <div class="flex flex-row my-2">
                                    <div class="px-3 border-0">
                                            @if ($update->sender->profile!=null && $update->sender->profile->avatar!="" )
                                            
                                                <img src="{{ asset('storage/'.$update->sender->profile->avatar)}}" class='w-12 h-11 rounded-full' />
                                                
                                            @else
                                                <img class="w-12" src="{{ asset('images/avatar_64.jpg')}}" />  
                                            @endif
                                            
                                    </div>
                                    <div class='flex flex-row w-full'>
                                                <div class="px-3 py-1 rounded-md bg-gray-100 w-full">
                                                            <a href="{{ route('staff.profile.email_user_profile', ['email'=>$update->sender->email]) }}" class="font-semibold text-sm hover:underline">
                                                                    @php
                                                                        $surname = ucfirst(strtolower($update->sender->surname));
                                                                    @endphp 

                                                                    {{  $surname }} {{ $update->sender->firstname }}
                                                            </a>
                                                            <div class="text-xs">
                                                                    {{ $update->created_at->format('l jS F, Y @ g:i a') }}
                                                            </div>
                                                            <div class="text-sm py-2">
                                                                    {{ $update->message}}
                                                            </div>
                                                            @if ($update->file != null)
                                                                <div class='text-xs mb-2'>
                                                                    <a href="{{ asset('storage/'.$update->file) }}" class='hover:underline' target='_blank'>
                                                                            {{ $update->filetype }} ({{ $update->filesize }})
                                                                    </a>
                                                                </div>
                                                            @endif
                                                </div>
                                                @if (Auth::user()->id == $update->user_id)
                                                        <div>
                                                                    
                                                                        <div class="text-xs text-end px-2 py-1">
                                                                            <form action="{{ route('staff.circles.projects.project_updates.delete', ['project_update'=>$update->id]) }}" method="post">
                                                                                @csrf
                                                                                @method('delete')                                
                                                                                    <button type="submit" class='border px-2 py-1 border-red-300 rounded-md 
                                                                                        hover:text-white hover:border-red-500'><i class="fas fa-trash text-gray-400 text-xs"></i></button>
                                                                            </form>
                                                                        </div>
                                                                    

                                                        </div>
                                                @endif
                                    </div>
                            </div>
                        @endforeach
 
                    </div>
                    <!-- end of list of updates //-->

                    <div>
                        {{ $updates->links()}}
                    </div>

                                                                                

                </div><!-- end of right panel //-->
            </div>             
        </section>

       
    
        
       
    
        

        <!-- end of Project //-->



    </div>

</x-staff-layout>