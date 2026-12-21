<nav class="bg-slate-950 text-white" aria-label="Main navigation">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
    <a class="shrink-0 text-xl font-bold tracking-tight hover:text-blue-200" href="{{ url('/') }}">Training Institute</a>

    <div class="flex flex-wrap items-center gap-1 md:justify-end">
    @guest
        <a href="{{ route('register') }}" class="block rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-slate-700 {{ request()->routeIs('register') ? 'bg-blue-700' : 'text-slate-200' }}">Register</a>
        <a href="{{ route('login') }}" class="block rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-slate-700 {{ request()->routeIs('login') ? 'bg-blue-700' : 'text-slate-200' }}">Login</a>
    @endguest

    @auth
        <a href="{{ route('courses.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-slate-700 {{ request()->routeIs('courses.*') ? 'bg-blue-700' : 'text-slate-200' }}">Courses</a>
        <a href="{{ route('students.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-slate-700 {{ request()->routeIs('students.*') ? 'bg-blue-700' : 'text-slate-200' }}">Students</a>

        <span class="max-w-full truncate px-3 text-sm text-slate-300">Welcome, {{ auth()->user()->name }}</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="block rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-slate-700 cursor-pointer text-slate-200" type="submit">Logout</button>
        </form>
    @endauth

    </div>
    </div>
</nav>
