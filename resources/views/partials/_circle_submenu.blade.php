<a href="{{ route('staff.circles.general_room', ['circle'=>$circle->id]) }}" class="hover:underline">General Room</a>
<a href="{{ route('staff.circles.announcements', ['circle'=>$circle->id]) }}" class="hover:underline">Announcements</a>
<a href="{{ route('staff.circles.projects.index', ['circle'=>$circle->id]) }}" class="hover:underline">Projects</a>
<!--<div class="hover:underline">Tasks</div> //-->
<a href="{{ route('staff.circles.team', ['circle'=>$circle->id]) }}" class="hover:underline">Staff</a>