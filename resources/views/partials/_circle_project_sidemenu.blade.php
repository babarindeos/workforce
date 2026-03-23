<div class="flex flex-col w-full mt-2">
                                <a href="{{ route('staff.circles.projects.show',['circle'=>$circle->id, 'project'=>$project->id]) }}"  
                                    class='p-4 border-b font-medium hover:bg-green-100 hover:border-green-100'>
                                    Project Updates
                                </a>

                                <a href="{{ route('staff.circles.projects.participants', ['circle'=>$circle->id, 'project'=>$project->id]) }}" 
                                    class='p-4 border-b font-medium hover:bg-green-100 hover:border-green-100 '>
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