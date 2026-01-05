<x-layout heading="Job Detail">
    <div class="max-w-4xl mx-auto py-12 px-6">
        <div class="mb-8">
            <a href="{{ url('/jobs') }}" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-laravel transition">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Back to all jobs
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
            <div class="bg-gradient-to-r from-blue-600 to-laravel px-10 py-12 text-white">
                <div class="flex flex-col md:flex-row md:items-center justify-between mb-6">
                    <div class="flex items-center space-x-2 text-blue-100 text-sm font-bold uppercase tracking-widest">
                        <span>Listing #{{ $job->id }}</span>
                        <span>•</span>
                        <span>Full-time</span>
                    </div>

                    <div class="flex space-x-3 mt-4 md:mt-0">
                        @can('edit', $job)
                         <a href="/jobs/{{ $job->id }}/edit" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg text-sm font-bold transition backdrop-blur-sm">Edit Job</a>
                        @endcan
                         <a href="/jobs/{{ $job->id }}/delete" class="bg-red-500/80 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-bold transition backdrop-blur-sm shadow-sm">Delete</a>
                    </div>
                </div>
                <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-6">
                    {{ $job->title }}
                </h1>
                <div class="flex flex-wrap gap-4">
                    <div class="bg-white/10 backdrop-blur-md px-4 py-2 rounded-xl flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-bold">{{ $job->salary }}</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md px-4 py-2 rounded-xl flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span class="font-bold">Remote</span>
                    </div>
                </div>
            </div>

            <div class="p-10 space-y-10">
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Job Description</h2>
                    <p class="text-gray-600 leading-relaxed text-lg">
                        This is where a detailed description would go. Since we're learning Laravel, imagine a beautiful piece of content here! This position pays <strong class="text-gray-900">{{ $job->salary }}</strong> per year and offers an incredible opportunity to work with cutting-edge technologies.
                    </p>
                </section>

                <div class="border-t border-gray-100 pt-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <p class="text-sm text-gray-500">Interested in this position?</p>
                        <p class="text-gray-900 font-bold">Apply today and join our growing team!</p>
                    </div>
                    <button class="bg-laravel hover:bg-blue-700 text-white font-bold py-4 px-10 rounded-2xl shadow-lg shadow-blue-200 transition transform active:scale-95 text-lg">
                        Apply Now
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-layout>