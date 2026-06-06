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
                                Milestones
                            </div>


                          
                             <form action="{{ route('staff.circles.projects.milestones.store', 
                                                     ['circle'=>$circle->id, 'project'=>$project->id]) }}" method="post">
                                            @csrf


                                            <!-- Date //-->
                                            <div class="flex flex-col border-red-900 w-[80%] md:w-[60%] py-2">                                                    
                                                
                                                <input type='date' name="milestone_date" class="border border-1 border-gray-400 bg-gray-50
                                                                                        w-full p-3 rounded-md 
                                                                                        focus:outline-none
                                                                                        focus:border-blue-500 
                                                                                        focus:ring
                                                                                        focus:ring-blue-100"                                                                                                                                                                                                                                                                                                                                                
                                                                                        
                                                                                        style="font-family:'Lato';font-size:16px;font-weight:500;"
                                                                                        required
                                                                                        />
                                                                                        
                                                                                        @error('milestone_date')
                                                                                            <span class="text-red-700 text-sm">
                                                                                                {{$message}}
                                                                                            </span>
                                                                                        @enderror
                                                
                                            </div>                                                
                                            <!-- end of Date //-->

                                            <!-- Milestone //-->
                                            <div class="flex flex-col border-red-900 w-[80%] md:w-[60%] py-2">                                                    
                                                    
                                                    <input type='text' name="milestone" class="border border-1 border-gray-400 bg-gray-50
                                                                                            w-full p-3 rounded-md 
                                                                                            focus:outline-none
                                                                                            focus:border-blue-500 
                                                                                            focus:ring
                                                                                            focus:ring-blue-100"                                                                                                                                                                                                                                                                                                                                                
                                                                                            placeholder="Milestone"
                                                                                            style="font-family:'Lato';font-size:16px;font-weight:500;"
                                                                                            required
                                                                                            />
                                                                                            
                                                                                            @error('milestone')
                                                                                                <span class="text-red-700 text-sm">
                                                                                                    {{$message}}
                                                                                                </span>
                                                                                            @enderror
                                                    
                                                </div>                                                
                                                <!-- end of Milestone //-->

                                                <!-- Description //-->
                                                <div class="flex flex-col border-red-900 w-[80%] md:w-[60%] py-2">                                                    
                                                    
                                                    <textarea name="description" class="border border-1 border-gray-400 bg-gray-50
                                                                                            w-full p-3 rounded-md 
                                                                                            focus:outline-none
                                                                                            focus:border-blue-500 
                                                                                            focus:ring
                                                                                            focus:ring-blue-100"                                                                                                                                                                                                                                                                                                                                                
                                                                                            placeholder="Description"
                                                                                            style="font-family:'Lato';font-size:16px;font-weight:500;"
                                                                                            
                                                                                            ></textarea>
                                                                                            
                                                                                            @error('description')
                                                                                                <span class="text-red-700 text-sm">
                                                                                                    {{$message}}
                                                                                                </span>
                                                                                            @enderror
                                                    
                                                </div>                                                
                                                <!-- end of Description //-->

                                                <!-- button //-->
                                                <div class="flex justify-between w-full border-0">                                                                             
                                                        <div class="flex border-0 flex-col justify-center items-center">    
                                                            <button type="submit" class="border border-1 border-green-500
                                                                                        bg-green-500 text-white rounded-md py-2 px-4 text-xs font-semibold">
                                                                    Submit Milestone
                                                            </button>
                                                        </div>
                                                </div>
                                                <!-- end of button //-->

                            </form><!-- end of form //-->


                             @if ($project_circle_milestones->count())
                                        <div class='py-4 mt-4'>
                                                <table class='w-full border'>
                                                    <thead>
                                                        <tr class='bg-green-100'>
                                                            <td width='10%' class='py-4 text-center font-medium'>SN</td>
                                                            <td width='30%' class='font-medium'>Date</td>
                                                            <td width='60%' class='font-medium'>Milestone</td>                                                           
                                                            <td class='text-center'>Action</td>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $counter = 0;
                                                        @endphp
                                                        @foreach($project_circle_milestones as $milestone)
                                                            <tr class='border-b'>
                                                                <td class='py-4 text-center'>{{ ++$counter }}.</td>
                                                                <td>{{ \Carbon\Carbon::parse($milestone->date)->format('D. jS F, Y') }}</td>
                                                                <td class=''>
                                                                    {{ $milestone->milestone }}                                                          

                                                                </td>
                                                                
                                                                <td class=''>
                                                                        <div class='flex gap-1 items-center justify-center'>
                                                                                <a href="{{ route('staff.circles.projects.milestones.edit', ['circle'=>$circle->id, 'project'=>$project->id, 'milestone'=>$milestone->id])}}" 
                                                                                                                class="border border-1 border-blue-500 bg-blue-500 text-white rounded-full py-2 px-4 text-xs font-semibold">
                                                                                                                Edit
                                                                                </a>
                                                                                <form action="{{ route('staff.circles.projects.milestones.delete', ['circle' => $circle->id, 'project'=> $project->id, 'milestone' => $milestone->id]) }}" 
                                                                                    method="POST" onsubmit="return confirm('Do you really wish to delete the Milestone?')">
                                                                                    @csrf
                                                                                    @method('delete')
                                                                                            <!-- button //-->
                                                                                            <div class="flex justify-between w-full border-0">                                                                             
                                                                                                    <div class="flex border-0 flex-col justify-center items-center">    
                                                                                                        <button type="submit" class="border border-1 border-red-500
                                                                                                                                    bg-red-500 text-white rounded-full py-2 px-4 text-xs font-semibold">
                                                                                                                Remove
                                                                                                        </button>
                                                                                                    </div>
                                                                                            </div>
                                                                                            <!-- end of button //-->
                                                                                </form>
                                                                        </div>
                                                                    
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>

                                                </table>
                                        </div>
                                @endif




                           

                           
                            

                            
                   



                    

                                                                                

                </div><!-- end of right panel //-->
            </div>             
        </section>

       
    
        
       
    
        

        <!-- end of Project //-->



    </div>

</x-staff-layout>