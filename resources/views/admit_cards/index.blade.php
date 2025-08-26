{{-- resources/views/admit_cards/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center bg-white shadow-md px-6 py-4 rounded-lg">
            <h2 class="font-bold text-2xl text-gray-800">
                {{ __('Admit Cards') }}
            </h2>

            <a href="{{ route('admit_cards.create') }}"
               class="font-bold text-white bg-gradient-to-r from-[#c21108] to-[#000308] px-4 py-2 rounded-md shadow-md inline-block hover:from-[#000308] hover:to-[#c21108] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#c21108] transition duration-300 ease-in-out">
                + Add Admit Card
            </a>
        </div>
    </x-slot>

    <div class="mt-10 md:px-32">
        <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center my-12">📄 All Admit Cards</h3>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded-lg shadow-md">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="py-2 px-4 text-left">#</th>
                        <th class="py-2 px-4 text-left">Job Title</th>
                        <th class="py-2 px-4 text-left">Admit Card Title</th>
                        <th class="py-2 px-4 text-left">Release Date</th>
                        <th class="py-2 px-4 text-left">Download</th>
                        <th class="py-2 px-4 text-left">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($admitCards as $admitCard)
                        <tr class="border-b">
                            <td class="py-2 px-4">{{ $loop->iteration }}</td>
                            <td class="py-2 px-4">{{ $admitCard->latestJob->title }}</td>
                            <td class="py-2 px-4">{{ $admitCard->title }}</td>
                            <td class="py-2 px-4">{{ \Carbon\Carbon::parse($admitCard->release_date)->format('d-m-Y') }}</td>
                            <td class="py-2 px-4">
                                <a class="text-blue-600 underline" href="{{ $admitCard->download_link }}" target="_blank">View</a>
                            </td>
                            <td class="py-2 px-4">
                                <a href="{{ route('admit_cards.edit', $admitCard->id) }}"
                                   class="text-indigo-600 hover:underline mr-3">Edit</a>

                                <form action="{{ route('admit_cards.destroy', $admitCard->id) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Are you sure you want to delete this admit card?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-gray-600">No admit cards found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
