<ul class="nav">
	@foreach($menu as $cnt=>$item)
		<li class="dropdown @if (($cnt+1)==sizeof($menu)) last @endif"><a href="{{ route('category', [$item->slug]) }}">{{ $item->name }}</a></li>
		@if($item->weight==2)
			<li><a href="{{route('education.category')}}">Videos and Webinars</a></li>
		@endif
	@endforeach
	<li><a href="https://www.vitaplus.com/our-online-resources" target="_blank">Public Vita Plus E-news</a></li>
	@if(\Auth::user()->isAdmin())
	<li class="dropdown"><a href="javascript:void()">Admin</a>
		<ul class="dropdown-menu">
            <li><a href="/user/add">Add New User</a></li>
            <li><a href="/user/lookup">Look Up User</a></li>
            <li><a href="/admin/approve">Approve Users</a></li>
            <li><a href="/document/upload">Upload</a></li>
            <li><a href="/admin/categories">Manage Categories</a></li>
            <li><a href="/admin/stats">Statistics</a></li>
			<li class="last"><a href="{{route('document.review')}}">Expired Files</a></li>
			<li class="last"><a href="{{route('document.renew')}}">File Edit Queue</a></li>
        </ul>
	</li>
	@endif
	<li><a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Log Out</a></li>
</ul>
