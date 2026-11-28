@props(['action'])
<form class="inline" method="post" action="{{ $action }}">@csrf @method('DELETE')<button type="submit">Delete</button></form>
