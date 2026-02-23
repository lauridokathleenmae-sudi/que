<script src="https://cdn.tailwindcss.com"></script>
<div class="min-h-screen flex items-center justify-center bg-emerald-50">
    <div class="max-w-md w-full bg-white p-10 rounded-2xl shadow-xl border-t-8 border-emerald-500">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-emerald-900">UCC Booking</h1>
            <p class="text-emerald-600">Facility & Resource Management</p>
        </div>

        <form action="{{ route('login') }}" method="POST">
            @csrf <!-- Important for Laravel POST -->

            <div class="mb-5">
                <label class="block text-sm font-semibold text-emerald-800 mb-2">Email</label>
                <input type="email" name="email" placeholder="Enter your email"
                       class="w-full px-4 py-3 rounded-lg border border-emerald-200 focus:ring-2 focus:ring-emerald-400 outline-none transition" required>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-emerald-800 mb-2">Password</label>
                <input type="password" name="password" placeholder="••••••••"
                       class="w-full px-4 py-3 rounded-lg border border-emerald-200 focus:ring-2 focus:ring-emerald-400 outline-none transition" required>
            </div>

            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-lg transition-all shadow-lg transform hover:scale-[1.02]">
                Sign In
            </button>
        </form>
    </div>
</div>
