<x-layout heading="Home">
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
                    Defining web routes, creating Blade views, and mastering <strong>Components</strong>. Built a global <code>&lt;x-layout&gt;</code> and reusable <code>&lt;x-nav-link&gt;</code> elements to style the UI efficiently.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition relative overflow-hidden group">
               <div class="absolute top-0 right-0 bg-green-100 text-green-600 px-3 py-1 rounded-bl-lg text-xs font-bold font-mono">COMPLETED</div>
                <div class="text-4xl mb-4 opacity-20 font-black text-gray-300 group-hover:text-blue-200 transition">03</div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Controllers & Models</h3>
                <p class="text-gray-600 leading-relaxed text-sm">
                    Connecting to the database with <strong>Eloquent Models</strong> and Migrations. Mastered <strong>Factories</strong> and <strong>Seeding</strong> to populate our app with realistic data instantly.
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