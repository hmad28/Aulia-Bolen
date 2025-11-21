<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Best Seller - Aulia Bakery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @include('aulia-bakery-pages.elements.header', [
            'bestBg' => 'bg-yellow-800/70',
            'bestColor' => 'text-amber-100',
        ])

    <section class="pt-20 pb-10 md:pt-32 md:pb-16 px-4 sm:px-40">
        <div class="container mx-auto">
            <div class="w-full px-4 text-center pb-5 md:pb-10 relative">
                <span class="bg-yellow-800/70 h-[1px] px-[35px] lg:px-[200px] absolute left-0 top-4 lg:top-6"></span>
                <h1 class="text-3xl text-yellow-800/70 font-bold lg:text-5xl">Best Seller</h1>
            </div>
            <div class="flex flex-wrap mb-10 md:mb-8">
                @foreach ($products as $product)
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
                @endforeach
            </div>
            <div class="w-full flex justify-center items-center">
                <div>{{ $products->links() }}</div>
            </div>
            <div class="w-full px-4 text-center pb-5 md:pb-10 relative">
                <span class="bg-yellow-800/70 h-[1px] px-[25px] lg:px-[200px] absolute left-0 top-4 lg:top-6"></span>
                <h1 class="text-3xl text-yellow-800/70 font-bold lg:text-5xl">Special Offer</h1>
            </div>
            <div class="flex flex-wrap mb-5">
                <div class=" w-full lg:w-1/3 px-3">
                    <div class="overflow-hidden p-4  shadow-lg rounded-lg mb-6 md:mb-4 bg-amber-100"  onclick="window.location.href='../includes/product-detail.html'" style="cursor: pointer;">
                        <img src="../images/insertpichere.jpg" alt="" class="mb-4 rounded-lg">
                        <h3 class="text-lg font-sm lg:text-2xl mb-1 truncate">Nama Produk</h3>
                        <p class="font-bold text-sm lg:text-base mb-5">Rp 00.000</p>
                        <div class="w-full flex">
                            <a href="#" class="py-2 text-center text-white w-full bg-yellow-800/70 text-sm lg:text-base rounded-lg hover:shadow-lg hover:opacity-90 font-bold ">Beli!</a>
                        </div>
                    </div>
                </div>
                <div class=" w-full lg:w-1/3 px-3">
                    <div class="overflow-hidden p-4  shadow-lg rounded-lg mb-6 md:mb-4 bg-amber-100"  onclick="window.location.href='../includes/product-detail.html'" style="cursor: pointer;">
                        <img src="../images/insertpichere.jpg" alt="" class="mb-4 rounded-lg">
                        <h3 class="text-lg font-sm lg:text-2xl mb-1 truncate">Nama Produk</h3>
                        <p class="font-bold text-sm lg:text-base mb-5">Rp 00.000</p>
                        <div class="w-full flex">
                            <a href="#" class="py-2 text-center text-white w-full bg-yellow-800/70 text-sm lg:text-base rounded-lg hover:shadow-lg hover:opacity-90 font-bold ">Beli!</a>
                        </div>
                    </div>
                </div>
                <div class=" w-full lg:w-1/3 px-3">
                    <div class="overflow-hidden p-4  shadow-lg rounded-lg mb-6 md:mb-4 bg-amber-100"  onclick="window.location.href='../includes/product-detail.html'" style="cursor: pointer;">
                        <img src="../images/insertpichere.jpg" alt="" class="mb-4 rounded-lg">
                        <h3 class="text-lg font-sm lg:text-2xl mb-1 truncate">Nama Produk</h3>
                        <p class="font-bold text-sm lg:text-base mb-5">Rp 00.000</p>
                        <div class="w-full flex">
                            <a href="#" class="py-2 text-center text-white w-full bg-yellow-800/70 text-sm lg:text-base rounded-lg hover:shadow-lg hover:opacity-90 font-bold ">Beli!</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    @include('aulia-bakery-pages.elements.footer')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>