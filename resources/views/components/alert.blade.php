@if (session('success'))<p class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-green-800" role="status">{{ session('success') }}</p>@endif
@if ($errors->any())
<ul class="mb-5 list-inside list-disc rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
@endif
