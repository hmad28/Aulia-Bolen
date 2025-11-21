

<header class="absolute left-0 z-10 flex items-center w-full bg-amber-100">
    <div class="container mx-auto">
        <div class="relative flex items-center justify-between">
            <div class="pl-4 pr-3 lg:px-15 w-[40%] sm:w-[18%]">
                    <a href="{{ route('index') }}" class="block py-4 text-base font-bold md:text-2xl text-yellow-800/70 md:py-6">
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
                    <ul class="block space-y-1 lg:flex lg:space-x-2">
                        <li class="group">
                            {{-- <a href="{{ route('best') }}" class="text-base {{ ($bestColor ?? 'text-yellow-800/70') . ' ' . ($bestBg ?? 'bg-transparent') }} py-1 px-2 mx-6 flex group-hover:text-amber-100 group-hover:bg-yellow-700/80 rounded-2xl duration-200">Best Seller</a> --}}
                            <a href="{{ route('best') }}" class="text-sm md:text-base {{ ($bestColor ?? 'text-yellow-800/70') . ' ' . ($bestBg ?? 'bg-transparent') }} py-1 w-full px-2 md:px-4 flex group-hover:text-amber-100 group-hover:bg-yellow-700/80 rounded-2xl duration-200">Best Seller</a>
                        </li>
                        <li class="group">
                            {{-- <a href="{{ route('products.index') }}" class="text-base {{ ($productsColor ?? 'text-yellow-800/70') . ' ' . ($productsBg ?? 'bg-transparent') }} py-1 px-2 mx-6 flex group-hover:text-amber-100 group-hover:bg-yellow-700/80 rounded-2xl duration-200">Our Products</a> --}}
                            <a href="{{ route('products.index') }}" class="text-sm md:text-base {{ ($productsColor ?? 'text-yellow-800/70') . ' ' . ($productsBg ?? 'bg-transparent') }} py-1 w-full px-2 md:px-4 flex group-hover:text-amber-100 group-hover:bg-yellow-700/80 rounded-2xl duration-200">Our Products</a>
                        </li>
                        <li class="group">
                            {{-- <a href="{{ route('about') }}" class="text-base {{ ($aboutColor ?? 'text-yellow-800/70') . ' ' . ($aboutBg ?? 'bg-transparent') }} py-1 px-2 mx-6 flex group-hover:text-amber-100 group-hover:bg-yellow-700/80 rounded-2xl duration-200">About Us</a> --}}
                            <a href="{{ route('about') }}" class="text-sm md:text-base {{ ($aboutColor ?? 'text-yellow-800/70') . ' ' . ($aboutBg ?? 'bg-transparent') }} py-1 w-full px-2 md:px-4 flex group-hover:text-amber-100 group-hover:bg-yellow-700/80 rounded-2xl duration-200">About Us</a>
                        </li>
                        <li class="group">
                            {{-- <a href="{{ route('testimonial.index') }}" class="text-base py-1 px-2 mx-6 flex {{ ($testimonialsColor ?? 'text-yellow-800/70') . ' ' . ($testimonialsBg ?? 'bg-transparent') }} rounded-2xl   group-hover:text-amber-100 group-hover:bg-yellow-700/80 duration-200">Testimonials</a> --}}
                            <a href="{{ route('testimonial.index') }}" class="text-sm md:text-base {{ ($testimonialsColor ?? 'text-yellow-800/70') . ' ' . ($testimonialsBg ?? 'bg-transparent') }} py-1 w-full px-2 md:px-4 flex group-hover:text-amber-100 group-hover:bg-yellow-700/80 rounded-2xl duration-200">Testimonials</a>
                        </li>
                        <li class="group">
                            {{-- <a href="{{ route('faq') }}" class="text-base {{ ($faqColor ?? 'text-yellow-800/70') . ' ' . ($faqBg ?? 'bg-transparent') }} py-1 px-2 mx-6 flex group-hover:text-amber-100 group-hover:bg-yellow-700/80 rounded-2xl duration-200">FAQ</a> --}}
                            <a href="{{ route('faq') }}" class="text-sm md:text-base {{ ($faqColor ?? 'text-yellow-800/70') . ' ' . ($faqBg ?? 'bg-transparent') }} py-1 w-full px-2 md:px-4 flex group-hover:text-amber-100 group-hover:bg-yellow-700/80 rounded-2xl duration-200">FAQ</a>
                        </li>
                        <li class="group">
                            {{-- <a href="{{ route('contact') }}" class="text-base {{ ($contactColor ?? 'text-yellow-800/70') . ' ' . ($contactBg ?? 'bg-transparent') }} py-1 px-2 mx-6 flex group-hover:text-amber-100 group-hover:bg-yellow-700/80 rounded-2xl duration-200">Contact & Location</a> --}}
                            <a href="{{ route('contact') }}" class="text-sm md:text-base {{ ($contactColor ?? 'text-yellow-800/70') . ' ' . ($contactBg ?? 'bg-transparent') }} py-1 w-full px-2 md:px-4 flex group-hover:text-amber-100 group-hover:bg-yellow-700/80 rounded-2xl duration-200">Contact & Location</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</header>