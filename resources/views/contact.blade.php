<x-layout heading="Contact Page">
    <div class="min-h-screen flex flex-col items-center justify-center p-6">
        <div class="w-full max-w-md bg-white rounded-lg shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="bg-laravel p-6 text-center">
                <h1 class="text-3xl font-bold text-white">Contact Us</h1>
                <p class="text-white/80 mt-2">We'd love to hear from you!</p>
            </div>

            <!-- Form -->
            <div class="p-8">
                <form action="#" method="POST" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" name="name" id="name" placeholder="Your Name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-laravel focus:ring focus:ring-laravel/20 focus:ring-opacity-50 p-2 border" required>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" id="email" placeholder="you@example.com" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-laravel focus:ring focus:ring-laravel/20 focus:ring-opacity-50 p-2 border" required>
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                        <textarea name="message" id="message" rows="4" placeholder="How can we help?" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-laravel focus:ring focus:ring-laravel/20 focus:ring-opacity-50 p-2 border" required></textarea>
                    </div>

                    <button type="submit" class="w-full bg-laravel text-white font-bold py-2 px-4 rounded hover:bg-red-600 transition duration-150 ease-in-out transform active:scale-95">
                        Send Message
                    </button>
                </form>
            </div>
            
            <!-- Footer -->
            <div class="bg-gray-50 px-8 py-4 border-t border-gray-100 text-center text-sm text-gray-500">
                <a href="{{ url('/') }}" class="text-laravel hover:underline">&larr; Back to Home</a>
            </div>
        </div>
    </div>
</x-layout>