<x-layout heading="Edit Job: {{ $job->title }}">
    <div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow-md mt-10">
        <h2 class="text-2xl font-bold mb-6 text-gray-900">Edit Job</h2>
        
        <form method="POST" action="/jobs/{{ $job->id }}" class="space-y-6">
            @csrf
            @method('PATCH')

            <!-- Job Title -->
            <div>
                <label for="title" class="block text-sm font-medium leading-6 text-gray-900">Job Title</label>
                <div class="mt-2">
                    <input 
                        type="text" 
                        name="title" 
                        id="title" 
                        value="{{ $job->title }}" 
                        required
                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-laravel sm:text-sm sm:leading-6"
                        placeholder="e.g. Senior Developer"
                    >
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Salary -->
            <div>
                <label for="salary" class="block text-sm font-medium leading-6 text-gray-900">Salary</label>
                <div class="mt-2">
                    <input 
                        type="text" 
                        name="salary" 
                        id="salary" 
                        value="{{ $job->salary }}" 
                        required
                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-laravel sm:text-sm sm:leading-6"
                        placeholder="e.g. $50,000"
                    >
                    @error('salary')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-x-6 pt-4">
                <a href="/jobs/{{ $job->id }}" class="text-sm font-semibold leading-6 text-gray-900">Cancel</a>
                <button 
                    type="submit" 
                    class="rounded-md bg-laravel px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-colors"
                >
                    Update Job
                </button>
            </div>
        </form>
    </div>
</x-layout>