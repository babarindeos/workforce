<x-staff-layout>
    
    <div class="flex flex-col w-[90%] border border-0 mx-auto">
        <!-- Page Header //-->
        <section class="border-b border-gray-200 py-2 mt-2">
                <div class="text-2xl font-semibold ">
                    My Cabinet - {{ $category->name }} ({{ $my_documents->total() }})            
                </div>                
        </section>
         <!-- end of Page Header //-->

         <!-- Category pane //-->
        <section class="flex flex-col md:flex-row border-0 mt-2 mx-auto w-full md:w-4/5">
            
            <div class="flex flex-col w-full border-0 py-4 px-0 ">
                    <div class='py-1'>
                                {{ $my_documents->links() }}
                    </div>
                    
                    <table class="w-full border mt-3">
                        <thead>
                            <tr class='bg-gray-400 text-white border-gray-400 border'>
                                <td class='w-[20%] md:w-[10%] text-center py-4'>SN</td>
                                <td class='w-[80%] md:w-[90%] text-left'>Documents</td>
                                
                            </tr>
                        </thead>
                        @php
                            $counter = ($my_documents->currentPage() - 1) * $my_documents->perPage();
                        @endphp
                        <tbody>
                            @foreach ($my_documents as $document)
                            <tr class='border-b border-1'>
                                    <td class='text-center'>{{ ++$counter }}.</td>
                                    <td class='py-8'>
                                        <a class='hover:underline' href="{{ route('staff.documents.show', ['document'=>$document->id]) }}">{{ $document->title }}</a>
                                        <div class='text-xs py-1'>
                                            {{ Carbon\Carbon::parse($document->created_at)->format('l jS F, Y') }}
                                        </div>
                                    </td>
                                   
                                    
                            </tr>
                                
                            @endforeach
                          
                        </tbody>

                    </table>
                    <div class='py-1'>
                                {{ $my_documents->links() }}
                    </div>
            </div>
        </section>
        <!-- end of category pane //-->
    </div>
   

    



</x-staff-layout>