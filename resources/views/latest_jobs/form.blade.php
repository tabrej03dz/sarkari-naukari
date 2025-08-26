@php
    $isEdit = isset($job) && $job->id;
    $formAction = $isEdit
        ? route('latest_jobs.update', $job->id)
        : route('latest_jobs.store');
    $formMethod = 'POST';
    $pageTitle = $isEdit ? 'Edit Job' : 'Add New Job';
    $buttonText = $isEdit ? 'Update' : 'Save';
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center bg-white shadow-md px-6 py-4 rounded-lg">
            <h2 class="font-bold text-2xl text-gray-800">{{ $pageTitle }}</h2>

            <a href="{{ route('latest_jobs.index') }}"
               class="font-bold text-2xl text-white bg-gradient-to-r from-[#c21108] to-[#000308] px-4 py-2 rounded-md shadow-md hover:from-[#000308] hover:to-[#c21108]">
                Back
            </a>
        </div>
    </x-slot>

    <div class="mt-10 md:px-32">

        @if ($errors->any())
            <div class="mb-5 p-3 bg-red-100 text-red-700 rounded-md">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ $formAction }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Category</label>
                <select name="category_id" class="w-full border-gray-300 rounded-md">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $job->category_id ?? '') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Title</label>
                <input type="text" name="title" class="w-full border-gray-300 rounded-md"
                       value="{{ old('title', $job->title ?? '') }}">
            </div>

            {{-- <div class="mb-4">
                <label class="block text-gray-700 mb-1">Slug</label>
                <input type="text" name="slug" class="w-full border-gray-300 rounded-md"
                       value="{{ old('slug', $job->slug ?? '') }}">
            </div> --}}

            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Short Description</label>
                <textarea name="short_desc" rows="3" class="w-full border-gray-300 rounded-md">{{ old('short_desc', $job->short_desc ?? '') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Full Description</label>
                <textarea name="full_desc" rows="4" class="w-full border-gray-300 rounded-md">{{ old('full_desc', $job->full_desc ?? '') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Start Date</label>
                <input type="date" name="start_date" class="w-full border-gray-300 rounded-md"
                       value="{{ old('start_date', $job->start_date ?? '') }}">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-1">End Date</label>
                <input type="date" name="end_date" class="w-full border-gray-300 rounded-md"
                       value="{{ old('end_date', $job->end_date ?? '') }}">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Exam Date</label>
                <input type="date" name="exam_date" class="w-full border-gray-300 rounded-md"
                       value="{{ old('exam_date', $job->exam_date ?? '') }}">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full border-gray-300 rounded-md">
                    <option value="open"  {{ old('status', $job->status ?? '') == 'open' ? 'selected' : '' }}>Open</option>
                    <option value="closed" {{ old('status', $job->status ?? '') == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>

            <button class="bg-gradient-to-r from-[#c21108] to-[#000308] text-white px-4 py-2 rounded-md shadow-md hover:from-[#000308] hover:to-[#c21108]">
                {{ $buttonText }}
            </button>
        </form>
    </div>
</x-app-layout>
