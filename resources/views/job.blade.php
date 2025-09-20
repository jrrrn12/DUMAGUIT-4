<x-layout>
    <x-slot:heading>
        Job Details
    </x-slot:heading>

    <h2 class="font-bold text-xl mt-4">{{ $job['title'] }}</h2>
    <p class="mt-2">
        This job pays {{ $job['salary'] }} per year.
    </p>
</x-layout>
