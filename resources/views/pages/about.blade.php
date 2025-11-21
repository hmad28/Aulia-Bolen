<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>About Us - Aulia Bakery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <!-- Header Start -->
    @include('aulia-bakery-pages.elements.header', [
            'aboutBg' => 'bg-yellow-800/70',
            'aboutColor' => 'text-amber-100',
        ])
    <!-- Header End -->

    <section class="relative bg-cover bg-center text-white pt-20 md:pt-28 pb-10 px-4" style="background-image: url(../images/bread10.jpeg);">
        <div class="absolute inset-0 bg-black/60"></div>
        <div class="relative max-w-5xl mx-auto">
            <div class="w-full px-4 text-center pb-10 relative">
                <span class="bg-amber-100 h-[1px] px-[35px] lg:px-[170px] absolute left-0 top-4 lg:top-6"></span>
                <h1 class="text-3xl text-amber-100 font-bold lg:text-5xl">About Us</h1>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-10">
                <div class="bg-gray-300 h-32  rounded-xl"style="background-image: url(../images/bread3.jpeg);"></div>
                <div class="bg-gray-300 h-32 rounded-xl"  style="background-image: url(../images/bread11.jpeg);"></div>
                <div class="text-base">
                    Our products have been created to have high quality and taste using premium natural ingredients with traditional recipes and strict quality control. Our products are wholesome, nutritious, and have consistent quality.
                </div>
            </div>
            <h2 class="text-2xl font-bold text-center mb-6">Company overview</h2>
            <div class="grid md:grid-cols-2 gap-6 items-center">
                <div>
                    <p class="text-base">
                    AsiaPastry is a local bakery established in 2010. We offer a wide selection of fresh breads, cakes, and pastries made using high-quality ingredients. With over 30 outlets across Java and Bali, we're committed to delivering warm, affordable, and delicious flavors for everyone to enjoy.
                    </p>
                </div>
                <div class="bg-gray-300 h-40 w-full rounded-xl " style="background-image: url(../images/bread4.jpeg);" ></div>
            </div>
        </div>
    </section>

    <section class="py-10 px-4 bg-white">
    <div class="max-w-5xl mx-auto">
        <div class="grid md:grid-cols-2 gap-6 relative">

        <div class="border-r border-yellow-800/70 pr-4">
            <h3 class="text-2xl font-bold text-yellow-800/70 mb-6">Our Vision and Mission</h3>
            <div class="relative pl-6">
            <div class="absolute left-0 top-1 w-3 h-3 rounded-full bg-yellow-800/70"></div>
            <p class="text-base mb-2">Our vision is to make Holland Bakery’s products a preferred staple food choice for Indonesian people.</p>
            <p class="text-base mb-1">Our mission are:</p>
            <ul class="list-disc list-inside text-base">
                <li>Continuously develop high quality, nutritious and healthy products to adapt Indonesian taste.</li>
                <li>Continuously open new stores to be accessible nationwide.</li>
            </ul>
            </div>
        </div>

        <div class="pl-4">
            <h3 class="text-2xl font-bold text-yellow-800/70 mb-6">What Makes Us Different</h3>
            <div class="relative pl-6">
            <div class="absolute left-0 top-1 w-3 h-3 rounded-full bg-yellow-800/70"></div>
            <p class="text-base">
                We bake fresh daily using quality ingredients, offering a wide variety of treats with a warm, tropical twist. With friendly service and 30+ outlets across Java and Bali, we bring delicious moments closer to home.
            </p>
            </div>
        </div>
        </div>
    </div>
    </section>

    <section class="py-10 px-4">
    <div class="max-w-5xl mx-auto">
        <h3 class="text-2xl font-semibold mb-4 border-b pb-1 text-yellow-800/70">From the Oven</h3>
        <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 gap-2 auto-rows-[60px]">
        <div class="col-span-2 row-span-2 bg-gray-300 rounded-xl" style="background-image: url(../images/bread4.jpeg);"></div>
        <div class="col-span-2 row-span-1 bg-gray-300 rounded-xl" style="background-image: url(../images/bread4.jpeg);"></div>
        <div class="col-span-2 row-span-2 bg-gray-300 rounded-xl" style="background-image: url(../images/bread4.jpeg);"></div>
        <div class="col-span-2 row-span-1 bg-gray-300 rounded-xl" style="background-image: url(../images/bread4.jpeg);"></div>
        <div class="col-span-2 row-span-1 bg-gray-300 rounded-xl" style="background-image: url(../images/bread4.jpeg);"></div>
        <div class="col-span-1 row-span-1 bg-gray-300 rounded-xl" style="background-image: url(../images/bread4.jpeg);"></div>
        <div class="col-span-1 row-span-1 bg-gray-300 rounded-xl" style="background-image: url(../images/bread4.jpeg);"></div>
        <div class="col-span-1 row-span-1 bg-gray-300 rounded-xl" style="background-image: url(../images/bread4.jpeg);"></div>
        <div class="col-span-1 row-span-1 bg-gray-300 rounded-xl" style="background-image: url(../images/bread4.jpeg);"></div>
        <div class="col-span-2 row-span-1 bg-gray-300 rounded-xl" style="background-image: url(../images/bread4.jpeg);"></div>
        <div class="col-span-2 row-span-1 bg-gray-300 rounded-xl" style="background-image: url(../images/bread4.jpeg);"></div>
        <div class="col-span-2 row-span-1 bg-gray-300 rounded-xl" style="background-image: url(../images/bread4.jpeg);"></div>
        </div>
    </div>
    </section>

    <!-- Footer Start -->
    @include('aulia-bakery-pages.elements.footer')
    <!-- Footer End -->

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
