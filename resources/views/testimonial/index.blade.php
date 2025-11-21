<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Testimonials</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"/>
    <link rel="stylesheet" href="../docs/output.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <!-- Header Start -->
    @include('aulia-bakery-pages.elements.header', [
        'testimonialsBg' => 'bg-yellow-800/70',
        'testimonialsColor' => 'text-amber-100',
    ])
    <!-- Header End -->
    <section class="pt-20 pb-10 md:pt-32 md:pb-16 px-4 sm:px-40">
        <div class="container mx-auto">
            <div class="w-full px-4 text-center pb-10 relative">
                <span class="bg-yellow-800/70 h-[1px] px-[30px] lg:px-[200px] absolute left-0 top-4 lg:top-6"></span>
                <h1 class="text-3xl text-yellow-800/70 font-bold lg:text-5xl">Testimonials</h1>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 px-4">
                <!-- Testimonial Card (repeat for each) -->
                @foreach ( $person as $personal )
                    <div class="rounded-lg overflow-hidden shadow-md">
                        <!-- Header -->
                        <div class="bg-yellow-800/70 px-4 py-2 flex items-center justify-between ">
                            <div class="flex items-center">
                                <img src="../images/{{ $personal->testimonial_img }}" alt="User" class="w-[60px] h-[60px] p-1 bg-amber-100 rounded-full mr-3"/>
                            </div>
                            <div class="text-yellow-300 text-2xl">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $personal->testimonial_star)
                                        <span class="text-yellow-300">★</span>
                                    @else
                                        <span>☆</span>
                                    @endif
                                @endfor
                            </div>
                        </div>
                        <!-- Body -->
                        <div class="bg-amber-100 px-4 py-4 text-left">
                            <p class="text-gray-800 text-sm mb-4">
                                {{ $personal->testimonial_rating }}
                            </p>
                            <div class="w-full flex items-center justify-between">
                                <div class="w-full">
                                    <p class="text-sm font-semibold text-black">{{ $personal->testimonial_name }}</p>
                                    <p class="text-xs text-gray-500 mb-2">{{ $personal->testimonial_status }}</p>
                                </div>
                                <div class="flex gap-3 items-center text-blue-600 text-sm font-semibold">
                                    <i class="fa-solid fa-thumbs-up p-2 rounded-full bg-blue-600 text-amber-100"></i>
                                    Testimonial
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="w-full flex justify-center items-center">
                <div>{{ $person->links() }}</div>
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