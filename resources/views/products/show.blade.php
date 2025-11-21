{{-- <h1>{{ $product->product_name }}</h1>
<p>Harga: Rp{{ number_format($product->product_price, 0, ',', '.') }}</p>
<a href="{{ route('products.index') }}">Kembali ke daftar</a> --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Product Detail</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    
    <!-- Header Start -->
    @include('aulia-bakery-pages.elements.header')
    <!-- Header End -->
    
    <section class="pt-18 pb-5 md:pt-28 md:pb-16 px-4 sm:px-40">
        <div class="container mx-auto">
            <div class="w-full block md:flex gap-10 mb-5 md:mb-8">
                <!-- gambar -->
                <div class="w-full md:w-1/2 mb-5 md:mb-0">
                    <div class="w-full mb-3 md:mb-5">
                        <img src="../images/{{ $product->product_img }}" alt="" class="w-full rounded-2xl h-[350px] md:h-[600px]">
                    </div>
                    <div class="w-full">
                        <button class="w-full p-4 rounded-lg text-sm md:text-base bg-yellow-800/70 text-white font-bold">Beli Sekarang!</button>
                    </div>
                </div>
                <!-- deskripsi produk -->
                <div class="w-full md:w-1/2">
                    <div class="w-full flex md:block items-center justify-between px-2 mb-5">
                        {{-- desktop --}}
                        <div class="md:w-full hidden md:flex md:gap-5 items-center">
                            <h3 class="text-xl md:text-3xl">{{ $product->product_name }}</h3>
                            <p class="py-[2px] text-center text-sm px-2 rounded-lg bg-slate-400">Ready</p>
                        </div>
                        {{-- mobile --}}
                        <div class="md:w-full block md:hidden md:gap-5 items-center">
                            <p class="py-[2px] text-center w-[50px] text-xs px-2 rounded-lg bg-slate-400 mb-1">Ready</p>
                            <h3 class="text-2xl md:text-3xl">{{ $product->product_name }}</h3>
                        </div>
                        <div class="md:w-full md:mb-10">
                            <div class="w-full text-2xl md:text-6xl font-bold">Rp {{ number_format($product->product_price, 0, ',', '.') }}</div>
                        </div>
                    </div>
                    <div class="w-full rounded-lg bg-amber-100 p-3 md:p-5">
                        <div class="text-base md:text-2xl font-bold mb-1 md:mb-3">Tentang</div>
                        <div class="text-xs md:text-base mb-3 md:mb-5">Kategori : {{ $product->product_category }}</div>
                        <p class="text-sm md:text-lg mb-5 md:mb-10">{{ $product->product_description }}</p>
                        <div class="text-base md:text-2xl font-bold md:mb-3">Composition</div>
                        <p class="text-sm md:text-lg mb-3 md:mb-5">{{ $product->product_composition }}</p>
                        <div class="text-xs md:text-base">Lorem ipsum dolor sit amet.</div>
                    </div>
                </div>
            </div>
            <div class="w-full rounded-lg border-2 border-dashed py-2 px-5 md:px-0 md:py-5 border-yellow-800/70 block md:flex items-center mb-5 md:mb-8">
                <div class="w-full md:w-1/4 text-center items-center px-8 py-5 md:p-5 border-b-2 border-r-0 md:border-b-0 md:border-r-2 border-dashed border-yellow-800/70">
                    <div class="w-full text-2xl font-bold mb-3">Ulasan Produk</div>
                    <div class="w-full flex gap-2 justify-center mb-3">
                        <div class="text-right text-amber-400">
                            <i class="fa-solid fa-star text-5xl"></i>
                        </div>
                        <div class="text-4xl text-left font-bold">
                            5.0<span class="text-base font-light text-slate-700">/5.0</span>
                        </div>
                    </div>
                    <div class="w-full text-sm">
                        <p>99% orang menyukai produk ini</p>
                    </div>
                </div>
                {{-- desktop --}}
                @foreach ( $testimonials->take(1) as $personal )
                    <div class="hidden md:block w-full md:w-4/6 pt-8 pb-0 md:py-5 pl-13 md:pl-20 pr-3 md:pr-8">
                        <div class="w-full rounded-2xl relative shadow-lg">
                            <div class="w-[100px] h-[100px] absolute border-8 -left-12 border-amber-100 rounded-full top-1 md:top-7">
                                <img src="../images/{{ $personal->testimonial_img }}" class="rounded-full w-full h-[85px]" alt="">
                            </div>
                            <div class="w-full py-1 md:py-3 pl-15 md:pl-20 pr-8 bg-yellow-800/70 flex items-center justify-between rounded-t-2xl">
                                <div class="text-sm md:text-lg font-bold text-white">{{ $personal->testimonial_name }}</div>
                                <div class="text-lg md:text-2xl text-amber-300">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= $personal->testimonial_star)
                                            <span class="text-yellow-300">★</span>
                                        @else
                                            <span>☆</span>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                            <div class="w-full pt-2 md:pt-3 pl-15 md:pl-20 pr-8 bg-amber-100">
                                <p class="text-xs md:text-sm">{{ $personal->testimonial_rating }}</p>
                            </div>
                            <div class="w-full flex justify-end bg-amber-100 py-3 pl-15 md:pl-20 pr-10 rounded-b-2xl">
                                <div class="text-xs md:text-sm font-bold flex gap-2 items-center">
                                    <i class="fa-solid fa-thumbs-up p-[6px] md:p-2 rounded-full bg-blue-600 text-amber-100 text-[10px] md:text-sm"></i>Testimonials
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                {{-- mobile --}}
                <div class="w-full flex md:hidden px-4 gap-3 lg:px-8 lg:gap-7 items-center pt-20 justify-center pb-5">
                    @foreach ( $testimonials->take(1) as $personal )
                        <div class="w-full lg:w-[270px] bg-amber-100 relative rounded-2xl pt-16 shadow-lg hover:transform hover:transition hover:-translate-y-2 hover:duration-200 hover:ease-in-out pb-5 px-2 md:px-4">
                            <div class="w-30 h-30 absolute -top-15 left-1/2 -translate-x-1/2 rounded-full border-10 border-amber-100">
                                <img src="../images/{{ $personal->testimonial_img }}" alt="" class="w-full h-[102px] rounded-full">
                            </div>
                            <div class="w-full flex flex-col">
                                <div class="w-full flex justify-center text-yellow-300 text-xl md:text-4xl mb-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= $personal->testimonial_star)
                                            <span class="text-yellow-300">★</span>
                                        @else
                                            <span>☆</span>
                                        @endif
                                    @endfor
                                </div>
                                <div class="w-full font-bold text-lg md:text-xl text-center mb-3">{{ $personal->testimonial_name }}</div>
                                <p class="w-full text-xs md:text-sm px-1 md:px-3 text-center">
                                    {{ $personal->testimonial_rating }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                    <div class="w-1/5 flex justify-center">
                        <a href="{{ route('testimonial.index') }}"><i class="fa-solid fa-arrow-right bg-amber-100 p-3 rounded-full text-yellow-800/70"></i></a>
                    </div>
                </div>
                <div class="hidden md:flex justify-center items-center p-5" onclick="window.location.href='{{ route('testimonial.index') }}'" style="cursor: pointer;">
                    <i class="fa-solid fa-arrow-right p-3 rounded-full bg-amber-100"></i>
                </div>
            </div>
            <div class="w-full py-4 px-8 rounded-lg bg-yellow-800/70 text-base md:text-2xl mb-5">
                yang lain juga membeli produk ini
            </div>
            <div class="flex flex-wrap mb-3 md:mb-5">
                @foreach ($otherProducts as $product)
                    <div class=" w-1/2 lg:w-1/5 px-2" onclick="window.location.href='{{ route('products.show', $product) }}'" style="cursor: pointer;">
                        <div class="overflow-hidden md:p-4 p-2 shadow-lg rounded-lg mb-4 bg-amber-100">
                            <img src="../images/{{ $product->product_img }}" alt="" class="mb-2 md:mb-4 rounded-lg w-full h-[140px] lg:h-[193px]">
                            <h3 class="text-lg font-sm lg:text-2xl md:mb-1 truncate">{{ $product->product_name }}</h3>
                            <p class="font-bold text-sm lg:text-base mb-3 md:mb-5">Rp{{ number_format($product->product_price, 0, ',', '.') }}</p>
                            <div class="w-full flex">
                                <a href="#" class="py-1 md:py-2 text-center text-white w-full bg-yellow-800/70 text-sm lg:text-base rounded-lg hover:shadow-lg hover:opacity-90 font-bold">Beli!</a>
                            </div>
                        </div>
                    </div>
                @endforeach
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


