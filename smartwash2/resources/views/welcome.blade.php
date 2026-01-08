<!DOCTYPE html>
<html>
<head>
    <title>SmartWash</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>

<section class="min-h-screen grid grid-cols-1 md:grid-cols-2">

    <!-- KIRI -->
    <div class="flex items-center bg-teal-50 px-10">
        <div>
            <h1 class="text-5xl font-bold text-gray-800">
                {{ isset($setting) ? $setting->title : 'SmartWash' }} <br>
                <span class="text-teal-500">
                    {{ isset($setting) ? $setting->subtitle : 'Fast & Clean Laundry' }}
                </span>
            </h1>

            <p class="mt-6 text-gray-600 text-lg">
                Laundry profesional dengan layanan cepat, bersih, dan terpercaya.
            </p>

            <a href="/login"
               class="inline-block mt-8 bg-teal-500 text-white px-8 py-4 rounded-full">
                Login
            </a>
        </div>
    </div>

    <!-- KANAN -->
    <div class="hidden md:block bg-cover bg-center"
         style="background-image: url('/images/heroo.png');">
    </div>

</section>

</body>
</html>
