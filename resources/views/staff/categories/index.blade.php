<x-staff-layout>
    
    <div class="flex flex-col w-[90%] border border-0 mx-auto">
        <!-- Page Header //-->
        <section class="border-b border-gray-200 py-2 mt-2">

                 <div class="flex border-gray-300 py-2 justify-between">
                    <div class="text-2xl font-semibold ">
                        My Cabinets ({{ $my_categories->total() }})      
                    </div>  
                    <div>
                            <a href="{{ route('staff.categories.create') }}" class="border-green-600 text-green-600 border py-2 px-4 
                                            rounded-lg text-sm hover:bg-green-500 hover:text-white">Create Cabinet</a>
                    </div>
                </div>
                        
                
                
                
        </section>
         <!-- end of Page Header //-->

         <!-- Category pane //-->
        <section class="flex flex-col md:flex-row border-0 mt-2 mx-auto w-full md:w-3/4">
            
            <div class="flex flex-col w-full border-0 py-4 px-0 ">
                     <div class='py-1'>
                                {{ $my_categories->links() }}
                     </div>
                    
                    <table class="w-full border mt-3">
                        <thead>
                            <tr class='bg-gray-400 text-white border-gray-400 border'>
                                <td class='w-[10%] text-center py-4'>SN</td>
                                <td class='w-[90%] text-left'>Cabinet</td>
                                
                            </tr>
                        </thead>
                        @php
                            $counter = ($my_categories->currentPage() - 1) * $my_categories->perPage();
                        @endphp
                        <tbody>
                            @foreach ($my_categories as $category)
                            <tr class='border-gray-400 border hover:bg-gray-100 cursor-pointer'>
                                    <td class='text-center'>{{ ++$counter }}.</td>
                                    <td class='py-5'><a class='hover:underline' href="{{ route('staff.categories.show',['category' => $category->id]) }}">{{ $category->name }} ({{ number_format($category->documents->count()) }})</a></td>
                                   
                                    
                            </tr>
                                
                            @endforeach
                           
                        </tbody>

                    </table>
                     <div class='py-1'>
                                {{ $my_categories->links() }}
                     </div>
            </div>
        </section>
        <!-- end of category pane //-->
    </div>
   

    



</x-staff-layout>