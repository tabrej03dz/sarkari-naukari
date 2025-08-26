{{-- resources/views/results/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center bg-white shadow-md px-6 py-4 rounded-lg">
            <h2 class="font-bold text-2xl text-gray-800">
                {{ __('Results') }}
            </h2>

            <a href="{{ route('results.create') }}"
               class="font-bold text-white bg-gradient-to-r from-[#c21108] to-[#000308] px-4 py-2 rounded-md shadow-md inline-block hover:from-[#000308] hover:to-[#c21108] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#c21108] transition duration-300 ease-in-out">
                + Add Result
            </a>
        </div>
    </x-slot>

    <div class="mt-10 md:px-32">
        <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center my-12">📊 All Results</h3>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded-lg shadow-md">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="py-2 px-4 text-left">#</th>
                        <th class="py-2 px-4 text-left">Job Title</th>
                        <th class="py-2 px-4 text-left">Result Title</th>
                        <th class="py-2 px-4 text-left">Date</th>
                        <th class="py-2 px-4 text-left">PDF</th>
                        <th class="py-2 px-4 text-left">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($results as $result)
                        <tr class="border-b">
                            <td class="py-2 px-4">{{ $loop->iteration }}</td>
                            <td class="py-2 px-4">{{ $result->job->title }}</td>
                            <td class="py-2 px-4">{{ $result->title }}</td>
                            <td class="py-2 px-4">{{ $result->result_date->format('d-m-Y') }}</td>
                            <td class="py-2 px-4">
                                <a class="text-blue-600 underline" href="{{ $result->pdf_link }}" target="_blank">View</a>
                            </td>
                            <td class="py-2 px-4">
                                <a href="{{ route('results.edit', $result->id) }}"
                                   class="text-indigo-600 hover:underline mr-3">Edit</a>

                                <form action="{{ route('results.destroy', $result->id) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Are you sure you want to delete this result?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-gray-600">No results found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
