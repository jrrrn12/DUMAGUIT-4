<x-layout>
    <x-slot:heading>
        Job Detail
    </x-slot:heading>

    <div class="bg-white shadow-md rounded-lg p-6 max-w-md mx-auto mt-6">
        <h2 class="text-2xl font-bold text-blue-700">{{ $job->title }}</h2>
        <p class="mt-2 text-gray-700">This job pays {{ $job->salary }} per year.</p>
        <p class="mt-1 text-gray-500">Employer: {{ $job->employer->name }}</p>
    </div>
</x-layout>
