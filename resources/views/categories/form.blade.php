<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center bg-white shadow-md px-6 py-4 rounded-lg">
            <h2 class="font-bold text-2xl text-gray-800">
                {{ isset($category) ? __('Edit Category') : __('Create Category') }}
            </h2>

            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}"
                   class="font-bold text-lg text-white bg-gradient-to-r from-[#c21108] to-[#000308] px-4 py-2 rounded-md shadow-md hover:from-[#000308] hover:to-[#c21108] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#c21108] transition">
                    {{ __('Dashboard') }}
                </a>
                <a href="{{ route('categories.index') }}"
                   class="font-bold text-lg text-white bg-gradient-to-r from-gray-700 to-gray-900 px-4 py-2 rounded-md shadow-md hover:from-gray-900 hover:to-gray-700 transition">
                    {{ __('Back to List') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="mt-10 md:px-32">
        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3">
                <b>{{ __('Please fix the following:') }}</b>
                <ul class="list-disc ml-5 mt-2">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white shadow-md rounded-lg p-6">
            @php
                $isEdit = isset($category);
                $action = $isEdit ? route('categories.update', $category) : route('categories.store');
            @endphp

            <form method="POST" action="{{ $action }}">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Name --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                        <input type="text" id="name" name="name" required
                               value="{{ old('name', isset($category) ? $category->name : '') }}"
                               class="w-full rounded-lg border-gray-300 focus:border-[#c21108] focus:ring-[#c21108]">
                    </div>

                    {{-- Slug --}}
                    {{-- <div>
                        <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                        <input type="text" id="slug" name="slug" required
                               value="{{ old('slug', isset($category) ? $category->slug: '') }}"
                               class="w-full rounded-lg border-gray-300 focus:border-[#c21108] focus:ring-[#c21108]">
                        <p class="mt-1 text-xs text-gray-500">Auto-generated from name, you can tweak.</p>
                    </div> --}}

                    {{-- Description --}}
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea id="description" name="description" rows="5"
                                  class="w-full rounded-lg border-gray-300 focus:border-[#c21108] focus:ring-[#c21108]">{{ old('description', isset($category) ? $category->description : '') }}</textarea>
                    </div>
                </div>

                <div class="mt-6 flex items-center gap-3">
                    <button type="submit"
                            class="px-6 py-2 rounded-md text-white bg-gradient-to-r from-[#c21108] to-[#000308] hover:from-[#000308] hover:to-[#c21108] shadow">
                        {{ $isEdit ? 'Update Category' : 'Create Category' }}
                    </button>

                    <a href="{{ route('categories.index') }}"
                       class="px-6 py-2 rounded-md bg-gray-200 text-gray-800 hover:bg-gray-300">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Slug auto-fill from name --}}
    <script>
        (function () {
            const name = document.getElementById('name');
            const slug = document.getElementById('slug');
            if (!name || !slug) return;

            function toSlug(text) {
                return text
                    .toLowerCase()
                    .normalize('NFD').replace(/[\u0300-\u036f]/g, '') // remove accents
                    .replace(/[^a-z0-9\s-]/g, '')                     // remove invalid
                    .trim()
                    .replace(/\s+/g, '-')                             // spaces -> dashes
                    .replace(/-+/g, '-');                              // collapse dashes
            }

            // Only auto-fill if user hasn't manually changed slug
            let userEdited = false;
            slug.addEventListener('input', () => userEdited = true);
            name.addEventListener('input', () => {
                if (!userEdited) slug.value = toSlug(name.value);
            });
        })();
    </script>
</x-app-layout>
