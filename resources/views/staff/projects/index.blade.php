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
                           Projects

                        </div>

                        

                    </div>
                    <div class="flex flex-row space-x-4">
                            @include('partials._circle_submenu')
                    </div>
            </div>
            <!-- end of navigation //-->
            
        </section>
        <!-- section //-->


        <!-- Announcement Section  //-->
        

        
        <section class="flex flex-col w-full py-2 mt-2 border-0">
                    <div class="flex flex-col">
                        <div class="flex justify-end py-1">
                                @if ($circle->user->announcement_permission != null && 
                                     $circle->user->announcement_permission->cell_id == $circle->cell_id && 
                                     $circle->user->announcement_permission == true)
                                        <a href="{{ route('staff.circles.projects.create', ['circle'=>$circle->id]) }}" class="flex border border-1 bg-green-400 py-1 px-4 text-white 
                                            hover:bg-green-500
                                            rounded-md text-md" style="font-family:'Lato';font-weight:500;">New Project</a>
                                @endif
                        </div>
                    </div>


        @if ($projects->count())
                    <table class="table-auto border-collapse border border-1 border-gray-200 w-full">
                        <thead>
                            <tr class="bg-gray-200">
                                <th width='8%' class="text-center font-semibold py-2 w-16">SN</th>
                                <th width='32%' class="font-semibold py-2 text-left">Name</th>
                                <th width='20%' class="font-semibold py-2 text-left">Period</th>
                                <th width='10%' class="font-semibold py-2 text-left">Status</th>
                                <th width='10%' class="font-semibold py-2 text-left">Progress</th>
                                <th width='15%' class="font-semibold py-2 text-left">Date Published</th> 
                                                        
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $counter = ($projects->currentPage() - 1) * $projects->perPage();
                            @endphp
                            @foreach($projects as $project)
                            <tr class="border border-b border-gray-200 ">
                                <td class='text-center py-8'>{{ ++$counter }}.</td>
                                <td class="py-2 pr-4">
                                    
                                    <div>
                                        <a href="" 
                                        class='text-blue-500 underline font-semibold' >
                                            <a class="font-semibold text-blue-800 underline" 
                                               href="{{ route('staff.circles.projects.show', ['circle'=>$circle->id, 'project'=>$project->id]) }}">
                                                {{ $project->name }}
                                            </a>
                                            <div class='text-xs py-1'>
                                                Updates (0)
                                            </div>
                                        
                                    </div>
                                    
                                
                                </td>
                                <td>
                                        {{ \Carbon\Carbon::parse($project->start_date)->format('jS M., Y') }} - 
                                        {{ \Carbon\Carbon::parse($project->end_date)->format('jS M., Y') }}

                                </td>
                                <td></td>
                                <td>{{ $project->progress }} %</td>
                                <td width="20%" class="text-sm">
                                        <div class="px-0">
                                            {{ $project->created_at->format('l jS F, Y @ g:i a')}}
                                        </div>
                                </td>
                                
                            </tr>
                            @endforeach
                        

                        </tbody>
                    </table>

                    <div>
                        {{ $projects->links() }}
                    </div>

            @else
                    <section class="flex flex-col w-[95%] md:w-[95%] mx-auto px-0 py-8 border-0">
                        <div class="flex flex-row border-0 justify-center text-2xl font-semibold text-gray-300">
                                There is currently no Projects
                        </div>
                    </section>
            @endif



        </section>
       
        <!-- end of Announcement Section //-->
    
        
    
    
        
    </div>
    


</x-staff-layout>