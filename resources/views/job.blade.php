<x-layout>
    <x-slot:heading>
        Job Details
    </x-slot:heading>

    <div class="border border-gray-300 rounded-lg p-6 bg-white shadow max-w-xl mx-auto">
        <div class="font-bold text-blue-600">{{ $job->employer->name }}</div>
        <h2 class="text-xl font-bold mt-2">{{ $job->title }}</h2>
        <p class="mt-1">Salary: {{ $job->salary }}</p>

        <div class="mt-3">
            <strong>Tags:</strong>
            @foreach($job->tags as $tag)
            <span class="bg-gray-200 text-gray-700 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded-full">{{ $tag->name }}</span>
            @endforeach
        </div>

        <div class="mt-4">
            <a href="/jobs" class="text-blue-500 hover:underline">Back to Jobs</a>
        </div>
    </div>
</x-layout>
