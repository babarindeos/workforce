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
                        @include('partials._circle_project_sidemenu')
                        <!-- end of project side menu  //-->


                </div><!-- end of left pane //-->

                                
                <div class="flex flex-col md:border-l  md:w-[60%] px-3 py-2"><!-- Right pane //-->
                   

                            <div class='py-2 text-lg'>
                                Edit CheckList
                            </div>


                          
                             <form action="{{ route('staff.circles.projects.checklists.update', 
                                                     ['circle'=>$circle->id, 'project'=>$project->id, 'checklist' => $project_circle_checklist]) }}" method="post">
                                            @csrf

                                            <!-- Candidates //-->
                                            <div class="flex flex-col border-red-900 w-[80%] md:w-[60%] py-2">                                                    
                                                    
                                                    <input type='text' name="item" class="border border-1 border-gray-400 bg-gray-50
                                                                                            w-full p-3 rounded-md 
                                                                                            focus:outline-none
                                                                                            focus:border-blue-500 
                                                                                            focus:ring
                                                                                            focus:ring-blue-100"                                                                                                                                                                                                                                                                                                                                                
                                                                                            value = "{{ old('item', $project_circle_checklist->item) }}"
                                                                                            style="font-family:'Lato';font-size:16px;font-weight:500;"
                                                                                            required
                                                                                            />
                                                                                            
                                                                                            @error('item')
                                                                                                <span class="text-red-700 text-sm">
                                                                                                    {{$message}}
                                                                                                </span>
                                                                                            @enderror
                                                    
                                                </div>                                                
                                                <!-- end of Candidates //-->


                                                
                                            <!-- Status //-->
                                            <div class="flex flex-row gap-2 border-red-900 w-[80%] md:w-[60%] py-2">                                                    
                                                    
                                                    <input type='checkbox' name="status" class="border border-1 border-gray-400 bg-gray-50
                                                                                            w-fit p-3 rounded-md 
                                                                                            focus:outline-none
                                                                                            focus:border-blue-500 
                                                                                            focus:ring
                                                                                            focus:ring-blue-100"                                                                                                                                                                                                                                                                                                                                                
                                                                                            @if ($project_circle_checklist->checked)
                                                                                                checked
                                                                                            @endif
                                                                                            style="font-family:'Lato';font-size:16px;font-weight:500;"
                                                                                            
                                                                                            /> 
                                                    <div>Completed</div>
                                                                                            
                                                                                            @error('status')
                                                                                                <span class="text-red-700 text-sm">
                                                                                                    {{$message}}
                                                                                                </span>
                                                                                            @enderror
                                                    
                                                </div>                                                
                                                <!-- end of Status //-->


                                                <!-- button //-->
                                                <div class="flex justify-between w-full border-0">                                                                             
                                                        <div class="flex border-0 flex-col justify-center items-center">    
                                                            <button type="submit" class="border border-1 border-green-500
                                                                                        bg-green-500 text-white rounded-md py-2 px-4 text-xs font-semibold">
                                                                    Update CheckList
                                                            </button>
                                                        </div>
                                                </div>
                                                <!-- end of button //-->

                            </form><!-- end of form //-->


                             


                           

                           
                            

                            
                   



                    

                                                                                

                </div><!-- end of right panel //-->
            </div>             
        </section>

       
    
        
       
    
        

        <!-- end of Project //-->



    </div>

</x-staff-layout>