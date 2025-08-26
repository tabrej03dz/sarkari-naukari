<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center bg-white shadow-md px-6 py-4 rounded-lg">
            <h2 class="font-bold text-2xl text-gray-800">
                {{ __('Categories') }}
            </h2>

            <div class="flex items-center gap-3">
                <a href="{{ route('categories.create') }}"
                   class="font-bold text-lg text-white bg-gradient-to-r from-[#0ea5e9] to-[#0369a1] px-4 py-2 rounded-md shadow-md hover:from-[#0369a1] hover:to-[#0ea5e9] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#0ea5e9] transition">
                    + {{ __('New Category') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="mt-10 md:px-32">
        @if (session('success'))
            <div class="mb-6 rounded-lg bg-green-50 border border-green-200 text-green-800 px-4 py-3">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            @if($categories->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Slug</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach ($categories as $cat)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $loop->iteration + ($categories->currentPage()-1)*$categories->perPage() }}</td>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $cat->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ $cat->slug }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ \Illuminate\Support\Str::limit($cat->description, 80) }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-right">
                                        <a href="{{ route('categories.edit', $cat) }}"
                                           class="inline-block mr-2 px-3 py-1 rounded-md bg-blue-600 text-white hover:bg-blue-700">
                                           Edit
                                        </a>

                                        <form action="{{ route('categories.destroy', $cat) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Delete this category?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1 rounded-md bg-red-600 text-white hover:bg-red-700">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4">
                    {{ $categories->links() }}
                </div>
            @else
                <div class="p-8 text-center text-gray-600">
                    No categories yet.
                    <a href="{{ route('categories.create') }}" class="text-blue-600 hover:underline">Create one</a>.
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
