<div class='flex gap-x-1 flex-wrap bg-white'>
    <a href="{{ route('staff.circles.general_room', ['circle'=>$circle->id]) }}" class="hover:underline bg-gray-100 p-4 rounded-l-md">General Room</a>
    <a href="{{ route('staff.circles.announcements', ['circle'=>$circle->id]) }}" class="hover:underline bg-gray-100 p-4">Announcements</a>
    <a href="{{ route('staff.circles.projects.index', ['circle'=>$circle->id]) }}" class="hover:underline bg-gray-100 p-4">Projects</a>
    <!--<div class="hover:underline">Tasks</div> //-->
    <a href="{{ route('staff.circles.team', ['circle'=>$circle->id]) }}" class="hover:underline bg-gray-100 p-4 rounded-r-md">Staff</a>
</div>