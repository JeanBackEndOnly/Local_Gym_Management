<x-layouts::app title="Dashboard">
    <div class="p-6">
        <h1 class="text-2xl font-bold">Welcome, {{ auth()->user()->username }}</h1>
        <p class="mb-4">Role: {{ auth()->user()->user_role }}</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="rounded bg-gray-800 px-4 py-2 text-white">Log out</button>
        </form>
    </div>
</x-layouts::app>