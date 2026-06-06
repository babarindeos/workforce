<x-staff-layout>

<div class="flex flex-col border-0 w-[95%] mx-auto">
    <section class="border-b border-gray-200 py-2 mt-2">
            <div class="text-2xl font-semibold ">
                Dashboard                
            </div>
            <div>
                @if (Auth::check())
                    @php
                        $surname = ucfirst(strtolower(Auth::user()->surname))
                    @endphp

                    Welcome {{ $surname }} {{ Auth::user()->firstname}}
                @endif
            </div>
    </section>

    @include('partials._document_submenu1')


    <div class="flex flex-col md:flex-row flex-wrap border-0 border-black w-full">
        
        
        @if (count($recent_documents) > 0 )
        <div class="flex flex-col md:flex md:w-1/2 border-0 px-1">
            <section class="py-8 mt-2">
                    <div class="text-lg font-semibold text-green-700 border-b border-gray-300 mb-2 ">
                        Recent Documents 
                    </div>
                    <div class=''>
                        <ul class="list-disc px-0">
                            @foreach ($recent_documents as $document)
                                <div class='flex flex-row shadow-md border border-black mb-3'>                                        
                                        <div class="flex flex-col w-2/3 md:w-3/4 border-gray-900 border-0 p-6 flex-1">
                                            <a title="{{ $document->document->title }}" class="hover:underline" href="{{ route('staff.documents.show', ['document'=>$document->document->id]) }}" >
                                            
                                                <div class="font-medium text-gray-700 text-xl">
                                                    {{$document->document->title}}
                                                </div>                                                
                                            </a>
                                            <div class="flex flex-col md:flex-row gap-1">
                                                <div class="text-xs">
                                                        {{ $document->document->owner->surname}} {{ $document->document->owner->firstname}} {{ $document->document->owner->middlename}} @ 
                                                    
                                                </div>
                                                <div class="text-xs">                                            
                                                    {{ $document->document->created_at->format('l jS F, Y g:i a')}}
                                                </div>
                                            </div>
                                            <div class='text-sm py-3'>
                                                {{ $document->document->comment }}
                                            </div>
                                           
                                        </div>
                                        <div class='flex flex-row w-1/3 md:w-1/4 items-center justify-center bg-gray-100'>
                                            <a href="{{ asset('storage/'.$document->document->document) }}" target="_blank" 
                                                        class="w-full py-3 text-center border-0 hover:bg-blue-100 
                                                            rounded-md hover:border-blue-100 justify-center">
                                                        <div class="flex justify-center">
                                                                @if ($document->document->filetype == "MS Word")
                                                                <img src="{{ asset('images/icon_doc_50.jpg') }}"  />
                                                                @elseif ($document->document->filetype == "PDF")
                                                                <img src="{{ asset('images/icon_pdf_50.jpg') }}" />
                                                                @elseif ($document->document->filetype == "Image | jpg")
                                                                <img src="{{ asset('images/icon_image_50.jpg') }}"/>
                                                                @endif
                                                        </div>

                                                        <div class="">
                                                                {{ $document->document->filetype }}
                                                        </div>
                                                        <div class="text-xs">
                                                                {{ $document->document->filesize }}
                                                        </div>
                                                </a>

                                        </div>
                                </div>
                            @endforeach
                        </ul>
                       

                    </div>
            </section>
        </div>
        @endif


        
        
        @if (count($workflow_notifications) > 0 )
        <div class="flex flex-col md:flex md:w-1/2 border-0 px-1">
            <section class="py-8 mt-2">
                    <div class="text-lg font-semibold text-green-700 border-b border-gray-200 ">
                        Workflow Notifications ({{ $workflow_notifications->count() }})
                    </div>
                    <div class='py-2'>
                        
                            @foreach ($workflow_notifications as $notification)
                                <div class="p-6 border border-black shadow-md">
                                    <a title="{{ $notification->document->title }}" class="hover:underline" href="{{ route('staff.workflows.notification_update', ['workflow'=>$notification->id])}}" >
                                    
                                        <div class="font-medium text-gray-700">
                                            {{$notification->document->title}}
                                        </div>
                                        <div class="text-xs">
                                            from {{ $notification->sender->surname}} @ 
                                            {{ $notification->created_at->format('l jS F, Y g:i a')}}
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        
                        <div class="py-2">
                                {{ $workflow_notifications->links() }}
                        </div>

                    </div>
            </section>
        </div>
        @endif
        

        

        
        @if (count($private_message_notifications) > 0 )
        <div class="flex flex-col md:flex md:w-1/2 border-0 px-1">
            <section class="py-8 mt-2">
                    <div class="text-lg font-semibold text-green-700 border-b border-gray-200 ">
                        Message Notifications ({{ $private_message_notifications->count() }})
                    </div>
                    <div class='py-2'>
                        
                            @foreach ($private_message_notifications as $notification)
                                <div class="p-6 border border-black shadow-md">
                                    <a href="{{ route('staff.workflows.private_message.index', ['document'=>$notification->doc_id, 'recipient'=>$notification->sender_id]) }}" title="{{ $notification->message }}" class="hover:underline"  >
                                    
                                        <div class="font-medium text-gray-700">
                                            {{$notification->message}}
                                        </div>
                                        <div class="text-xs">
                                            from {{ $notification->sender->surname}} @ 
                                            {{ $notification->created_at->format('l jS F, Y g:i a')}}
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        
                        <div class="py-2">
                                {{ $workflow_notifications->links() }}
                        </div>

                    </div>
            </section>
        </div>
        @endif
       


        
        <!-- recent workflows //-->
        <div class="flex flex-col md:flex md:w-1/2 border-0 px-1">
                <div class="text-lg font-semibold text-green-700  border-b border-gray-200 mt-10">
                    Recent Workflows
                </div>
                <div class='py-2'>
                    
                    @foreach ($recent_workflows as $workflow)
                            @if ($workflow->sender_id != Auth::user()->id)
                                <div class="p-6 border border-black shadow-md mb-1">
                                    <a title="{{$workflow->document->title}}" class="hover:underline" href="{{ route('staff.workflows.flow', ['document'=>$workflow->document->id]) }}" >
                                    
                                            <div class="font-medium text-gray-700">
                                            {{$workflow->document->title}}
                                            </div>
                                            <div class="text-xs">
                                                from {{ $workflow->sender->surname}} @ 
                                                {{ $workflow->created_at->format('l jS F, Y g:i a')}}
                                            </div>
                                    </a>
                                </div>
                            @endif
                    @endforeach
                    
                    <div class="py-2">
                        {{ $workflow_notifications->links() }}
                    </div>
                </div>

        </div>
        <!-- end of recent workflows //-->
        




        

    </div>


    
</div>

</x-staff-layout>