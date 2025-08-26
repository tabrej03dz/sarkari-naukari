<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center bg-white shadow-md px-6 py-4 rounded-lg">
            <h2 class="font-bold text-2xl text-gray-800">
                {{ __('Edit Admit Card') }}
            </h2>
            <a href="{{ route('admit_cards.index') }}"
               class="font-bold text-white bg-gradient-to-r from-[#c21108] to-[#000308] px-4 py-2 rounded-md shadow-md inline-block hover:from-[#000308] hover:to-[#c21108] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#c21108] transition duration-300 ease-in-out">
                Back
            </a>
        </div>
    </x-slot>

    <div class="mt-10 md:px-32">
        <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center my-12">✏️ Edit Admit Card</h3>

        <form action="{{ isset($admitCard) ? route('admit_cards.update', $admitCard->id) : route('admit_cards.store') }}" method="POST"
              class="max-w-xl mx-auto bg-white shadow-md rounded-xl p-6">
            @csrf


            {{-- Latest Job --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Latest Job</label>
                <select name="latest_job_id" class="w-full rounded-lg border-gray-300">
                    <option value="">-- Select Job --</option>
                    @foreach($latestJobs as $job)
                        <option value="{{ $job->id }}"
                            {{ old('latest_job_id', $admitCard->latest_job_id ?? '') == $job->id ? 'selected' : '' }}>
                            {{ $job->title }}
                        </option>
                    @endforeach
                </select>
                @error('latest_job_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Title --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                <input type="text" name="title"
                       value="{{ old('title', $admitCard->title ?? '') }}"
                       class="w-full rounded-lg border-gray-300">
                @error('title')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Release Date --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Release Date</label>
                <input type="date" name="release_date"
                       value="{{ old('release_date', isset($admitCard->release_date) ? $admitCard->release_date->format('Y-m-d') : '') }}"
                       class="w-full rounded-lg border-gray-300">
                @error('release_date')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Download Link --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Download Link</label>
                <input type="text" name="download_link"
                       value="{{ old('download_link', $admitCard->download_link ?? '') }}"
                       class="w-full rounded-lg border-gray-300">
                @error('download_link')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="font-bold text-white bg-gradient-to-r from-[#c21108] to-[#000308] px-4 py-2 rounded-md shadow-md hover:from-[#000308] hover:to-[#c21108] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#c21108] transition duration-300 ease-in-out">
                {{ isset($admitCard) ? 'Update' : 'Save' }}
            </button>
        </form>
    </div>
</x-app-layout>
