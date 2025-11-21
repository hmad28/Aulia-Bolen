<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Contact & Location - Aulia Bakery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @include('aulia-bakery-pages.elements.header', [
            'contactBg' => 'bg-yellow-800/70',
            'contactColor' => 'text-amber-100',
        ])
    <section class="pt-20 md:pt-32 pb-16 px-4 sm:px-40">
        <div class="container mx-auto">
            <div class="w-full px-4 text-center pb-5 md:pb-10 relative">
                <span class="bg-yellow-800/70 h-[1px] px-[50px] lg:px-[180px] absolute left-0 top-4 lg:top-6"></span>
                <h1 class="text-3xl text-yellow-800/70 font-bold lg:text-5xl"><span class="block md:inline">Contact</span> & Location</h1>
            </div>    
            <!-- Content -->
            <div class="block md:flex gap-10 px-0 md:px-10 w-full">
                <!-- Left Container -->
                <div class="flex flex-col gap-3 md:gap-5 lg:w-1/2 mb-8 md:mb-0">
                    <h2 class="text-xl md:text-3xl font-bold text-black">Send Us A Message</h2>
                    <p class="text-sm md:text-base text-black mb-2 md:mb-0">Have a question or feedback? We're here to help! Feel free to send us a message using the features provided. Happy shopping!</p>
                    <!-- Card -->
                    <div class="w-full px-5">
                        <div class="bg-yellow-800/70 rounded-2xl p-5 flex flex-col gap-3 md:gap-6 items-center">
                            <h3 class="text-lg md:text-2xl font-bold pr-10 md:pr-24 text-white text-left mb-5">Hi! Need help? We're always ready to help you.</h3>
                            <div class="flex flex-col gap-3 md:gap-5 w-full">
                                <!-- Customer Service -->
                                <div class="flex items-center gap-3 bg-amber-100 rounded-lg px-5 py-3 cursor-pointer">
                                    <div class="w-12 h-12 flex items-center justify-center">
                                        <img class="w-full h-full" src="{{ asset('images/support_agent_24dp_E3E3E3_FILL0_wght400_GRAD0_opsz24.svg') }}" alt="Customer Service">
                                    </div>
                                    <div class="text-black">
                                        <h3 class="text-lg font-bold">CS</h3>
                                        <p class="text-sm">+62 877-8103-2211</p>
                                    </div>
                                </div>
                                <!-- SMS -->
                                <div class="flex items-center gap-3 bg-amber-100 rounded-lg px-5 py-3 cursor-pointer">
                                    <div class="w-12 h-12 flex items-center justify-center">
                                        <img class="w-full h-full" src="{{ asset('images/sms_24dp_E3E3E3_FILL0_wght400_GRAD0_opsz24.svg') }}" alt="SMS/WhatsApp">
                                    </div>
                                    <div class="text-black">
                                        <h3 class="text-lg font-bold">SMS/WhatsApp</h3>
                                        <p class="text-sm">+62 877-8103-2211</p>
                                    </div>
                                </div>
                                <!-- Email -->
                                <div class="flex items-center gap-3 bg-amber-100 rounded-lg px-5 py-3 cursor-pointer">
                                    <div class="w-12 h-12 flex items-center justify-center">
                                        <img class="w-full h-full" src="{{ asset('images/mail_24dp_E3E3E3_FILL0_wght400_GRAD0_opsz24.svg') }}" alt="Email">
                                    </div>
                                    <div class="text-black">
                                        <h3 class="text-lg font-bold">Email</h3>
                                        <p class="text-sm">Azemasyauqi@gmail.com</p>
                                    </div>
                                </div>
                            </div>
                            <hr class="border-t border-[#F5F5DC] w-full">
                            <div class="text-center">
                                <span class="block text-white mb-0 md:mb-2">Connect with us</span>
                                <div class="flex justify-center items-center w-full p-5 gap-5 md:gap-0 text-2xl text-white">
                                    <a class="ml-0 md:ml-[70px] justify-center" href="tele"><i class="fa-brands fa-telegram"></i></a>
                                    <a class="ml-0 md:ml-[70px] justify-center" href="tiktok"><i class="fa-brands fa-tiktok"></i></a>
                                    <a class="ml-0 md:ml-[70px] justify-center" href="instagram"><i class="fa-brands fa-instagram"></i></a>
                                    <a class="ml-0 md:ml-[70px] justify-center" href="facebook"><i class="fa-brands fa-facebook"></i></a>
                                    <a class="ml-0 md:ml-[70px] justify-center" href="x"><i class="fa-brands fa-x-twitter"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Right Container -->
                <div class="flex flex-col items-center gap-5 bg-amber-100 rounded-2xl pb-5 lg:w-1/2 vh-100">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d253840.49131650807!2d106.66470435843819!3d-6.22972092869574!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta%2C%20Daerah%20Khusus%20Ibukota%20Jakarta!5e0!3m2!1sid!2sid!4v1748132747746!5m2!1sid!2sid" 
                    class="w-full h-[80%] rounded-t-2xl border-0" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <div class="text-center gap-3 px-5 flex flex-col items-center">
                        <div class="text-xl md:text-3xl font-bold">JAKARTA</div>
                        <div class="text-sm md:text-base">Cibubur 1, Gg. Beriman III No.2 No.30A, RT.10/RW.12, Cibubur, Kec. Ciracas, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13720</div>
                    </div>
                    <a href="https://www.google.com/maps/place/Jakarta,+Daerah+Khusus+Ibukota+Jakarta" class="text-sm md:text-[14px] flex justify-center items-center gap-2 px-4 py-2 bg-[#CBA880] rounded-[15px] text-black no-underline">
                        Link peta toko kami <i class="fa-solid fa-arrow-right"></i>
                    </a>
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