@props(['action'])
<form class="inline" method="post" action="{{ $action }}">@csrf @method('DELETE')<button class="cursor-pointer rounded-lg px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-50" type="submit">Delete</button></form>
