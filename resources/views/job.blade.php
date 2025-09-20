<x-layout>
    <x-slot:heading>
        {{ $job['title'] }}
    </x-slot:heading>

    <div class="mt-6 px-4 text-center">
        <h2 class="text-xl font-semibold text-blue-700">{{ $job['title'] }}</h2>
        <p class="text-gray-800 mt-2">{{ $job['description'] }}</p>

        <a href="/jobs" class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-500">
            Back to Jobs
        </a>
    </div>
</x-layout>
