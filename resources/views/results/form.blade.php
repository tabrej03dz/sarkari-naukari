<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center bg-white shadow-md px-6 py-4 rounded-lg">
            <h2 class="font-bold text-2xl text-gray-800">
                {{ __('Edit Result') }}
            </h2>
            <a href="{{ route('results.index') }}"
               class="font-bold text-white bg-gradient-to-r from-[#c21108] to-[#000308] px-4 py-2 rounded-md shadow-md inline-block hover:from-[#000308] hover:to-[#c21108] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#c21108] transition duration-300 ease-in-out">
                Back
            </a>
        </div>
    </x-slot>

    <div class="mt-10 md:px-32">
        <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center my-12">✏️ Edit Result</h3>

        <form action="{{ isset($result) ? route('results.update', $result->id) : route('results.store') }}" method="POST"
              class="max-w-xl mx-auto bg-white shadow-md rounded-xl p-6">
            @csrf

            {{-- Latest Job --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Latest Job</label>
                <select name="latest_job_id" class="w-full rounded-lg border-gray-300">
                    <option value="">-- Select Job --</option>
                    @foreach($latestJobs as $job)
                        <option value="{{ $job->id }}"
                                {{ old('latest_job_id', $result->latest_job_id ?? '') == $job->id ? 'selected' : '' }}>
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
                       value="{{ old('title', $result->title ?? '') }}"
                       class="w-full rounded-lg border-gray-300">
                @error('title')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Result Date --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Result Date</label>
                <input type="date" name="result_date"
                       value="{{ old('result_date', isset($result->result_date) ? $result->result_date->format('Y-m-d') : '') }}"
                       class="w-full rounded-lg border-gray-300">
                @error('result_date')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- PDF Link --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">PDF Link</label>
                <input type="text" name="pdf_link"
                       value="{{ old('pdf_link', $result->pdf_link ?? '') }}"
                       class="w-full rounded-lg border-gray-300">
                @error('pdf_link')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="4"
                          class="w-full rounded-lg border-gray-300">{{ old('description', $result->description ?? '') }}</textarea>
                @error('description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="font-bold text-white bg-gradient-to-r from-[#c21108] to-[#000308] px-4 py-2 rounded-md shadow-md hover:from-[#000308] hover:to-[#c21108] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#c21108] transition duration-300 ease-in-out">
                {{ isset($result) ? 'Update' : 'Save' }}
            </button>
        </form>
    </div>
</x-app-layout>
