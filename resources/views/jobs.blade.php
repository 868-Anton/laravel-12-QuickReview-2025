<x-layout heading="Jobs Listing">
    <div class="space-y-10">
        <section class="text-center pt-6 pb-8 relative">
             <h1 class="text-4xl font-bold tracking-tight text-gray-900 sm:text-6xl">Available Positions</h1>
             <p class="mt-6 text-lg leading-8 text-gray-600">Find your dream job from our curated list of opportunities.</p>

             <div class="absolute top-0 right-0 mt-6 mr-6">
                 <a href="/jobs/create" class="rounded-md bg-laravel px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-laravel transition-colors">Create Job</a>
             </div>
        </section>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($jobs as $job)
                <div class="group relative flex flex-col bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                    <div class="absolute top-0 right-0 p-4">
                         <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">
                           New
                         </span>
                    </div>
                    
                    <div class="p-8">
                        <div class="mb-4">
                            <p class="text-sm font-bold text-laravel uppercase tracking-widest">Listing #{{ $job->id }}</p>
                            <h3 class="mt-2 text-2xl font-bold text-gray-900 group-hover:text-laravel transition-colors">
                                <a href="/jobs/{{ $job->id }}">{{ $job->title }}</a>
                            </h3>
                        </div>

                        <div class="flex items-center text-gray-500 text-sm space-x-4">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $job->salary }}
                            </span>
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                Remote
                            </span>
                        </div>
                    </div>

                    <div class="mt-auto px-8 py-4 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                        <span class="text-xs text-gray-400 font-medium">Posted {{ $job->created_at->diffForHumans() }}</span>
                        
                        <div class="flex items-center space-x-3">
                             @can('edit', $job)
                              <a href="/jobs/{{ $job->id }}/edit" class="text-xs font-semibold text-gray-600 hover:text-laravel transition">Edit</a>
                             @endcan
                             <a href="/jobs/{{ $job->id }}/delete" class="text-xs font-semibold text-red-500 hover:text-red-700 transition">Delete</a>
                             <a href="/jobs/{{ $job->id }}" class="text-laravel font-bold text-sm inline-flex items-center group-hover:translate-x-1 transition-transform ml-2">
                                Details
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-10 flex justify-center">
            {{ $jobs->links() }}
        </div>
    </div>
</x-layout>