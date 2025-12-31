<x-layout heading="Delete Job: {{ $job->title }}">
    <div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow-md mt-10 border border-red-100">
        <h2 class="text-2xl font-bold mb-4 text-red-600">Delete Job</h2>
        
        <p class="mb-6 text-gray-700">
            Are you sure you want to delete the job listing for <strong class="text-gray-900">{{ $job->title }}</strong>?
            <br>
            <span class="text-sm text-gray-500">This action cannot be undone.</span>
        </p>

        <form method="POST" action="/jobs/{{ $job->id }}" class="flex items-center justify-end gap-x-6">
            @csrf
            @method('DELETE')

            <a href="/jobs/{{ $job->id }}" class="text-sm font-semibold leading-6 text-gray-900 hover:underline">Cancel</a>
            <button 
                type="submit" 
                class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600 transition-colors"
                id="delete-job-button"
            >
                Yes, Delete Job
            </button>
        </form>
    </div>
</x-layout>