{{-- resources/views/latest_jobs/index.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center bg-white shadow-md px-6 py-4 rounded-lg">
            <h2 class="font-bold text-2xl text-gray-800">Latest Jobs</h2>

        </div>
    </x-slot>

    <div class="mt-10 md:px-32">
        <div class="flex justify-between mb-4">
            <h3 class="text-2xl font-bold text-gray-800">Latest Jobs List</h3>
            <a href="{{ route('latest_jobs.create') }}"
               class="text-white bg-gradient-to-r from-[#c21108] to-[#000308] px-4 py-2 rounded-md shadow-md hover:from-[#000308] hover:to-[#c21108]">
                + Add New
            </a>
        </div>

        <div class="overflow-x-auto bg-white rounded-lg shadow-md">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2">#</th>
                    <th class="px-4 py-2">Category</th>
                    <th class="px-4 py-2">Title</th>
                    <th class="px-4 py-2">Slug</th>
                    <th class="px-4 py-2">Short Description</th>
                    <th class="px-4 py-2">Full Description</th>
                    <th class="px-4 py-2">Start Date</th>
                    <th class="px-4 py-2">End Date</th>
                    <th class="px-4 py-2">Exam Date</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2 text-right">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($latestJobs as $job)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2">{{ $job->category->name ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $job->title }}</td>
                        <td class="px-4 py-2">{{ $job->slug }}</td>
                        <td class="px-4 py-2">{{ Str::limit($job->short_desc, 40) }}</td>
                        <td class="px-4 py-2">{{ Str::limit($job->full_desc, 40) }}</td>
                        <td class="px-4 py-2">{{ $job->start_date }}</td>
                        <td class="px-4 py-2">{{ $job->end_date }}</td>
                        <td class="px-4 py-2">{{ $job->exam_date }}</td>
                        <td class="px-4 py-2">{{ ucfirst($job->status) }}</td>
                        <td class="px-4 py-2 text-right">
                            {{-- <a href="{{ route('latest_jobs.show', $job->id) }}" class="text-indigo-600 text-xs">View</a> --}}
                            <a href="{{ route('latest_jobs.edit', $job->id) }}"  class="text-blue-600 text-xs ml-2">Edit</a>
                            <form action="{{ route('latest_jobs.destroy', $job->id) }}" method="POST" class="inline-block ml-2">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Are you sure?')" class="text-red-600 text-xs">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="px-4 py-4 text-center">No jobs found</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $latestJobs->links() }}
        </div>
    </div>
</x-app-layout>
