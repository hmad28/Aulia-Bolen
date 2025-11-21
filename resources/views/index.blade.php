<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aulia Bakery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body>
    <!-- Diskon start -->
    <section id="diskon" class="px-4 py-1 text-xs font-bold bg-red-500 md:text-sm text-slate-100">
        <div class="container">
            <div class="flex">
                <div class="w-[40%] md:w-[45%] 2xl:w-[65%] text-xs 2xl:text-xs">
                    @if($header?->phone)
                        <span>Phone: {{ $header->phone }}</span>
                    @endif
                </div>
                <div class="2xl:w-[50%] text-xs 2xl:text-xs">
                    @if(!is_null($header?->discount))
                        <span class="text-white">{{ $header->discount }}</span>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <!-- Diskon end -->

    <!-- Header Start -->
    <header class="fixed left-0 z-10 flex items-center w-full bg-amber-100 sm:bg-transparent sm:absolute top-6 sm:top-7">
        <div class="container mx-auto">
            <div class="relative flex items-center justify-between">
                <div class="pl-4 pr-3 lg:px-15 w-[40%] sm:w-[20%]">
                    <a href="#" class="block py-4 text-sm font-bold md:text-2xl text-yellow-800/70 md:py-6">
                        @if($header?->logo_type === 'text')
                            <h1 class="text-2xl font-bold">{{ $header->logo_text ?? 'Aulia Bakery' }}</h1>
                        @elseif($header?->logo_type === 'image' && $header?->logo_path)
                            <img src="{{ asset('storage/' . $header->logo_path) }}" alt="Logo" class="h-12">
                        @else
                            <h1 class="text-2xl font-bold">Aulia Bakery</h1>
                        @endif
                    </a>
                </div>
                <div class="relative">
                    <form action="{{ route('result') }}" method="POST">
                        @csrf
                        <input type="text" class="w-[80%] md:w-[100%] pl-6 pr-1 py-1 md:py-2 md:pl-8 md:pr-5 rounded-lg bg-slate-200 placeholder:text-sm md:placeholder:text-base" placeholder="Search ..." name="product_name">
                        <i class="text-xs md:text-base fa-solid fa-magnifying-glass absolute left-2 top-[10px] md:top-3 text-slate-500"></i>
                    </form>
                </div>
                <div class="flex items-center px-4 lg:px-15">
                    <button id="hamburger" name="hamburger" type="button" class="absolute block top-4 right-4 lg:hidden lg:right-20 ">
                        <span class="transition duration-300 ease-in-out origin-top-left hamburger-line bg-yellow-700/80"></span>
                        <span class="transition duration-300 ease-in-out hamburger-line bg-yellow-700/80"></span>
                        <span class="transition duration-300 ease-in-out origin-bottom-left hamburger-line bg-yellow-700/80"></span>
                    </button>

                    <nav id="nav-menu" class="hidden absolute py-4 bg-amber-100 text-yellow-800/70 shadow-lg px-2 rounded-lg max-w-[200px] w-full right-4 top-15 lg:right-20 lg:block lg:static md:bg-transparent lg:max-w-full lg:shadow-none lg:rounded-none">
                        <ul class="block lg:flex lg:gap-2">
                            <li class="group">
                                <a href="#best-seller" class="flex w-full px-2 py-1 text-sm duration-200 md:text-base text-yellow-800/70 md:px-4 group-hover:text-amber-100 group-hover:bg-yellow-700/80 rounded-2xl">Best Seller</a>
                            </li>
                            <li class="mt-1 group sm:mt-0">
                                <a href="#products" class="flex w-full px-2 py-1 text-sm duration-200 md:text-base text-yellow-800/70 md:px-4 group-hover:text-amber-100 group-hover:bg-yellow-700/80 rounded-2xl">Our Products</a>
                            </li>
                            <li class="mt-1 group sm:mt-0">
                                <a href="#about" class="flex w-full px-2 py-1 text-sm duration-200 md:text-base text-yellow-800/70 md:px-4 group-hover:text-amber-100 group-hover:bg-yellow-700/80 rounded-2xl">About Us</a>
                            </li>
                            <li class="mt-1 group sm:mt-0">
                                <a href="#testimonials" class="flex w-full px-2 py-1 text-sm duration-200 md:text-base text-yellow-800/70 md:px-4 group-hover:text-amber-100 group-hover:bg-yellow-700/80 rounded-2xl">Testimonials</a>
                            </li>
                            <li class="group">
                                <a href="#faq" class="flex w-full px-2 py-1 text-sm duration-200 md:text-base text-yellow-800/70 md:px-4 group-hover:text-amber-100 group-hover:bg-yellow-700/80 rounded-2xl">FAQ</a>
                            </li>
                            <li class="mt-1 group sm:mt-0">
                                <a href="#contact" class="flex w-full px-2 py-1 text-sm duration-200 md:text-base text-yellow-800/70 md:px-4 group-hover:text-amber-100 group-hover:bg-yellow-700/80 rounded-2xl">Contact & Location</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- Header End -->

    <!-- Slider Start -->
    <section class="relative overflow-hidden md:h-screen h-[200px] mt-[52px] sm:mt-0">
        <div class="slider">
            @foreach ($sliders as $slider)
                <div class="slide bg-cover md:bg-right w-full h-[200px] md:h-screen" 
                    style="background-image: url('{{ asset('storage/' . $slider->image) }}');">
                </div>
            @endforeach
        </div>

        <!-- Prev / Next -->
        <div class="absolute inset-0 flex items-center justify-between px-6">
            <button id="prev" class="p-2 text-sm rounded shadow-md text-slate-100 md:text-2xl hover:bg-gray-200 hover:text-black">
                <i class="fa-solid fa-arrow-left"></i>
            </button>
            <button id="next" class="p-2 text-sm rounded shadow-md text-slate-100 md:text-2xl hover:bg-gray-200 hover:text-black">
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>

        <!-- Indicators -->
        <div class="absolute flex space-x-2 transform -translate-x-1/2 bottom-8 left-1/2">
            @foreach ($sliders as $key => $slider)
                <button class="w-2 h-2 rounded-full indicator md:w-3 md:h-3 {{ $key == 0 ? 'bg-white' : 'bg-gray-300' }}"></button>
            @endforeach
        </div>
    </section>
    <!-- Slider End -->

    <!-- Best Seller Page Start -->
    <section id="best-seller" class="px-4 pt-10 pb-10 md:pt-20 md:pb-16 sm:px-40">
        <div class="container mx-auto">
            <div class="relative w-full px-4 pb-5 text-center md:pb-10">
                <span class="bg-yellow-800/70 h-[1px] px-[40px] lg:px-[230px] absolute left-0 top-4 lg:top-6"></span>
                <h1 class="text-3xl font-bold text-yellow-800/70 lg:text-5xl">Best Seller</h1>
            </div>
            <div class="flex flex-wrap mb-3 md:mb-5">
                @foreach ($products as $product)
                    <div class="w-1/2 px-2 lg:w-1/5" onclick="window.location.href='{{ route('products.show', $product) }}'" style="cursor: pointer;">
                        <div class="p-2 mb-4 overflow-hidden rounded-lg shadow-lg md:p-4 bg-amber-100">
                            <img src="../images/{{ $product->product_img }}" alt="" class="mb-2 md:mb-4 rounded-lg w-full h-[140px] lg:h-[193px]">
                            <h3 class="text-lg truncate font-sm lg:text-2xl md:mb-1">{{ $product->product_name }}</h3>
                            <p class="mb-3 text-sm font-bold lg:text-base md:mb-5">Rp{{ number_format($product->product_price, 0, ',', '.') }}</p>
                            <div class="flex w-full">
                                <a href="#" class="w-full py-1 text-sm font-bold text-center text-white rounded-lg md:py-2 bg-yellow-800/70 lg:text-base hover:shadow-lg hover:opacity-90 ">Beli!</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-center w-full">
                <button class="px-3 py-1 text-sm duration-200 md:py-2 md:px-5 md:text-base rounded-4xl bg-amber-100 hover:bg-yellow-800/70 hover:text-amber-100">
                    <a href="{{ route('best') }}" class="flex items-center gap-3">
                        See More <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </button>
            </div>
        </div>
    </section>
    <!-- Best Seller Page End -->

    <!-- Our Products Start -->
    <section id="products" class="px-4 py-10 md:pt-20 md:pb-16 sm:px-40">
        <div class="container mx-auto">
            <div class="relative w-full px-4 pb-5 text-center">
                <span class="bg-yellow-800/70 h-[1px] px-[30px] lg:px-[200px] absolute left-0 top-4 lg:top-6"></span>
                <h1 class="text-3xl font-bold text-yellow-800/70 lg:text-5xl">Our Products</h1>
            </div>
            <div class="flex items-center w-full gap-3 p-1 mb-5 text-xs lg:gap-5 border-y lg:p-2 border-yellow-800/70 lg:text-base">
                <div class="relative" id="dropdownWrapper">
                    <button id="dropdownButton" class="flex items-center justify-between py-1 pl-2 pr-0 rounded-md bg-amber-100 text-yellow-800/70 lg:px-4 lg:py-2 hover:bg-amber-100/90 w-28 lg:w-48">
                        <span>Pilih Kategori</span>
                        <svg id="iconRight" class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                        <svg id="iconDown" class="hidden w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <ul id="dropdownMenu" class="absolute z-10 hidden w-48 mt-4 border rounded-md shadow-md bg-amber-100 border-yellow-800/70">
                        <li><a href="#" class="block px-4 py-2 border-b hover:bg-gray-100 border-yellow-800/70">Teknologi</a></li>
                        <li><a href="#" class="block px-4 py-2 border-b hover:bg-gray-100 border-yellow-800/70">Pendidikan</a></li>
                        <li><a href="#" class="block px-4 py-2 border-b hover:bg-gray-100 border-yellow-800/70">Kesehatan</a></li>
                        <li><a href="#" class="block px-4 py-2 border-b hover:bg-gray-100 border-yellow-800/70">Olahraga</a></li>
                        <li><a href="#" class="block px-4 py-2 border-b hover:bg-gray-100 border-yellow-800/70">Keuangan</a></li>
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">Keuangan</a></li>
                    </ul>
                </div>
                <div class="flex items-center w-full px-2 py-1 space-x-1 border-l md:space-x-4 border-yellow-800/70 lg:px-4 lg:py-2">
                    <div id="carousel" class="flex space-x-2 lg:space-x-3 overflow-hidden w-[148px] lg:w-[900px] 4k:w-[1230px]"></div>
                    <button id="nextBtn" class="p-2 rounded-full shadow-md text-yellow-800/70 hover:text-yellow-800/60 bg-amber-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="flex flex-wrap mb-3 md:mb-5">
                @foreach ($products as $product)
                    <div class="w-1/2 px-2 lg:w-1/5" onclick="window.location.href='{{ route('products.show', $product) }}'" style="cursor: pointer;">
                        <div class="p-2 mb-4 overflow-hidden rounded-lg shadow-lg md:p-4 bg-amber-100">
                            <img src="../images/{{ $product->product_img }}" alt="" class="mb-2 md:mb-4 rounded-lg w-full h-[140px] lg:h-[193px]">
                            <h3 class="text-lg truncate font-sm lg:text-2xl md:mb-1">{{ $product->product_name }}</h3>
                            <p class="mb-3 text-sm font-bold lg:text-base md:mb-5">Rp{{ number_format($product->product_price, 0, ',', '.') }}</p>
                            <div class="flex w-full">
                                <a href="#" class="w-full py-1 text-sm font-bold text-center text-white rounded-lg md:py-2 bg-yellow-800/70 lg:text-base hover:shadow-lg hover:opacity-90 ">Beli!</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-center w-full">
                <button class="px-3 py-1 text-sm duration-200 md:py-2 md:px-5 md:text-base rounded-4xl bg-amber-100 hover:bg-yellow-800/70 hover:text-amber-100">
                    <a href="{{ route('products.index') }}" class="flex items-center gap-3">
                        See More <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </button>
            </div>
        </div>
    </section>
    <!-- Our Products End -->

    <!-- About Us Page Start -->
    <section id="about" class="px-4 py-10 md:pt-20 md:pb-16 sm:px-40 bg-yellow-800/70">
        <div class="container mx-auto">
            <div class="relative w-full px-4 pb-3 text-center lg:pb-10">
                <span class="bg-amber-100 h-[1px] px-[40px] lg:px-[230px] absolute left-0 top-4 lg:top-6"></span>
                <h1 class="text-3xl font-bold text-amber-100 lg:text-5xl">About Us</h1>
            </div>
            <div class="flex w-full gap-3 px-10 mb-5 flex-warp lg:gap-5 lg:px-20 lg:mb-10">
                <div class="w-[50%]">
                    <img src="./images/bread15.jpeg" alt="" class="w-full rounded-2xl">
                </div>
                <div class="w-[41%]">
                    <img src="./images/bread1.jpeg" alt="" class="w-full rounded-2xl">
                </div>
            </div>
            <div class="w-full mb-5 lg:mb-10">
                <p class="text-sm text-amber-100 md:text-base">Lorem ipsum dolor sit amet consectetur adipisicing elit. Officia pariatur unde omnis distinctio. Quisquam temporibus eligendi qui vitae. Odio, enim vel! Consequuntur nam praesentium id, voluptas harum error hic laborum laboriosam? Suscipit, voluptatem? Sed delectus, corporis atque quidem unde perferendis laborum necessitatibus nisi reiciendis qui consequuntur, iusto placeat quod enim.</p>
            </div>
            <div class="flex justify-center w-full">
                <button class="px-3 py-1 text-sm duration-200 md:py-2 md:px-5 md:text-base rounded-4xl bg-amber-100 hover:bg-yellow-800/70 hover:text-amber-100">
                    <a href="{{ route('about') }}" class="flex items-center gap-3">
                        See More <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </button>
            </div>
        </div>
    </section>
    <!-- About Us Page End -->

    <!-- Testimonials Page Start -->
    <section id="testimonials" class="px-4 py-10 md:pt-20 md:pb-16 sm:px-40">
        <div class="container mx-auto">
            <div class="relative w-full px-4 text-center pb-25">
                <span class="bg-yellow-800/70 h-[1px] px-[30px] lg:px-[200px] absolute left-0 top-4 lg:top-6"></span>
                <h1 class="text-3xl font-bold text-yellow-800/70 lg:text-5xl">Testimonials</h1>
            </div>
            {{-- versi mobile 2 item --}}
            <div class="flex items-center w-full gap-3 px-4 md:hidden lg:px-8 lg:gap-7">
                @foreach ( $person->take(2) as $personal )
                    <div class="w-1/2 lg:w-[270px] bg-amber-100 relative rounded-2xl pt-16 shadow-lg hover:transform hover:transition hover:-translate-y-2 hover:duration-200 hover:ease-in-out pb-5 px-2 md:px-4 h-[200px]">
                        <div class="absolute -translate-x-1/2 rounded-full w-30 h-30 -top-15 left-1/2 border-10 border-amber-100">
                            <img src="../images/{{ $personal->testimonial_img }}" alt="" class="w-full h-[102px] rounded-full">
                        </div>
                        <div class="flex flex-col w-full">
                            <div class="flex justify-center w-full mb-2 text-xl text-yellow-300 md:text-4xl">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $personal->testimonial_star)
                                        <span class="text-yellow-300">★</span>
                                    @else
                                        <span>☆</span>
                                    @endif
                                @endfor
                            </div>
                            <div class="w-full mb-3 text-lg font-bold text-center md:text-xl">{{ $personal->testimonial_name }}</div>
                            <p class="w-full px-1 text-xs text-center md:text-sm md:px-3">
                                {{ $personal->testimonial_rating }}
                            </p>
                        </div>
                    </div>
                @endforeach
                <div class="flex justify-center w-1/5">
                    <a href="{{ route('testimonial.index') }}"><i class="p-3 rounded-full fa-solid fa-arrow-right bg-amber-100 text-yellow-800/70"></i></a>
                </div>
            </div>
            {{-- versi desktop 4 item --}}
            <div class="items-center hidden w-full gap-3 px-4 md:flex lg:px-8 lg:gap-7">
                @foreach ( $person->take(4) as $personal )
                    <div class="w-1/2 lg:w-[270px] bg-amber-100 relative rounded-2xl pt-16 shadow-lg hover:transform hover:transition hover:-translate-y-2 hover:duration-200 hover:ease-in-out pb-5 px-2 md:px-4 h-[250px]">
                        <div class="absolute -translate-x-1/2 rounded-full w-30 h-30 -top-15 left-1/2 border-10 border-amber-100">
                            <img src="../images/{{ $personal->testimonial_img }}" alt="" class="w-full h-[102px] rounded-full">
                        </div>
                        <div class="flex flex-col w-full">
                            <div class="flex justify-center w-full mb-2 text-xl text-yellow-300 md:text-4xl">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $personal->testimonial_star)
                                        <span class="text-yellow-300">★</span>
                                    @else
                                        <span>☆</span>
                                    @endif
                                @endfor
                            </div>
                            <div class="w-full mb-3 text-lg font-bold text-center md:text-xl">{{ $personal->testimonial_name }}</div>
                            <p class="w-full px-1 text-xs text-center md:text-sm md:px-3">
                                {{ $personal->testimonial_rating }}
                            </p>
                        </div>
                    </div>
                @endforeach
                <div class="flex justify-center w-1/5">
                    <a href="{{ route('testimonial.index') }}"><i class="p-3 rounded-full fa-solid fa-arrow-right bg-amber-100 text-yellow-800/70"></i></a>
                </div>
            </div>
        </div>
    </section>
    <!-- Testimonials Page End -->

    <!-- FAQ Page Start -->
    <section id="faq" class="px-4 py-10 md:pt-20 md:pb-16 sm:px-40">
        <div class="container mx-auto">
            <div class="relative w-full px-4 pb-4 text-center md:pb-10">
                <span class="bg-yellow-800/70 h-[1px] px-[30px] lg:px-[130px] absolute left-0 top-4 lg:top-6"></span>
                <h1 class="text-3xl font-bold text-yellow-800/70 lg:text-5xl"><span class="block sm:inline">Frequently</span> Asked Question</h1>
            </div>
            <div class="w-full">
                <div class="w-full">
                    <details class="relative flex flex-col items-end pt-3 text-sm pb-13 lg:pt-5 lg:pb-15 md:text-base">
                        <summary class="px-3 py-1 mb-2 md:py-3 md:px-5 bg-amber-100 rounded-4xl md:mb-0">Apakah roti di toko ini dibuat setiap hari?</summary>
                        <p class="absolute left-0 px-4 py-2 text-sm md:py-3 md:px-5 bg-yellow-800/70 rounded-4xl md:text-base">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Hic, officia?</p>
                    </details>
                </div>
                <div class="w-full">
                    <details class="relative flex flex-col items-end pt-3 text-sm pb-13 lg:pt-5 lg:pb-15 md:text-base">
                        <summary class="px-3 py-1 mb-2 md:py-3 md:px-5 bg-amber-100 rounded-4xl md:mb-0">Apakah bisa pre-order atau pesan duluan?</summary>
                        <p class="absolute left-0 px-4 py-2 text-sm md:py-3 md:px-5 bg-yellow-800/70 rounded-4xl md:text-base">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Hic, officia?</p>
                    </details>
                </div>
                <div class="w-full">
                    <details class="relative flex flex-col items-end pt-3 text-sm pb-13 lg:pt-5 lg:pb-15 md:text-base">
                        <summary class="px-3 py-1 mb-2 md:py-3 md:px-5 bg-amber-100 rounded-4xl md:mb-0">Apakah melayani pesanan untuk acara (sekolah, arisan, kantor)?</summary>
                        <p class="absolute left-0 px-4 py-2 text-sm md:py-3 md:px-5 bg-yellow-800/70 rounded-4xl md:text-base">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Hic, officia?</p>
                    </details>
                </div>
                <div class="w-full">
                    <details class="relative flex flex-col items-end pt-3 text-sm pb-13 lg:pt-5 lg:pb-15 md:text-base">
                        <summary class="px-3 py-1 mb-2 md:py-3 md:px-5 bg-amber-100 rounded-4xl md:mb-0">Bagaimana cara pembayaran?</summary>
                        <p class="absolute left-0 px-4 py-2 text-sm md:py-3 md:px-5 bg-yellow-800/70 rounded-4xl md:text-base">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Hic, officia?</p>
                    </details>
                </div>
                <div class="w-full">
                    <details class="relative flex flex-col items-end pt-3 text-sm pb-13 lg:pt-5 lg:pb-15 md:text-base">
                        <summary class="px-3 py-1 mb-2 md:py-3 md:px-5 bg-amber-100 rounded-4xl md:mb-0">Jam berapa toko buka?</summary>
                        <p class="absolute left-0 px-4 py-2 text-sm md:py-3 md:px-5 bg-yellow-800/70 rounded-4xl md:text-base">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Hic, officia?</p>
                    </details>
                </div>
            </div>
            <div class="flex justify-center w-full mt-5">
                <button class="px-3 py-1 text-sm duration-200 md:py-2 md:px-5 md:text-base rounded-4xl bg-amber-100 hover:bg-yellow-800/70 hover:text-amber-100">
                    <a href="{{ route('faq') }}" class="flex items-center gap-3">
                        See More <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </button>
            </div>
        </div>
    </section>
    <!-- FAQ Page End -->

    <!-- Contact & Location Page Start -->
    <section id="contact" class="px-4 py-10 md:pt-20 md:pb-16 sm:px-40">
        <div class="container mx-auto">
            <div class="relative w-full px-4 pb-5 text-center">
                <span class="bg-yellow-800/70 h-[1px] px-[45px] lg:px-[170px] absolute left-0 top-4 lg:top-6"></span>
                <h1 class="text-3xl font-bold text-yellow-800/70 lg:text-5xl"><span class="block sm:inline">Contact</span> & Location</h1>
            </div>
            <div class="w-full p-5 shadow-lg md:p-10 bg-amber-50">
                <div class="block w-full mb-10 md:flex md:gap-10">
                    <div class="flex flex-col w-full gap-5 mb-10 md:w-1/2 md:mb-0">
                        <h2 class="text-xl font-bold md:text-3xl">Contact Us</h2>
                        <p class="text-sm md:text-base">
                            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Repudiandae, obcaecati velit reiciendis in quo ipsa.
                        </p>
                        <div class="flex flex-col w-full gap-3">
                            <div class="w-full p-2 text-center bg-amber-100">
                                <span class="font-bold">CS:</span> 01234567890
                            </div>
                            <div class="w-full p-2 text-center bg-amber-100">
                                <span class="font-bold">SMA/WhatsApp:</span> 01234567890
                            </div>
                            <div class="w-full p-2 text-center bg-amber-100">
                                <span class="font-bold">Email:</span> hammad@gmail.com
                            </div>
                        </div>
                        <div class="flex justify-between w-full px-10 text-yellow-800/70">
                            <!-- Instagram -->
                            <!-- target blank untuk agar membuka tab baru -->
                            <a href="#" target="_blank" class="flex items-center justify-center mr-3 border rounded-full w-7 h-7 text-yellow-800/70 border-yellow-800/70 hover:border-violet-500 hover:bg-violet-500 hover:text-white">
                                <!-- fill-current agar si svg atau icon menyesuaikan dgn warna textnya -->
                                <svg role="img" width="15" class="fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <title>Instagram</title>
                                    <path d="M7.0301.084c-1.2768.0602-2.1487.264-2.911.5634-.7888.3075-1.4575.72-2.1228 1.3877-.6652.6677-1.075 1.3368-1.3802 2.127-.2954.7638-.4956 1.6365-.552 2.914-.0564 1.2775-.0689 1.6882-.0626 4.947.0062 3.2586.0206 3.6671.0825 4.9473.061 1.2765.264 2.1482.5635 2.9107.308.7889.72 1.4573 1.388 2.1228.6679.6655 1.3365 1.0743 2.1285 1.38.7632.295 1.6361.4961 2.9134.552 1.2773.056 1.6884.069 4.9462.0627 3.2578-.0062 3.668-.0207 4.9478-.0814 1.28-.0607 2.147-.2652 2.9098-.5633.7889-.3086 1.4578-.72 2.1228-1.3881.665-.6682 1.0745-1.3378 1.3795-2.1284.2957-.7632.4966-1.636.552-2.9124.056-1.2809.0692-1.6898.063-4.948-.0063-3.2583-.021-3.6668-.0817-4.9465-.0607-1.2797-.264-2.1487-.5633-2.9117-.3084-.7889-.72-1.4568-1.3876-2.1228C21.2982 1.33 20.628.9208 19.8378.6165 19.074.321 18.2017.1197 16.9244.0645 15.6471.0093 15.236-.005 11.977.0014 8.718.0076 8.31.0215 7.0301.0839m.1402 21.6932c-1.17-.0509-1.8053-.2453-2.2287-.408-.5606-.216-.96-.4771-1.3819-.895-.422-.4178-.6811-.8186-.9-1.378-.1644-.4234-.3624-1.058-.4171-2.228-.0595-1.2645-.072-1.6442-.079-4.848-.007-3.2037.0053-3.583.0607-4.848.05-1.169.2456-1.805.408-2.2282.216-.5613.4762-.96.895-1.3816.4188-.4217.8184-.6814 1.3783-.9003.423-.1651 1.0575-.3614 2.227-.4171 1.2655-.06 1.6447-.072 4.848-.079 3.2033-.007 3.5835.005 4.8495.0608 1.169.0508 1.8053.2445 2.228.408.5608.216.96.4754 1.3816.895.4217.4194.6816.8176.9005 1.3787.1653.4217.3617 1.056.4169 2.2263.0602 1.2655.0739 1.645.0796 4.848.0058 3.203-.0055 3.5834-.061 4.848-.051 1.17-.245 1.8055-.408 2.2294-.216.5604-.4763.96-.8954 1.3814-.419.4215-.8181.6811-1.3783.9-.4224.1649-1.0577.3617-2.2262.4174-1.2656.0595-1.6448.072-4.8493.079-3.2045.007-3.5825-.006-4.848-.0608M16.953 5.5864A1.44 1.44 0 1 0 18.39 4.144a1.44 1.44 0 0 0-1.437 1.4424M5.8385 12.012c.0067 3.4032 2.7706 6.1557 6.173 6.1493 3.4026-.0065 6.157-2.7701 6.1506-6.1733-.0065-3.4032-2.771-6.1565-6.174-6.1498-3.403.0067-6.156 2.771-6.1496 6.1738M8 12.0077a4 4 0 1 1 4.008 3.9921A3.9996 3.9996 0 0 1 8 12.0077"/>
                                </svg>
                            </a>
                            
                            <!-- Tiktok -->
                            <!-- target blank untuk agar membuka tab baru -->
                            <a href="#" target="_blank" class="flex items-center justify-center mr-3 border rounded-full w-7 h-7 text-yellow-800/70 border-yellow-800/70 hover:border-amber-500 hover:bg-amber-500 hover:text-white">
                                <!-- fill-current agar si svg atau icon menyesuaikan dgn warna textnya -->
                                <svg role="img" width="15" class="fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <title>TikTok</title>
                                    <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
                                </svg>
                            </a>

                            <!-- WhatsApp -->
                            <!-- target blank untuk agar membuka tab baru -->
                            <a href="#" target="_blank" class="flex items-center justify-center mr-3 border rounded-full w-7 h-7 text-yellow-800/70 border-yellow-800/70 hover:border-violet-500 hover:bg-violet-500 hover:text-white">
                                <!-- fill-current agar si svg atau icon menyesuaikan dgn warna textnya -->
                                <svg role="img" width="15" class="fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <title>WhatsApp</title>
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                </svg>
                            </a>
                            
                            <!-- youtube -->
                            <!-- target blank untuk agar membuka tab baru -->
                            <a href="#" target="_blank" class="flex items-center justify-center mr-3 border rounded-full w-7 h-7 text-yellow-800/70 border-yellow-800/70 hover:border-amber-500 hover:bg-amber-500 hover:text-white">
                                <!-- fill-current agar si svg atau icon menyesuaikan dgn warna textnya -->
                                <svg role="img" width="15" class="fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <title>YouTube</title>
                                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                </svg>
                            </a>
                            
                            <!-- Email -->
                            <!-- target blank untuk agar membuka tab baru -->
                            <a href="#" target="_blank" class="flex items-center justify-center mr-3 border rounded-full w-7 h-7 text-yellow-800/70 border-yellow-800/70 hover:border-violet-500 hover:bg-violet-500 hover:text-white">
                                <!-- fill-current agar si svg atau icon menyesuaikan dgn warna textnya -->
                                <svg role="img" width="15" class="fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <title>Gmail</title>
                                    <path d="M24 5.457v13.909c0 .904-.732 1.636-1.636 1.636h-3.819V11.73L12 16.64l-6.545-4.91v9.273H1.636A1.636 1.636 0 0 1 0 19.366V5.457c0-2.023 2.309-3.178 3.927-1.964L5.455 4.64 12 9.548l6.545-4.91 1.528-1.145C21.69 2.28 24 3.434 24 5.457z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <hr class="block w-full h-full mb-10 md:hidden text-yellow-800/70">
                    <div class="w-full md:w-1/2">
                        <div class="mb-5 text-xl font-bold text-center md:text-3xl">Our Location</div>
                        <div class="w-full rounded-lg bg-amber-100">
                            <div class="w-full">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d30819.19607016781!2d106.96784612299543!3d-6.403847180659645!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e699442f93b6e9f%3A0x756ba9dd466ed4a4!2sMetropolitan%20Mall%20Cileungsi!5e0!3m2!1sen!2sid!4v1748133116233!5m2!1sen!2sid" width="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                            <div class="w-full p-5 text-center">
                                <h3 class="mb-2 text-base font-bold md:text-2xl">Jakarta</h3>
                                <p class="text-sm md:text-base">Lorem ipsum dolor sit amet consectetur adipisicing elit. Est a quo magnam excepturi, possimus eligendi?</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex justify-center w-full mt-5">
                <button class="px-3 py-1 text-sm duration-200 md:py-2 md:px-5 md:text-base rounded-4xl bg-amber-100 hover:bg-yellow-800/70 hover:text-amber-100">
                    <a href="{{ route('contact') }}" class="flex items-center gap-3">
                        See More <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </button>
            </div>
            </div>
        </div>
    </section>
    <!-- Contact & Location Page End -->

    <!-- Footer Start -->
    @include('aulia-bakery-pages.elements.footer')
    <!-- Footer End -->

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>