<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SAMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Feather Icons --}}
    <script src="https://unpkg.com/feather-icons"></script>
</head>

<body class="bg-gray-100">

<div class="flex h-screen">

    {{-- 🔵 SIDEBAR --}}
    <aside class="w-64 bg-slate-800 text-white flex flex-col shadow-lg">

        {{-- 🔥 LOGO --}}
        <div class="p-4 flex items-center gap-3 border-b border-slate-700">
            <img src="https://ems.nusav.id/assets/logo.png"
                 class="w-8 h-8 object-contain">
            <span class="text-lg font-bold tracking-wide">SAMS</span>
        </div>

        {{-- MENU --}}
        <nav class="flex-1 p-3 space-y-2 text-sm">

            {{-- DASHBOARD --}}
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-4 py-2 rounded transition
               {{ request()->is('dashboard') ? 'bg-red-400' : 'hover:bg-slate-700' }}">
                <i data-feather="home"></i>
                Dashboard
            </a>

            {{-- GRADES --}}
            <a href="{{ route('grades.index') }}"
               class="flex items-center gap-3 px-4 py-2 rounded transition
               {{ request()->is('grades*') ? 'bg-red-400' : 'hover:bg-slate-700' }}">
                <i data-feather="layers"></i>
                Grades
            </a>

            {{-- 🔥 ACCOUNT --}}
            <div>
                <button onclick="toggleAccountMenu(event)"
                    class="w-full flex justify-between items-center px-4 py-2 rounded transition
                    {{ request()->is('accounts/*') ? 'bg-red-400' : 'hover:bg-slate-700' }}">

                    <div class="flex items-center gap-3">
                        <i data-feather="users"></i>
                        <span>Account</span>
                    </div>

                    <span id="accountArrow"
                        class="transition-transform duration-200
                        {{ request()->is('accounts/*') ? 'rotate-180' : '' }}">
                        ▼
                    </span>
                </button>

                <div id="accountMenu"
                    class="pl-4 mt-2 space-y-1
                    {{ request()->is('accounts/*') ? '' : 'hidden' }}">

                    <a href="{{ route('accounts.chiefs') }}"
                       class="block px-4 py-2 rounded transition
                       {{ request()->is('accounts/chiefs') ? 'bg-red-400' : 'hover:bg-slate-700' }}">
                        Chief
                    </a>

                    <a href="{{ route('accounts.employees') }}"
                       class="block px-4 py-2 rounded transition
                       {{ request()->is('accounts/employees') ? 'bg-red-400' : 'hover:bg-slate-700' }}">
                        Employee
                    </a>
                </div>
            </div>

            {{-- 🔥 STASH --}}
            <div>
                <button onclick="toggleStashMenu(event)"
                    class="w-full flex justify-between items-center px-4 py-2 rounded transition
                    {{ request()->is('stash/*') ? 'bg-red-400' : 'hover:bg-slate-700' }}">

                    <div class="flex items-center gap-3">
                        <i data-feather="archive"></i>
                        <span>Stash</span>
                    </div>

                    <span id="stashArrow"
                        class="transition-transform duration-200
                        {{ request()->is('stash/*') ? 'rotate-180' : '' }}">
                        ▼
                    </span>
                </button>

                <div id="stashMenu"
                    class="pl-4 mt-2 space-y-1
                    {{ request()->is('stash/*') ? '' : 'hidden' }}">

                    <a href="{{ route('stash.deposit') }}"
                       class="block px-4 py-2 rounded transition
                       {{ request()->is('stash/deposit') ? 'bg-red-400' : 'hover:bg-slate-700' }}">
                        Deposit
                    </a>

                    <a href="{{ route('stash.withdraw') }}"
                       class="block px-4 py-2 rounded transition
                       {{ request()->is('stash/withdraw') ? 'bg-red-400' : 'hover:bg-slate-700' }}">
                        Withdraw
                    </a>
                </div>
            </div>

            {{-- SALARY --}}
            <a href="{{ route('salaries.index') }}"
               class="flex items-center gap-3 px-4 py-2 rounded transition
               {{ request()->is('salaries*') ? 'bg-red-400' : 'hover:bg-slate-700' }}">
                <i data-feather="dollar-sign"></i>
                Salary
            </a>

            {{-- REPORT --}}
            <a href="{{ route('reports.index') }}"
               class="flex items-center gap-3 px-4 py-2 rounded transition
               {{ request()->is('reports*') ? 'bg-red-400' : 'hover:bg-slate-700' }}">
                <i data-feather="file-text"></i>
                Document Report
            </a>

            {{-- PERMITS --}}
            <a href="{{ route('permits.index') }}"
               class="flex items-center gap-3 px-4 py-2 rounded transition
               {{ request()->is('permits*') ? 'bg-red-400' : 'hover:bg-slate-700' }}">
                <i data-feather="check-circle"></i>
                Permits
            </a>

            {{-- RESIGNATION --}}
            <a href="{{ route('resignations.index') }}"
               class="flex items-center gap-3 px-4 py-2 rounded transition
               {{ request()->is('resignations*') ? 'bg-red-400' : 'hover:bg-slate-700' }}">
                <i data-feather="log-out"></i>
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

            <div class="relative">
                <button onclick="toggleDropdown(event)"
                    class="flex items-center gap-3">

                    <span class="text-sm text-gray-600">
                        {{ auth()->user()->username ?? 'User' }}
                    </span>

                    <div class="w-8 h-8 bg-gray-300 rounded-full"></div>
                </button>

                <div id="dropdownMenu"
                    class="hidden absolute right-0 mt-2 w-40 bg-white rounded shadow border">

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="w-full text-left px-4 py-2 hover:bg-gray-100">
                            Logout
                        </button>
                    </form>

                </div>
            </div>
        </header>

        {{-- CONTENT --}}
        <main class="p-6 overflow-y-auto">

            @if(session('success'))
                <div class="mb-4 bg-green-100 text-green-700 p-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>

    </div>
</div>

{{-- SCRIPT --}}
<script>
function toggleDropdown(e) {
    e.stopPropagation();
    document.getElementById('dropdownMenu').classList.toggle('hidden');
}

function toggleAccountMenu(e) {
    e.stopPropagation();
    document.getElementById('accountMenu').classList.toggle('hidden');
    document.getElementById('accountArrow').classList.toggle('rotate-180');
}

function toggleStashMenu(e) {
    e.stopPropagation();
    document.getElementById('stashMenu').classList.toggle('hidden');
    document.getElementById('stashArrow').classList.toggle('rotate-180');
}

window.addEventListener('click', function(e) {
    if (!e.target.closest('button')) {
        document.getElementById('dropdownMenu')?.classList.add('hidden');
        document.getElementById('accountMenu')?.classList.add('hidden');
        document.getElementById('stashMenu')?.classList.add('hidden');
    }
});

// 🔥 AKTIFKAN ICON
feather.replace();
</script>

</body>
</html>
