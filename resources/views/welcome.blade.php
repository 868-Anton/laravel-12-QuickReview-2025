<x-layout heading="Dashboard">

    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-laravel text-white py-20 px-6">
        <div class="container mx-auto text-center">
            <h1 class="text-5xl font-bold mb-6 tracking-tight">Master Laravel 12</h1>
            <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">
                Join the journey of building modern, scalable web applications. 
                Start from the basics and move up to advanced concepts with your AI mentor.
            </p>
            <div class="flex justify-center gap-4">
                <a href="#roadmap" class="bg-white text-blue-600 font-bold py-3 px-8 rounded-full hover:bg-gray-100 transition shadow-lg">
                    Start Learning
                </a>
                <a href="{{ url('/about') }}" class="bg-transparent border-2 border-white text-white font-bold py-3 px-8 rounded-full hover:bg-white hover:text-blue-600 transition">
                    Read Our Story
                </a>
            </div>
        </div>
    </div>

    <!-- The Roadmap Section -->
    <div id="roadmap" class="container mx-auto px-6 py-16">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-800">Your Learning Roadmap</h2>
            <p class="text-gray-600 mt-4">Step-by-step guide to mastering the framework.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            
            <!-- Step 1 -->
            <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition relative overflow-hidden group">
                <div class="absolute top-0 right-0 bg-green-100 text-green-600 px-3 py-1 rounded-bl-lg text-xs font-bold font-mono">COMPLETED</div>
                <div class="text-4xl mb-4 opacity-20 font-black text-gray-300 group-hover:text-blue-200 transition">01</div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Setup & Installation</h3>
                <p class="text-gray-600 leading-relaxed text-sm">
                    Setting up the development environment using <strong>Laravel Herd</strong>. Understanding the directory structure and serving the application locally.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition relative overflow-hidden group">
               <div class="absolute top-0 right-0 bg-green-100 text-green-600 px-3 py-1 rounded-bl-lg text-xs font-bold font-mono">COMPLETED</div>
                <div class="text-4xl mb-4 opacity-20 font-black text-gray-300 group-hover:text-blue-200 transition">02</div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Routing & Views</h3>
                <p class="text-gray-600 leading-relaxed text-sm">
                    Defining web routes, creating Blade views, and mastering <strong>Components</strong>. Built a global <code>&lt;x-layout&gt;</code> and reusable UI elements.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition relative overflow-hidden group">
               <div class="absolute top-0 right-0 bg-green-100 text-green-600 px-3 py-1 rounded-bl-lg text-xs font-bold font-mono">COMPLETED</div>
                <div class="text-4xl mb-4 opacity-20 font-black text-gray-300 group-hover:text-blue-200 transition">03</div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Database & Models</h3>
                <p class="text-gray-600 leading-relaxed text-sm">
                    Connecting to the database with <strong>Eloquent Models</strong> and Migrations. Mastered <strong>Factories</strong> and <strong>Seeding</strong> for instant dummy data.
                </p>
            </div>

            <!-- Step 4 -->
            <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition relative overflow-hidden group">
               <div class="absolute top-0 right-0 bg-green-100 text-green-600 px-3 py-1 rounded-bl-lg text-xs font-bold font-mono">COMPLETED</div>
                <div class="text-4xl mb-4 opacity-20 font-black text-gray-300 group-hover:text-purple-200 transition">04</div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Relationships & Performance</h3>
                <p class="text-gray-600 leading-relaxed text-sm">
                     Mastering <code>belongsTo</code>/<code>hasMany</code> relationships, solving the <strong>N+1 problem</strong> with Eager Loading, and implementing Pagination.
                </p>
            </div>

            <!-- Step 5 -->
            <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition relative overflow-hidden group">
               <div class="absolute top-0 right-0 bg-green-100 text-green-600 px-3 py-1 rounded-bl-lg text-xs font-bold font-mono">COMPLETED</div>
                <div class="text-4xl mb-4 opacity-20 font-black text-gray-300 group-hover:text-purple-200 transition">05</div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Forms & Validation</h3>
                <p class="text-gray-600 leading-relaxed text-sm">
                     Building secure forms with <strong>CSRF protection</strong> and implementing robust server-side validation with <code>request()->validate()</code>.
                </p>
            </div>

            <!-- Step 6 -->
            <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition relative overflow-hidden group">
               <div class="absolute top-0 right-0 bg-green-100 text-green-600 px-3 py-1 rounded-bl-lg text-xs font-bold font-mono">COMPLETED</div>
                <div class="text-4xl mb-4 opacity-20 font-black text-gray-300 group-hover:text-purple-200 transition">06</div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Full CRUD Mastery</h3>
                <p class="text-gray-600 leading-relaxed text-sm">
                     Implementing the complete <strong>Create, Read, Update, Delete</strong> lifecycle with resource routing and model binding.
                </p>
            </div>

            <!-- Step 7 -->
            <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition relative overflow-hidden group">
               <div class="absolute top-0 right-0 bg-green-100 text-green-600 px-3 py-1 rounded-bl-lg text-xs font-bold font-mono">COMPLETED</div>
                <div class="text-4xl mb-4 opacity-20 font-black text-gray-300 group-hover:text-purple-200 transition">07</div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Refactoring & Architecture</h3>
                <p class="text-gray-600 leading-relaxed text-sm">
                     Moved logic to <strong>Controllers</strong>, implemented <strong>Route Model Binding</strong>, and simplified 7 routes into 1 with <strong>Resource Routing</strong>.
                </p>
            </div>

            <!-- Step 8 -->
            <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition relative overflow-hidden group">
               <div class="absolute top-0 right-0 bg-green-100 text-green-600 px-3 py-1 rounded-bl-lg text-xs font-bold font-mono">COMPLETED</div>
                <div class="text-4xl mb-4 opacity-20 font-black text-gray-300 group-hover:text-purple-200 transition">08</div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Authentication & Security</h3>
                <p class="text-gray-600 leading-relaxed text-sm">
                     Implemented <strong>Laravel Breeze</strong> for robust auth handling. Protected sensitive routes with Middleware and unified the UI with a smart <code>@@auth</code>-aware layout.
                </p>
            </div>

            <!-- Step 9 -->
            <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition relative overflow-hidden group">
               <div class="absolute top-0 right-0 bg-green-100 text-green-600 px-3 py-1 rounded-bl-lg text-xs font-bold font-mono">COMPLETED</div>
                <div class="text-4xl mb-4 opacity-20 font-black text-gray-300 group-hover:text-purple-200 transition">09</div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Authorization & Policies</h3>
                <p class="text-gray-600 leading-relaxed text-sm">
                     Protecting resources with <strong>Policies</strong> and <strong>Gates</strong>. Ensuring users can only edit/delete their own jobs.
                </p>
            </div>

            <!-- Step 10 -->
            <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition relative overflow-hidden group">
               <div class="absolute top-0 right-0 bg-green-100 text-green-600 px-3 py-1 rounded-bl-lg text-xs font-bold font-mono">COMPLETED</div>
                <div class="text-4xl mb-4 opacity-20 font-black text-gray-300 group-hover:text-purple-200 transition">10</div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Mailers & Notifications</h3>
                <p class="text-gray-600 leading-relaxed text-sm">
                     Sending emails using <strong>Mailables</strong>. Configuring mail drivers and queuing emails for performance.
                </p>
            </div>

            <!-- Step 11 -->
            <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition relative overflow-hidden group">
               <div class="absolute top-0 right-0 bg-green-100 text-green-600 px-3 py-1 rounded-bl-lg text-xs font-bold font-mono">COMPLETED</div>
                <div class="text-4xl mb-4 opacity-20 font-black text-gray-300 group-hover:text-purple-200 transition">11</div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Taming the Frontend</h3>
                <p class="text-gray-600 leading-relaxed text-sm">
                     Fixed mixed-content issues with <strong>Vite</strong> & <strong>Herd</strong> using <code>detectTls</code>. Configured <strong>PostCSS</strong> to correctly compile Tailwind CSS v3.
                </p>
            </div>

            <!-- Step 12 -->
            <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition relative overflow-hidden group">
               <div class="absolute top-0 right-0 bg-green-100 text-green-600 px-3 py-1 rounded-bl-lg text-xs font-bold font-mono">COMPLETED</div>
                <div class="text-4xl mb-4 opacity-20 font-black text-gray-300 group-hover:text-purple-200 transition">12</div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Automated Testing</h3>
                <p class="text-gray-600 leading-relaxed text-sm">
                     Wrote Feature tests using <strong>Pest</strong>. Verified job reachability, guest protection, and mail queuing assertions.
                </p>
            </div>

        </div>
    </div>

    <!-- CTA Footer -->
    <div class="bg-gray-900 text-white py-12 text-center">
        <div class="container mx-auto px-6">
            <h2 class="text-2xl font-bold mb-4">Ready to continue?</h2>
            <p class="text-gray-400 mb-8">Let's build something amazing together.</p>
            <a href="#" class="inline-block bg-laravel text-white font-bold py-3 px-8 rounded-lg hover:bg-blue-700 transition">
                Start Next Lesson &rarr;
            </a>
        </div>
    </div>
</x-layout>