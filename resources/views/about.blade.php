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
                                <h3 class="font-semibold text-gray-900 leading-tight">Eloquent Relationships</h3>
                                <p class="text-gray-500 text-sm">Unlocked the "Architect's Secret": connecting tables (Employers & Jobs) using <code>hasMany</code> and <code>belongsTo</code>. Mastered the magic of accessing related data like <code>$job->employer->name</code>.</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                            <div class="ml-4">
                                <h3 class="font-semibold text-gray-900 leading-tight">The N+1 Problem</h3>
                                <p class="text-gray-500 text-sm">Solved the classic "N+1" performance trap using <strong>Eager Loading</strong> (<code>with()</code>). Optimized database queries to keep the application lightning-fast as data grows.</p>
                            </div>
                        </div>


                        <div class="flex items-start">
                             <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                             <div class="ml-4">
                                 <h3 class="font-semibold text-gray-900 leading-tight">Pagination & UX</h3>
                                 <p class="text-gray-500 text-sm">Implemented <strong>Simple Pagination</strong> to manage large datasets gracefully. Polished the UI with centered navigation links for a premium user experience.</p>
                             </div>
                        </div>


                        <div class="flex items-start">
                             <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                             <div class="ml-4">
                                 <h3 class="font-semibold text-gray-900 leading-tight">Forms & CSRF</h3>
                                 <p class="text-gray-500 text-sm">Built a job creation form using proper <strong>GET</strong> (to show) and <strong>POST</strong> (to save) routing. Learned about <strong>CSRF protection</strong> (<code>@@csrf</code>) to secure forms against attacks.</p>
                             </div>
                        </div>

                        <div class="flex items-start">
                             <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                             <div class="ml-4">
                                 <h3 class="font-semibold text-gray-900 leading-tight">Validation (The Gatekeeper)</h3>
                                 <p class="text-gray-500 text-sm">Implemented robust form validation using <code>request()->validate()</code> to check data before it touches the database. Used <code>@@error</code> to show helpful feedback and <code>old()</code> to preserve input.</p>
                             </div>
                        </div>

                        <div class="flex items-start">
                             <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                             <div class="ml-4">
                                 <h3 class="font-semibold text-gray-900 leading-tight">Full CRUD Mastery</h3>
                                 <p class="text-gray-500 text-sm">Completed the circle of life for data! Implemented <strong>Edit</strong> and <strong>Update</strong> (<code>PATCH</code>) to modify records, and <strong>Delete</strong> (<code>DELETE</code>) to remove them, using proper routing and model injection.</p>
                             </div>
                        </div>

                        <div class="flex items-start">
                             <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                             <div class="ml-4">
                                 <h3 class="font-semibold text-gray-900 leading-tight">Dedicated Controllers</h3>
                                 <p class="text-gray-500 text-sm">Graduated from Closure-based routes to <strong>Controller Classes</strong>. Organized logic cleanly using <code>php artisan make:controller</code> and moved all request handling methods there.</p>
                             </div>
                        </div>

                        <div class="flex items-start">
                             <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                             <div class="ml-4">
                                 <h3 class="font-semibold text-gray-900 leading-tight">Route Model Binding</h3>
                                 <p class="text-gray-500 text-sm">Adopted the "Laravel Way" of injecting models directly. Updated methods to accept <code>Job $job</code> instead of <code>$id</code>, letting Laravel handle the fetching automatically.</p>
                             </div>
                        </div>

                        <div class="flex items-start">
                             <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                             <div class="ml-4">
                                 <h3 class="font-semibold text-gray-900 leading-tight">Resource Routing</h3>
                                 <p class="text-gray-500 text-sm">Discovered the "Magic" command! Replaced 7 individual route definitions with a single <code>Route::resource()</code> line, drastically cleaning up <code>routes/web.php</code>.</p>
                             </div>
                        </div>

                        <div class="flex items-start">
                             <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                             <div class="ml-4">
                                 <h3 class="font-semibold text-gray-900 leading-tight">Authentication with Breeze</h3>
                                 <p class="text-gray-500 text-sm">Installed <strong>Laravel Breeze</strong> to scaffold a secure login system. Learned how Breeze's "takeover" works with separate layouts and how to integrate it back into my own designs.</p>
                             </div>
                        </div>

                         <div class="flex items-start">
                             <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                             <div class="ml-4">
                                 <h3 class="font-semibold text-gray-900 leading-tight">Smart Layouts & Middleware</h3>
                                 <p class="text-gray-500 text-sm">Unified the site's look by teaching the main layout to adapt. Used <code>@@auth</code> and <code>@@guest</code> blade directives to show/hide "Dashboard" and "Logout" buttons, and protected critical routes like Job Creation using <code>Route::middleware('auth')</code>.</p>
                             </div>
                        </div>

                        <div class="flex items-start">
                             <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                             <div class="ml-4">
                                 <h3 class="font-semibold text-gray-900 leading-tight">Authorization (The Bouncer)</h3>
                                 <p class="text-gray-500 text-sm">Used <code>php artisan make:policy</code> to create <code>JobPolicy</code>. Registered policies and used <code>$this->authorize()</code> to lock down actions so users can only touch their own data.</p>
                             </div>
                        </div>

                        <div class="flex items-start">
                             <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                             <div class="ml-4">
                                 <h3 class="font-semibold text-gray-900 leading-tight">Sending Emails</h3>
                                 <p class="text-gray-500 text-sm">Created Mailables (`JobPosted`) and used <code>Mail::to()->send()</code>. Visualized emails with the <code>log</code> driver and TablePlus/Mailpit.</p>
                             </div>
                        </div>

                        <div class="flex items-start">
                             <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                             <div class="ml-4">
                                 <h3 class="font-semibold text-gray-900 leading-tight">Vite & Tailwind Configuration</h3>
                                 <p class="text-gray-500 text-sm">Solved the "Mixed Content" puzzle! Configured <code>vite.config.js</code> with <code>detectTls</code> for Herd and created a missing <code>postcss.config.js</code> to get Tailwind compiled correctly.</p>
                             </div>
                        </div>

                        <div class="flex items-start">
                             <div class="flex-shrink-0 h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-1">✓</div>
                             <div class="ml-4">
                                 <h3 class="font-semibold text-gray-900 leading-tight">Automated Testing (Pest)</h3>
                                 <p class="text-gray-500 text-sm">Moved beyond manual checking. Wrote robust Feature tests to verify guest redirects, authenticated access, and even asserted that emails were queued properly using <code>Mail::fake()</code>.</p>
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
