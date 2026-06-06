<div class="flex flex-col w-full mt-2 border">
                                <a href="{{ route('staff.circles.projects.show',['circle'=>$circle->id, 'project'=>$project->id]) }}"  
                                    class='p-4 border-b font-medium hover:bg-green-100 hover:border-green-100 bg-gray-100'>
                                    Project Updates
                                </a>

                                <a href="{{ route('staff.circles.projects.participants', ['circle'=>$circle->id, 'project'=>$project->id]) }}" 
                                    class='p-4 border-b font-medium hover:bg-green-100 hover:border-green-100 '>
                                    Participants
                                </a>

                                <a class='p-4 border-b font-medium  hidden'>
                                    Tasks
                                </a>

                                <a href="{{ route('staff.circles.projects.checklists.index', ['circle'=>$circle->id, 'project'=>$project->id]) }}" 
                                    class='p-4 border-b font-medium bg-gray-100 hover:bg-green-100 hover:border-green-100'>
                                    Check Lists
                                </a>

                                <a href="{{ route('staff.circles.projects.milestones.index', ['circle'=>$circle->id, 'project'=>$project->id]) }}" 
                                    class='p-4 border-b font-medium hover:bg-green-100 hover:border-green-100 '>
                                    Milestones
                                </a>

                                <a class='p-4 border-b font-medium bg-gray-100'>
                                    Financials
                                </a>       
                                
                                 <a class='p-4 border-b font-medium'>
                                    Status
                                </a>    
                                
                                 <a class='p-4 border-b font-medium bg-gray-100'>
                                    Progress
                                </a>       

                                <a class='p-4 border-b font-medium '>
                                    Project Setup
                                </a>
</div>