{{-- resources/views/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UCC Reserve Booking Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-yellow-50 via-orange-50 to-amber-100 font-sans min-h-screen flex">

    {{-- Sidebar --}}
    <aside class="w-64 bg-amber-200 shadow-lg flex flex-col">
        <div class="p-6">
            <h2 class="text-2xl font-bold text-amber-900">UCC Booking</h2>
            <p class="text-gray-700 text-sm mt-1">Admin Dashboard</p>
        </div>

        <nav class="flex-1 mt-6 px-4 space-y-3">
            <a href="{{ route('dashboard') }}"
               class="block px-4 py-2 rounded-lg text-amber-900 font-medium hover:bg-amber-300 {{ request()->routeIs('dashboard') ? 'bg-amber-300' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('reservations') }}"
               class="block px-4 py-2 rounded-lg text-amber-900 font-medium hover:bg-amber-300 {{ request()->routeIs('reservations.*') ? 'bg-amber-300' : '' }}">
                Reservations
            </a>

            <a href="{{ route('rooms') }}"
               class="block px-4 py-2 rounded-lg text-amber-900 font-medium hover:bg-amber-300 {{ request()->routeIs('rooms.*') ? 'bg-amber-300' : '' }}">
                Rooms
            </a>

            <a href="{{ route('users') }}"
               class="block px-4 py-2 rounded-lg text-amber-900 font-medium hover:bg-amber-300 {{ request()->routeIs('users.*') ? 'bg-amber-300' : '' }}">
                Users
            </a>

            <a href="{{ route('settings') }}"
               class="block px-4 py-2 rounded-lg text-amber-900 font-medium hover:bg-amber-300 {{ request()->routeIs('settings') ? 'bg-amber-300' : '' }}">
                Settings
            </a>
        </nav>

        <div class="p-6 border-t border-amber-300">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full px-4 py-2 bg-amber-300 text-amber-900 font-semibold rounded-lg hover:bg-amber-400 transition">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="flex-1 p-8">

        {{-- Header --}}
        <header class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-amber-900">Dashboard</h1>

            <div class="flex items-center space-x-4">
                <span class="text-gray-700 font-semibold">
                    {{ auth()->user()->name ?? 'Guest' }}
                </span>

                @if (auth()->check() && Laravel\Jetstream\Jetstream::managesProfilePhotos())
                    <img src="{{ auth()->user()->profile_photo_url }}"
                         alt="Profile"
                         class="w-10 h-10 rounded-full">
                @else
                    <img src="https://via.placeholder.com/40"
                         alt="Profile"
                         class="w-10 h-10 rounded-full">
                @endif
            </div>
        </header>

        {{-- Stats Cards --}}
        <section class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-amber-200 p-6 rounded-xl shadow text-center">
                <h2 class="text-xl font-semibold text-amber-900">Total Reservations</h2>
                <p class="text-3xl font-bold text-amber-800 mt-2">
                    {{ $totalReservations ?? 0 }}
                </p>
            </div>

            <div class="bg-amber-200 p-6 rounded-xl shadow text-center">
                <h2 class="text-xl font-semibold text-amber-900">Available Rooms</h2>
                <p class="text-3xl font-bold text-amber-800 mt-2">
                    {{ $availableRooms ?? 0 }}
                </p>
            </div>

            <div class="bg-amber-200 p-6 rounded-xl shadow text-center">
                <h2 class="text-xl font-semibold text-amber-900">Users</h2>
                <p class="text-3xl font-bold text-amber-800 mt-2">
                    {{ $totalUsers ?? 0 }}
                </p>
            </div>

            <div class="bg-amber-200 p-6 rounded-xl shadow text-center">
                <h2 class="text-xl font-semibold text-amber-900">Pending Requests</h2>
                <p class="text-3xl font-bold text-amber-800 mt-2">
                    {{ $pendingReservations ?? 0 }}
                </p>
            </div>
        </section>

        {{-- Reservations Table --}}
        <section class="overflow-x-auto bg-white/50 backdrop-blur-md rounded-xl shadow p-6">
            <h2 class="text-2xl font-semibold text-amber-900 mb-4">
               <h2 class="text-lg font-semibold text-amber-900 mb-4">
  


