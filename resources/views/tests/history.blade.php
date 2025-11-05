<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Test History') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($attempts->count() > 0)
                        <div class="relative overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">Test Name</th>
                                        <th scope="col" class="px-6 py-3">Score</th>
                                        <th scope="col" class="px-6 py-3">Completed At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($attempts as $attempt)
                                        <tr class="bg-white border-b">
                                            <td class="px-6 py-4">{{ $attempt->test->title }}</td>
                                            <td class="px-6 py-4">{{ $attempt->score }}</td>
                                            <td class="px-6 py-4">{{ $attempt->completed_at->format('Y-m-d H:i') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center text-gray-500">You haven't completed any tests yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>