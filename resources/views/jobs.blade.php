<x-layout>
    <x-slot:heading>
        Jobs Page
    </x-slot:heading>

    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @foreach ($jobs as $job)
            <a href="/jobs/{{ $job->id }}" class="block bg-white shadow-md rounded-lg p-6 hover:shadow-xl transition">
                <h2 class="text-xl font-bold text-blue-700">{{ $job->title }}</h2>
                <p class="mt-2 text-gray-700">Pays {{ $job->salary }} per year</p>
                <p class="mt-1 text-gray-500 text-sm">Employer: {{ $job->employer->name }}</p>
            </a>
        @endforeach
    </div>
</x-layout>
