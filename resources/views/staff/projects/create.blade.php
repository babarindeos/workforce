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
                            New Project

                        </div>

                        

                    </div>
                    <div class="flex flex-row space-x-4">
                            @include('partials._circle_submenu')
                    </div>
            </div>
            <!-- end of navigation //-->
            
        </section>
        <!-- section //-->


        <!-- Create Project Section  //-->
        
       
    
        <section class="py-8 mt-2">
                <div>
                    <form  action="{{ route('staff.circles.projects.store', ['circle'=>$circle->id])}} " method="POST" enctype="multipart/form-data" 
                                    class="flex flex-col mx-auto w-[90%] items-center justify-center">
                        @csrf
    
                        
    
                        <div class="flex flex-col w-[80%] md:w-[60%] py-2 md:py-4" style="font-family:'Lato'; font-size:18px; font-weight:400;">
                            <h2 class="font-semibold text-xl py-1" >Project Setup</h2>
                             Provide project basic information ...
                        </div>
    
    
                        @include('partials._session_response')
                        
                        
    
                        <!-- Project name //-->
                        <div class="flex flex-col border-red-900 w-[80%] md:w-[60%] py-3">
                        
                            
                            <input type="text" name="name" class="border border-1 border-gray-400 bg-gray-50
                                                                    w-full p-4 rounded-md 
                                                                    focus:outline-none
                                                                    focus:border-blue-500 
                                                                    focus:ring
                                                                    focus:ring-blue-100" placeholder="Name of Project"
                                                                    
                                                                    value="{{ old('name') }}"
                                                                    
                                                                    style="font-family:'Lato';font-size:16px;font-weight:500;"                                                                     
                                                                    required
                                                                    />  
                                                                                                                                        
    
                                                                    @error('name')
                                                                        <span class="text-red-700 text-sm">
                                                                            {{$message}}
                                                                        </span>
                                                                    @enderror
                            
                        </div><!-- end of Project name //-->                      
    
                       
                        
                        <!-- Date Period //-->
                        <div class="flex flex-col md:flex-row  border-0 border-red-900 w-[80%] md:w-[60%] py-3 md:space-x-4 space-y-2 md:space-y-0">

                            
                                    <!-- Start Date //-->
                                    <div class="w-full md:w-1/2">
                                                <input type="date" name="start_date" class="border border-1 border-gray-400 bg-gray-50
                                                                                w-full p-4 rounded-md 
                                                                                focus:outline-none
                                                                                focus:border-blue-500 
                                                                                focus:ring
                                                                                focus:ring-blue-100" placeholder="Start Date of Project"
                                                                                
                                                                                value="{{ old('start_date') }}"
                                                                                
                                                                                style="font-family:'Lato';font-size:16px;font-weight:500;"                                                                     
                                                                                required
                                                                                />  
                                                                                <div class='text-xs px-1'>Start Date</div>
                                                                                                                                                    
                
                                                                                @error('start_date')
                                                                                    <span class="text-red-700 text-sm">
                                                                                        {{$message}}
                                                                                    </span>
                                                                                @enderror
                                    </div>
                                    <!-- end of Start Date //-->

                                    <!-- End Date //-->
                                    <div class="w-full md:w-1/2">
                                                    <input type="date" name="end_date" class="border border-1 border-gray-400 bg-gray-50
                                                                    w-full p-4 rounded-md 
                                                                    focus:outline-none
                                                                    focus:border-blue-500 
                                                                    focus:ring
                                                                    focus:ring-blue-100" placeholder="End Date of Project"
                                                                    
                                                                    value="{{ old('end_date') }}"
                                                                    
                                                                    style="font-family:'Lato';font-size:16px;font-weight:500;"                                                                     
                                                                    required
                                                                    />  
                                                                    <div class='text-xs px-1'>End Date</div>
                                                                                                                                        
    
                                                                    @error('end_date')
                                                                        <span class="text-red-700 text-sm">
                                                                            {{$message}}
                                                                        </span>
                                                                    @enderror
                                    </div>
                                    <!-- end of End Date //-->
                            
                            

                            
                        </div><!-- end of Date Period //-->


                        

                        <!--  //-->
                        <div class="flex flex-col md:flex-row  border-0 border-red-900 w-[80%] md:w-[60%] py-3 md:space-x-4 space-y-2 md:space-y-0">
                        
                                        <!-- Budget //-->
                                        <div class="w-full md:w-1/3">
                                                <input type="text" name="budget" class="border border-1 border-gray-400 bg-gray-50
                                                                            w-full p-4 rounded-md 
                                                                            focus:outline-none
                                                                            focus:border-blue-500 
                                                                            focus:ring
                                                                            focus:ring-blue-100" placeholder="Budget"
                                                                            
                                                                            value="{{ old('budget') }}"
                                                                            
                                                                            style="font-family:'Lato';font-size:16px;font-weight:500;"                                                                     
                                                                            
                                                                            />  
                                                                                                                                                
            
                                                                            @error('budget')
                                                                                <span class="text-red-700 text-sm">
                                                                                    {{$message}}
                                                                                </span>
                                                                            @enderror

                                        </div>
                                        <!-- end of Budget //-->


                                        <!-- Currency //-->
                                        <div class="w-full md:w-1/3">
                                                    <select name="currency" class="border border-1 border-gray-400 bg-gray-50
                                                                                w-full p-4 rounded-md 
                                                                                focus:outline-none
                                                                                focus:border-blue-500 
                                                                                focus:ring
                                                                                focus:ring-blue-100"                                                                                                                                                                                                                                                                                                                                                
                                                                                
                                                                                style="font-family:'Lato';font-size:16px;font-weight:500;"
                                                                                
                                                                                >
                                                                                <option value=''>-- Select Currency --</option>
                                                                                    
                                                                                        <option class='py-4' value="1">Naira</option>
                                                                                        <option class='py-4' value="2">Dollar</option>
                                                                                                                                                    
                                                                                </select>

                                                                                @error('currency')
                                                                                    <span class="text-red-700 text-sm">
                                                                                        {{$message}}
                                                                                    </span>
                                                                                @enderror

                                        </div>
                                        <!-- end of Currency //-->


                                        <!-- Participation Type //-->
                                        <div class="w-full md:w-1/3">
                                                    <select name="participation_type" class="border border-1 border-gray-400 bg-gray-50
                                                                                w-full p-4 rounded-md 
                                                                                focus:outline-none
                                                                                focus:border-blue-500 
                                                                                focus:ring
                                                                                focus:ring-blue-100"                                                                                                                                                                                                                                                                                                                                                
                                                                                
                                                                                style="font-family:'Lato';font-size:16px;font-weight:500;"
                                                                                required
                                                                                >
                                                                                <option value=''>-- Select Participation Type --</option>
                                                                                    
                                                                                        <option class='py-4' value="1">Individual</option>
                                                                                        <option class='py-4' value="2">Circle</option>
                                                                                                                                                    
                                                                                </select>

                                                                                @error('participation_type')
                                                                                    <span class="text-red-700 text-sm">
                                                                                        {{$message}}
                                                                                    </span>
                                                                                @enderror
                                        </div><!-- End of Participation Type //-->
                            
                        </div><!-- end of Participation Type //-->                                        
    
                       
                       
    
    
                        <div class="flex flex-col border-red-900 w-[80%] md:w-[60%] mt-4">
                            <button type="submit" class="border border-1 bg-gray-400 py-4 text-white 
                                           hover:bg-gray-500
                                           rounded-md text-lg" style="font-family:'Lato';font-weight:500;">Create Project</button>
                        </div>
                        
                    </form><!-- end of new Project form //-->
                <div>
    
            

        </section>
        <!-- End of Create Project Section //-->



    </div>

</x-staff-layout>