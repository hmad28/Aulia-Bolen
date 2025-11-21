<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>FAQ - Aulia Bakery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @include('aulia-bakery-pages.elements.header', [
            'faqBg' => 'bg-yellow-800/70',
            'faqColor' => 'text-amber-100',
        ])
    <!-- FREQUENTLY ASKED QUESTION PAGE -->
        <section class="pt-20 md:pt-32 pb-16 px-4 sm:px-40">
            <div class="container mx-auto">
                <div class="w-full px-4 text-center pb-10 relative">
                    <span class="bg-yellow-800/70 h-[1px] px-[30px] lg:px-[100px] absolute left-0 top-4 lg:top-6"></span>
                    <h1 class="text-3xl text-yellow-800/70 font-bold lg:text-5xl"><span class="block md:inline">Frequently</span> Asked Question</h1>
                </div>
                <div class="flex flex-col gap-10 w-full">
                    <details class="flex flex-col items-end w-full ">
                        <summary class="relative w-2/3 text-sm md:text-base md:w-fit bg-[#F5F5DC] p-4 rounded-full">
                            Apakah roti di toko ini dibuat setiap hari?
                            <img class="absolute w-[30px] h-[30px] bottom-[-5px] md:bottom-[-15px] right-[2px]" src="../images/segitiga-comment.png" alt="">
                        </summary>
                        <p class="relative mr-[50%] w-full text-sm md:text-base md:w-fit mt-3 md:mt-0 bg-[#CBA880] px-8 py-5 rounded-full">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                            <img class="absolute w-[43px] h-[23px] bottom-[0px] md:bottom-[-10px] left-[12px]" src="../images/segitiga-answer.png" alt="">
                        </p>
                    </details>
                    <details class="flex flex-col items-end w-full">
                        <summary class="relative w-2/3 text-sm md:text-base md:w-fit bg-[#F5F5DC] p-4 rounded-full">
                            Apakah bisa pre-order atau pesan duluan?
                            <img class="absolute w-[30px] h-[30px] bottom-[-5px] md:bottom-[-15px] right-[2px]" src="../images/segitiga-comment.png" alt="">
                        </summary>
                        <p class="relative mr-[50%] w-full text-sm md:text-base md:w-fit mt-3 md:mt-0 bg-[#CBA880] px-8 py-5 rounded-full">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                            <img class="absolute w-[43px] h-[23px] bottom-[0px] md:bottom-[-10px] left-[12px]" src="../images/segitiga-answer.png" alt="">
                        </p>
                    </details>
                    <details class="flex flex-col items-end w-full">
                        <summary class="relative w-2/3 text-sm md:text-base md:w-fit bg-[#F5F5DC] p-4 rounded-full">
                            Apakah melayani pesanan untuk acara (sekolah, arisan, kantor)?
                            <img class="absolute w-[30px] h-[30px] bottom-[-5px] md:bottom-[-15px] right-[2px]" src="../images/segitiga-comment.png" alt="">
                        </summary>
                        <p class="relative mr-[50%] w-full text-sm md:text-base md:w-fit mt-3 md:mt-0 bg-[#CBA880] px-8 py-5 rounded-full">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                            <img class="absolute w-[43px] h-[23px] bottom-[5px] md:bottom-[-10px] left-[12px]" src="../images/segitiga-answer.png" alt="">
                        </p>
                    </details>
                    <details class="flex flex-col items-end w-full">
                        <summary class="relative w-2/3 text-sm md:text-base md:w-fit bg-[#F5F5DC] p-4 rounded-full">
                            Bagaimana cara pembayaran?
                            <img class="absolute w-[30px] h-[30px] bottom-[-5px] md:bottom-[-15px] right-[2px]" src="../images/segitiga-comment.png" alt="">
                        </summary>
                        <p class="relative mr-[50%] w-full text-sm md:text-base md:w-fit mt-3 md:mt-0 bg-[#CBA880] px-8 py-5 rounded-full">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                            <img class="absolute w-[43px] h-[23px] bottom-[3px] md:bottom-[-10px] left-[12px]" src="../images/segitiga-answer.png" alt="">
                        </p>
                    </details>
                    <details class="flex flex-col items-end w-full">
                        <summary class="relative w-2/3 text-sm md:text-base md:w-fit bg-[#F5F5DC] p-4 rounded-full">Jam berapa toko bu
                            ka?
                            <img class="absolute w-[30px] h-[30px] bottom-[-5px] md:bottom-[-15px] right-[2px]" src="../images/segitiga-comment.png" alt="">
                        </summary>
                        <p class="relative mr-[50%] w-full text-sm md:text-base md:w-fit mt-3 md:mt-0 bg-[#CBA880] px-8 py-5 rounded-full">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                            <img class="absolute w-[43px] h-[23px] bottom-[-5px] md:bottom-[-10px] left-[12px]" src="../images/segitiga-answer.png" alt="">
                        </p>
                    </details>
                </div>
            </div>
        </section>

    @include('aulia-bakery-pages.elements.footer')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>