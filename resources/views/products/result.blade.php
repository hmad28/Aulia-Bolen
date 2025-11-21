{{-- <ol>
@foreach ($products as $product)
    <li>
        <a href="{{ route('products.show', $product) }}">
            {{ $product->product_name }} (Rp{{ number_format($product->product_price, 0, ',', '.') }})
        </a>
    </li>
@endforeach
</ol> --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Our Products</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../docs/output.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <!-- Header Start -->
    @include('aulia-bakery-pages.elements.header', [
        'productsBg' => 'bg-yellow-800/70',
        'productsColor' => 'text-amber-100',
    ])
    <!-- Header End -->

    <section class="pt-20 pb-10 md:pt-32 md:pb-16 px-4 sm:px-40">
        <div class="container mx-auto">
            <div class="w-full px-4 text-center pb-5 relative">
                <span class="bg-yellow-800/70 h-[1px] px-[30px] lg:px-[200px] absolute left-0 top-4 lg:top-6"></span>
                <h1 class="text-3xl text-yellow-800/70 font-bold lg:text-5xl">Our Products</h1>
            </div>
            <div class="w-full flex gap-3 lg:gap-5 items-center border-y p-1 lg:p-2 border-yellow-800/70 mb-5 text-xs lg:text-base">
                <div class="relative" id="dropdownWrapper">
                    <button id="dropdownButton" class="flex items-center justify-between bg-amber-100 text-yellow-800/70 pl-2 pr-0 lg:px-4 py-1 lg:py-2 rounded-md hover:bg-amber-100/90 w-28 lg:w-48">
                        <span>Pilih Kategori</span>
                        <svg id="iconRight" class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                        <svg id="iconDown" class="w-4 h-4 ml-2 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <ul id="dropdownMenu" class="absolute hidden bg-amber-100 border mt-4 rounded-md border-yellow-800/70 shadow-md w-48 z-10">
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100 border-b border-yellow-800/70">Teknologi</a></li>
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100 border-b border-yellow-800/70">Pendidikan</a></li>
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100 border-b border-yellow-800/70">Kesehatan</a></li>
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100 border-b border-yellow-800/70">Olahraga</a></li>
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100 border-b border-yellow-800/70">Keuangan</a></li>
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">Keuangan</a></li>
                    </ul>
                </div>
                <div class="w-full flex items-center space-x-1 md:space-x-4 border-l border-yellow-800/70 px-2 py-1 lg:px-4 lg:py-2">
                    <div id="carousel" class="flex space-x-2 lg:space-x-3 overflow-hidden w-[148px] lg:w-[900px] 4k:w-[1230px]"></div>
                    <button id="nextBtn" class="text-yellow-800/70 hover:text-yellow-800/60 bg-amber-100 shadow-md rounded-full p-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="w-full flex justify-center relative mb-5">
                <form action="{{ route('result') }}" method="post" class="w-full flex items-center relative px-5">
                    @csrf
                    <i class="bi bi-search absolute left-8 text-gray-500"></i>
                    <input type="text" name="product_name" placeholder="Search" value="{{ request('product_name') }}"
                    class="pl-12 h-10 w-full bg-[#f0f0f0] text-[#333] rounded border-none">
                </form>
            </div>
            <div class="flex flex-wrap mb-3 md:mb-5">
                @forelse($products as $product)
                    <div class=" w-1/2 lg:w-1/5 px-2" onclick="window.location.href='{{ route('products.show', $product) }}'" style="cursor: pointer;">
                        <div class="overflow-hidden md:p-4 p-2 shadow-lg rounded-lg mb-4 bg-amber-100">
                            <img src="../images/{{ $product->product_img }}" alt="" class="mb-2 md:mb-4 rounded-lg w-full h-[140px] lg:h-[193px]">
                            <h3 class="text-lg font-sm lg:text-2xl md:mb-1 truncate">{{ $product->product_name }}</h3>
                            <p class="font-bold text-sm lg:text-base mb-3 md:mb-5">Rp{{ number_format($product->product_price, 0, ',', '.') }}</p>
                            <div class="w-full flex">
                                <a href="#" class="py-1 md:py-2 text-center text-white w-full bg-yellow-800/70 text-sm lg:text-base rounded-lg hover:shadow-lg hover:opacity-90 font-bold ">Beli!</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="w-full">
                        <div colspan="3" class="text-center">Produk tidak ditemukan</div>
                    </div>
                @endforelse
                <div class="w-full flex justify-center">
                    <div>{{ $products->links() }}</div>
                </div>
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