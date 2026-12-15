
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Website</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800">

    <!-- Navbar -->
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <h1 class="text-2xl font-bold text-indigo-600">
                MyWebsite
            </h1>

            <div class="flex gap-6">
                <a href="/" class="hover:text-indigo-600">Home</a>
                <a href="/about" class="hover:text-indigo-600">About</a>
                <a href="/services" class="hover:text-indigo-600">Services</a>
                <a href="/contact" class="hover:text-indigo-600">Contact</a>
            </div>

            <a href="#" class="bg-indigo-600 text-white px-5 py-2 rounded-lg">
                Get Started
            </a>

        </div>
    </nav>

    <!-- Hero -->
    <section class="max-w-7xl mx-auto px-6 py-24 text-center">

        <h2 class="text-5xl font-bold mb-6">
            Build Something
            <span class="text-indigo-600">Amazing</span>
        </h2>

        <p class="text-gray-500 text-lg max-w-2xl mx-auto mb-8">
            Create modern, beautiful and powerful digital experiences
            with our platform.
        </p>

        <a href="#features"
           class="bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700">
            Explore More
        </a>

    </section>

    <!-- Features -->
    <section id="features" class="bg-white py-20">

        <div class="max-w-7xl mx-auto px-6">

            <h2 class="text-3xl font-bold text-center mb-12">
                Our Features
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div class="p-8 rounded-xl shadow-md">
                    <div class="text-4xl mb-4">🚀</div>
                    <h3 class="text-xl font-bold mb-3">Fast Performance</h3>
                    <p class="text-gray-500">
                        Fast loading and smooth performance across devices.
                    </p>
                </div>

                <div class="p-8 rounded-xl shadow-md">
                    <div class="text-4xl mb-4">🎨</div>
                    <h3 class="text-xl font-bold mb-3">Modern Design</h3>
                    <p class="text-gray-500">
                        Beautiful and responsive user interfaces.
                    </p>
                </div>

                <div class="p-8 rounded-xl shadow-md">
                    <div class="text-4xl mb-4">🔒</div>
                    <h3 class="text-xl font-bold mb-3">Secure Platform</h3>
                    <p class="text-gray-500">
                        Your privacy and security are our priorities.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="bg-indigo-600 py-16 text-center text-white">

        <h2 class="text-3xl font-bold mb-4">
            Ready to Get Started?
        </h2>

        <p class="mb-8 text-indigo-100">
            Join us today and explore new possibilities.
        </p>

        <a href="#" class="bg-white text-indigo-600 px-8 py-3 rounded-lg">
            Join Now
        </a>

    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-8 text-center">
        <p>&copy; {{ date('Y') }} MyWebsite. All rights reserved.</p>
    </footer>

</body>
</html>
