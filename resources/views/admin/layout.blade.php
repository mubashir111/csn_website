<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSN Admin</title>
    @vite('resources/css/app.css')
    <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body class="bg-gray-50 font-sans">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div class="w-64 bg-[#10103E] text-white flex flex-col">
            <div class="p-6 text-2xl font-bold border-b border-gray-700">CSN Admin</div>
            <nav class="flex-1 p-4">
                <a href="{{ route('admin.insights.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-[#1739E5] {{ request()->routeIs('admin.insights.*') ? 'bg-[#1739E5]' : '' }}">
                    Insights
                </a>
                <a href="{{ route('admin.interests.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-[#1739E5] {{ request()->routeIs('admin.interests.*') ? 'bg-[#1739E5]' : '' }}">
                    Interests
                </a>
                <a href="{{ route('admin.quotes.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-[#1739E5] {{ request()->routeIs('admin.quotes.*') ? 'bg-[#1739E5]' : '' }}">
                    Quotes Requests
                </a>
                <!-- Add other links here if needed -->
            </nav>
            <div class="p-4 border-t border-gray-700">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left py-2.5 px-4 rounded hover:bg-red-600 transition">Logout</button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white shadow p-4">
                <h1 class="text-xl font-bold text-gray-800">Dashboard</h1>
            </header>
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
