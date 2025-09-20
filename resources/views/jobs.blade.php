<x-layout>
    <x-slot:heading>
        Jobs Page
    </x-slot:heading>

    <div class="mt-6 px-4">
        <h2 class="text-xl font-bold mb-4">Available Jobs</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($jobs as $job)
                <div class="bg-white p-4 rounded shadow hover:shadow-lg transition">
                    <h3 class="text-lg font-semibold text-blue-700">{{ $job['title'] }}</h3>
                    <p class="text-gray-700 mt-2">{{ $job['description'] }}</p>
                    <a href="/jobs/{{ $job['id'] }}" class="mt-2 inline-block bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-500">
                        View Details
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</x-layout>
