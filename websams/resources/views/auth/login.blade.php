<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | SAMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="h-screen bg-gray-100">

<div class="flex h-full">

    {{-- LEFT SIDE --}}
    <div class="w-full md:w-1/2 bg-white flex flex-col justify-center items-center px-6 md:px-10">

        {{-- LOGO --}}
        <img src="https://ems.nusav.id/assets/logo.png" class="w-32 md:w-40 mb-4">

        <h2 class="text-xl md:text-2xl font-semibold">Nusa V</h2>
        <p class="text-gray-500 mb-6">SAMS</p>

        {{-- FORM --}}
        <form method="POST" action="#" class="w-full max-w-md">
            @csrf

            {{-- Username --}}
            <div class="mb-4">
                <label class="block mb-1 text-sm">Username</label>
                <input type="text"
                       name="username"
                       required
                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-400">
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label class="block mb-1 text-sm">Password</label>

                <div class="relative">
                    <input id="password"
                           type="password"
                           name="password"
                           required
                           class="w-full border rounded-lg px-3 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-red-400">

                    {{-- ICON --}}
                    <button type="button"
                            onclick="togglePassword()"
                            class="absolute right-3 top-2.5 text-gray-500">

                        {{-- Eye Icon --}}
                        <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>

                        {{-- Eye Off --}}
                        <svg id="eyeClose" xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.956 9.956 0 012.042-3.368M6.223 6.223A9.956 9.956 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.956 9.956 0 01-4.132 5.411M15 12a3 3 0 00-3-3m0 0a3 3 0 00-3 3m3-3v3m0 0l3 3m-3-3l-3 3" />
                        </svg>

                    </button>
                </div>
            </div>

            {{-- Remember --}}
            <div class="flex items-center mb-4">
                <input type="checkbox" class="mr-2">
                <span class="text-sm">Remember me</span>
            </div>

            {{-- Button --}}
            <button type="submit"
                    class="w-full bg-red-400 hover:bg-red-500 text-white py-2 rounded-lg transition">
                Sign in
            </button>

        </form>
    </div>

    {{-- RIGHT SIDE (HIDDEN ON MOBILE) --}}
    <div class="hidden md:flex md:w-1/2 bg-gray-300 items-center justify-center">
        <p class="text-gray-600">Image Placeholder</p>
    </div>

</div>

{{-- SCRIPT --}}
<script>
function togglePassword() {
    const password = document.getElementById("password");
    const eyeOpen = document.getElementById("eyeOpen");
    const eyeClose = document.getElementById("eyeClose");

    if (password.type === "password") {
        password.type = "text";
        eyeOpen.classList.add("hidden");
        eyeClose.classList.remove("hidden");
    } else {
        password.type = "password";
        eyeOpen.classList.remove("hidden");
        eyeClose.classList.add("hidden");
    }
}
</script>

</body>
</html>
