<x-layout heading="About Page">
    <div class="min-h-screen flex flex-col items-center justify-center p-6">
        <div class="w-full max-w-2xl bg-white rounded-lg shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-laravel p-8 text-center text-white">
                <h1 class="text-4xl font-bold mb-2">My Coding Journey</h1>
                <p class="text-blue-100 text-lg">From Zero to Hero with AI</p>
            </div>

            <!-- Content -->
            <div class="p-8 space-y-6">
                
                <!-- The Story -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-800 mb-3">Who am I?</h2>
                    <p class="text-gray-600 leading-relaxed">
                        I am a newcomer to the world of web development, stepping into the vast ecosystem of Laravel. 
                        Unlike the traditional path of solo study, I am pair-programming with <strong>Gemini</strong>, 
                        an AI mentor that acts as my second brain. We aren't just copying code; we are understanding 
                        the <em>why</em> and <em>how</em> behind every line.
                    </p>
                </section>

                <hr class="border-gray-100">

                <!-- The Progress -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">What I've Learned So Far</h2>
                    <div class="grid gap-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                            <div class="ml-4">
                                <h3 class="font-semibold text-gray-900">Environment Setup</h3>
                                <p class="text-gray-500 text-sm">Installed Laravel 12 using <strong>Herd</strong> on macOS, understanding the difference between the framework (Laravel) and the server runner (Herd).</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                            <div class="ml-4">
                                <h3 class="font-semibold text-gray-900">Routing Basics</h3>
                                <p class="text-gray-500 text-sm">Explored <code>routes/web.php</code>. Learned how to define routes and upgraded from standard Closures to modern <strong>Arrow Functions</strong> (<code>fn() => view()</code>).</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                            <div class="ml-4">
                                <h3 class="font-semibold text-gray-900">Blade Views</h3>
                                <p class="text-gray-500 text-sm">Created <code>.blade.php</code> files in <code>resources/views</code>. Learned about Blade directives like <code>&amp;#123;&amp;#123; $syntax &amp;#125;&amp;#125;</code> for printing variables and accessing configuration dynamically.</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                            <div class="ml-4">
                                <h3 class="font-semibold text-gray-900">Blade Components</h3>
                                <p class="text-gray-500 text-sm">Refactored code into reusable components like <code>&lt;x-layout&gt;</code> and <code>&lt;x-nav-link&gt;</code>, mastering <code>@@props</code> and slots.</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                            <div class="ml-4">
                                <h3 class="font-semibold text-gray-900">Eloquent Models & DB</h3>
                                <p class="text-gray-500 text-sm">Created database migrations and Eloquent models (<code>Job</code>) to manage data. Learned about mass assignment protection with <code>$guarded</code>.</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                            <div class="ml-4">
                                <h3 class="font-semibold text-gray-900">Factories & Seeding</h3>
                                <p class="text-gray-500 text-sm">Generated 20+ realistic job records in seconds using <strong>Model Factories</strong> and <strong>Database Seeders</strong>. No more manual data entry!</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Navigation -->
                <div class="mt-8 pt-6 border-t border-gray-100 flex justify-between">
                    <a href="{{ url('/') }}" class="text-gray-500 hover:text-laravel transition font-medium">&larr; Back Home</a>
                    <a href="{{ url('/contact') }}" class="text-laravel hover:text-blue-700 transition font-medium">Contact Me &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</x-layout>    
