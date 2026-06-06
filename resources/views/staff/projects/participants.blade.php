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
                                Participants
                            </div>


                            @if ($project->participation_type == 1)
                                    <form action="{{ route('staff.circles.projects.participants.store_individual_participant', 
                                                     ['circle'=>$circle->id, 'project'=>$project->id]) }}" method="post">
                                            @csrf

                                            <!-- Candidates //-->
                                            <div class="flex flex-col border-red-900 w-[80%] md:w-[60%] py-2">                                                    
                                                    
                                                    <select name="candidate" class="border border-1 border-gray-400 bg-gray-50
                                                                                            w-full p-2 rounded-md 
                                                                                            focus:outline-none
                                                                                            focus:border-blue-500 
                                                                                            focus:ring
                                                                                            focus:ring-blue-100"                                                                                                                                                                                                                                                                                                                                                
                                                                                            
                                                                                            style="font-family:'Lato';font-size:16px;font-weight:500;"
                                                                                            required
                                                                                            >
                                                                                            <option value=''>-- Select Participant --</option>
                                                                                                @foreach($candidates as $candidate)
                                                                                                            @php
                                                                                                                    $is_added = false;
                                                                                                            @endphp
                                                                                                            @foreach($project_individual_participants as $participant)
                                                                                                                @if ($candidate->user_id == $participant->user_id)
                                                                                                                        @php
                                                                                                                                $is_added = true;
                                                                                                                        @endphp
                                                                                                                @endif
                                                                                                            @endforeach

                                                                                                            @if ($is_added == false)
                                                                                                                    <option class='py-4' value="{{$candidate->user_id}}">{{$candidate->user->staff->title}} {{ ucfirst(strtolower($candidate->user->staff->surname)) }} {{$candidate->user->staff->firstname}}</option>
                                                                                                            @endif
                                                                                                @endforeach                                                                    
                                                                                            </select>
                        
                                                                                            @error('candidate')
                                                                                                <span class="text-red-700 text-sm">
                                                                                                    {{$message}}
                                                                                                </span>
                                                                                            @enderror
                                                    
                                                </div>                                                
                                                <!-- end of Candidates //-->

                                                <!-- button //-->
                                                <div class="flex justify-between w-full border-0">                                                                             
                                                        <div class="flex border-0 flex-col justify-center items-center">    
                                                            <button type="submit" class="border border-1 border-green-500
                                                                                        bg-green-500 text-white rounded-md py-2 px-4 text-xs font-semibold">
                                                                    Add Participant
                                                            </button>
                                                        </div>
                                                </div>
                                                <!-- end of button //-->

                                    </form><!-- end of form //-->


                            @else


                                    <form action="{{ route('staff.circles.projects.participants.store_circle_participant', 
                                                            ['circle'=>$circle->id, 'project'=>$project->id]) }}" method="post">
                                                    @csrf

                                                    <!-- Circles //-->
                                                    <div class="flex flex-col border-red-900 w-[80%] md:w-[60%] py-2">                                                    
                                                            
                                                            <select name="circle" class="border border-1 border-gray-400 bg-gray-50
                                                                                                    w-full p-4 rounded-md 
                                                                                                    focus:outline-none
                                                                                                    focus:border-blue-500 
                                                                                                    focus:ring
                                                                                                    focus:ring-blue-100"                                                                                                                                                                                                                                                                                                                                                
                                                                                                    
                                                                                                    style="font-family:'Lato';font-size:16px;font-weight:500;"
                                                                                                    required
                                                                                                    >
                                                                                                    <option value=''>-- Select Circle --</option>
                                                                                                        @foreach($my_circles as $circle)
                                                                                                                    
                                                                                                                     @php
                                                                                                                        $is_added = false;
                                                                                                                     @endphp

                                                                                                                     @foreach($project_circle_participants as $circle_participant)

                                                                                                                        @if ($circle->cell_id == $circle_participant->circle)
                                                                                                                            @php
                                                                                                                                $is_added = true;
                                                                                                                            @endphp

                                                                                                                        @endif                                                                                                                        

                                                                                                                     @endforeach

                                                                                                                    @if ($is_added == false)
                                                                                                                            <option class='py-4' value="{{$circle->cell_id}}">{{$circle->cell->name }} ({{ $circle->cell->code }})</option>
                                                                                                                    @endif
                                                                                                                   
                                                                                                        @endforeach                                                                    
                                                                                                    </select>
                                
                                                                                                    @error('circle')
                                                                                                        <span class="text-red-700 text-sm">
                                                                                                            {{$message}}
                                                                                                        </span>
                                                                                                    @enderror
                                                            
                                                        </div>                                                
                                                        <!-- end of Circles //-->

                                                        <!-- button //-->
                                                        <div class="flex justify-between w-full border-0">                                                                             
                                                                <div class="flex border-0 flex-col justify-center items-center">    
                                                                    <button type="submit" class="border border-1 border-green-500
                                                                                                bg-green-500 text-white rounded-md py-2 px-4 text-xs font-semibold">
                                                                            Add Circle
                                                                    </button>
                                                                </div>
                                                        </div>
                                                        <!-- end of button //-->

                                    </form><!-- end of form //-->



                            @endif
                            

                            
                   



                    <!-- list of updates //-->
                     @if ($project->participation_type == 1)

                                @if ($project_individual_participants->count())
                                        <div class='py-4 mt-4'>
                                                <table class='w-full border'>
                                                    <thead>
                                                        <tr class='bg-green-100'>
                                                            <td width='10%' class='py-4 text-center font-medium'>SN</td>
                                                            <td width='70%' class='font-medium'>Participant</td>
                                                            <td>Action</td>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $counter = 0;
                                                        @endphp
                                                        @foreach($project_individual_participants as $participant)
                                                            <tr class='border-b'>
                                                                <td class='py-4 text-center'>{{ ++$counter }}.</td>
                                                                <td class=''>
                                                                    {{ $participant->participant->staff->title }}
                                                                    {{ ucfirst(strtolower($participant->participant->staff->surname)) }}
                                                                    {{ $participant->participant->staff->firstname }}
                                                                    ({{ $participant->participant->staff->fileno }})

                                                                </td>
                                                                <td>
                                                                        <form action="{{ route('staff.circles.projects.participants.delete_individual_participant', ['participant' => $participant->id]) }}" method="POST">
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
                                                                    
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>

                                                </table>
                                        </div>
                                @endif


                    

                    @else


                                @if ($project_circle_participants->count())
                                        <div class='py-4 mt-4'>
                                                <table class='w-full'>
                                                    <thead>
                                                        <tr class='bg-green-100'>
                                                            <td width='10%' class='py-4 text-center font-medium'>SN</td>
                                                            <td width='70%' class='font-medium'>Circle</td>
                                                            <td>Action</td>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $counter = 0;
                                                        @endphp
                                                        @foreach($project_circle_participants as $circle)
                                                            <tr class='border-b'>
                                                                <td class='py-4 text-center'>{{ ++$counter }}.</td>
                                                                <td class=''>
                                                                    {{ $circle->cell->name }} ({{ $circle->cell->code }})                                                             

                                                                </td>
                                                                <td>
                                                                        <form action="{{ route('staff.circles.projects.participants.delete_circle_participant', ['circle' => $circle->id]) }}" method="POST">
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
                                                                    
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>

                                                </table>
                                        </div>
                                @endif





                    @endif
                    <!-- end of list of updates //-->

                   

                                                                                

                </div><!-- end of right panel //-->
            </div>             
        </section>

       
    
        
       
    
        

        <!-- end of Project //-->



    </div>

</x-staff-layout>