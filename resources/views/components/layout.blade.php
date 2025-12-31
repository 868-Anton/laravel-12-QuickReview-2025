@props(['heading' => 'Home Page'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $heading }} - {{ config('app.name') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Instrument Sans', 'sans-serif'],
                    },
                    colors: {
                        laravel: '#2c52f9',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased min-h-screen flex flex-col">
    <!-- Navigation -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <!-- Logo -->
            <a href="{{ url('/') }}" class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-laravel hover:opacity-80 transition">
                {{ config('app.name') }}
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-8">
                <x-nav-link href="{{ url('/') }}" :active="request()->is('/')">Home</x-nav-link>
                <x-nav-link href="{{ url('/about') }}" :active="request()->is('about')">About</x-nav-link>
                <x-nav-link href="{{ url('/contact') }}" :active="request()->is('contact')">Contact</x-nav-link>
                <!--Links for Authenticated Users-->
                @auth
                <x-nav-link href="{{ url('/jobs') }}" :active="request()->is('jobs')">Jobs</x-nav-link>
                <x-nav-link href="{{ url('/dashboard') }}" :active="request()->is('dashboard')">Dashboard</x-nav-link>
                <x-nav-link href="{{ url('/profile') }}" :active="request()->is('profile')">Profile</x-nav-link>
<!-- Paste the Logout Form Here -->
                <div class="ml-4 relative">
                     <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-500 hover:text-gray-900 font-medium">Log Out</button>
                     </form>
                </div>

                @endauth
                <!--Links for Unauthenticated Users-->
                @guest
                <x-nav-link href="{{ url('/login') }}" :active="request()->is('login')">Login</x-nav-link>
                <x-nav-link href="{{ url('/register') }}" :active="request()->is('register')">Register</x-nav-link>
                @endguest
            </div>

            <!-- Mobile Menu Button (Simple Placeholder) -->
            <div class="md:hidden">
                <button class="text-gray-500 hover:text-gray-900 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 mt-auto">
        <div class="container mx-auto px-6 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                
                <!-- Copyright -->
                <div class="text-sm text-gray-500">
                    &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                </div>

                <!-- Social Links -->
                <div class="flex space-x-6">
                    <!-- GitHub -->
                    <a href="https://github.com/868-Anton" target="_blank" class="text-gray-400 hover:text-gray-900 transition transform hover:-translate-y-1">
                        <span class="sr-only">GitHub</span>
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"/>
                        </svg>
                    </a>

                    <!-- Instagram -->
                    <a href="https://www.instagram.com/dtruth_nolies/" target="_blank" class="text-gray-400 hover:text-pink-600 transition transform hover:-translate-y-1">
                        <span class="sr-only">Instagram</span>
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.46 3.059c.636-.247 1.363-.416 2.427-.465C8.901 2.534 9.256 2.524 12.315 2zm-.975 2.166c-2.62 0-2.936.009-3.969.058-1.023.047-1.579.2-2.137.416a2.73 2.73 0 00-1.021.665 2.729 2.729 0 00-.665 1.021c-.217.558-.369 1.114-.416 2.137-.049 1.033-.058 1.349-.058 3.969s.009 2.936.058 3.969c.047 1.023.2 1.579.416 2.137.214.55.512.964.918 1.346.383.407.797.705 1.346.918.558.217 1.114.369 2.137.416 1.033.049 1.349.058 3.969.058s2.936-.009 3.969-.058c1.023-.047 1.579-.2 2.137-.416.55-.214.964-.512 1.346-.918.407-.383.705-.797.918-1.346.217-.558.369-1.114.416-2.137.049-1.033.058-1.349.058-3.969s-.009-2.936-.058-3.969c-.047-1.023-.2-1.579-.416-2.137a2.73 2.73 0 00-.665-1.021 2.731 2.731 0 00-1.021-.665c-.558-.217-1.114-.369-2.137-.416-1.033-.049-1.349-.058-3.969-.058zm0 5.295a5.3 5.3 0 110 10.6 5.3 5.3 0 010-10.6zm0 2.167a3.133 3.133 0 100 6.266 3.133 3.133 0 000-6.266zm5.889-4.889a1.442 1.442 0 110 2.885 1.442 1.442 0 010-2.885z" clip-rule="evenodd"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>