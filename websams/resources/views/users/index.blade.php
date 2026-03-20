<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SAMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex h-screen">

    {{-- 🔵 SIDEBAR --}}
    <aside class="w-64 bg-slate-800 text-white flex flex-col">

        {{-- LOGO --}}
        <div class="p-4 text-xl font-bold border-b border-slate-700">
            SAMS
        </div>

        {{-- MENU --}}
        <nav class="flex-1 p-3 space-y-2">

            <a href="{{ route('dashboard') }}"
               class="block px-4 py-2 rounded transition
               {{ request()->is('dashboard') ? 'bg-red-400' : 'hover:bg-slate-700' }}">
                Dashboard
            </a>

            <a href="{{ route('grades.index') }}"
               class="block px-4 py-2 rounded transition
               {{ request()->is('grades*') ? 'bg-red-400' : 'hover:bg-slate-700' }}">
                Grades
            </a>

            <a href="{{ route('users.index') }}"
               class="block px-4 py-2 rounded hover:bg-slate-700">
                Account
            </a>

            <a href="{{ route('stash-stocks.index') }}"
               class="block px-4 py-2 rounded hover:bg-slate-700">
                Stash
            </a>

            <a href="{{ route('salaries.index') }}"
               class="block px-4 py-2 rounded hover:bg-slate-700">
                Salary
            </a>

            <a href="{{ route('reports.index') }}"
               class="block px-4 py-2 rounded hover:bg-slate-700">
                Document Report
            </a>

            <a href="{{ route('permits.index') }}"
               class="block px-4 py-2 rounded hover:bg-slate-700">
                Permits
            </a>

            <a href="{{ route('resignations.index') }}"
               class="block px-4 py-2 rounded hover:bg-slate-700">
                Resignation
            </a>

        </nav>

    </aside>

    {{-- 🔴 MAIN --}}
    <div class="flex-1 flex flex-col">

        {{-- NAVBAR --}}
        <header class="bg-white shadow p-4 flex justify-between items-center">

            <h1 class="text-lg font-semibold">
                @yield('title', 'Dashboard')
            </h1>

            {{-- USER DROPDOWN --}}
            <div class="relative">

                <button onclick="toggleDropdown()"
                    class="flex items-center gap-3 focus:outline-none">

                    <span class="text-sm text-gray-600">
                        {{ auth()->user()->username ?? 'User' }}
                    </span>

                    <div class="w-8 h-8 bg-gray-300 rounded-full"></div>
                </button>

                {{-- DROPDOWN --}}
                <div id="dropdownMenu"
                    class="hidden absolute right-0 mt-2 w-40 bg-white rounded shadow">

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button
                            class="w-full text-left px-4 py-2 hover:bg-gray-100">
                            Logout
                        </button>
                    </form>

                </div>

            </div>

        </header>

        {{-- CONTENT --}}
        <main class="p-6 overflow-y-auto">

            {{-- SUCCESS --}}
            @if(session('success'))
                <div class="mb-4 bg-green-100 text-green-700 p-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ERROR --}}
            @if($errors->any())
                <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>- {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </main>

    </div>

</div>

{{-- SCRIPT --}}
<script>
function toggleDropdown() {
    const menu = document.getElementById('dropdownMenu');
    menu.classList.toggle('hidden');
}

// klik luar = tutup dropdown
window.addEventListener('click', function(e) {
    const button = e.target.closest('button');
    const menu = document.getElementById('dropdownMenu');

    if (!button) {
        menu.classList.add('hidden');
    }
});
</script>

</body>
</html>
