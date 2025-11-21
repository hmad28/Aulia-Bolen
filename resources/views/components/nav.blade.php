<nav class="bg-amber-100" x-data="{isOpen: false}">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center">
                <div class="shrink-0">
                    <a href="{{ route('index') }}" class="font-bold text-2xl text-yellow-800/70 block py-6">Aulia Bakery</a>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <x-nav-link href="{{ route('dashboard') }}" :current="Route::currentRouteNamed('dashboard')">Home</x-nav-link>
                        <x-nav-link href="{{ route('category-admin.index') }}" :current="Route::is('category-admin.index') || Route::is('category-admin.result')">Category</x-nav-link>
                        <x-nav-link href="{{ route('product-admin.index') }}" :current="Route::is('product-admin.index') || Route::is('product-admin.result')">Product</x-nav-link>
                        <x-nav-link href="{{ route('testimonial-admin.index') }}" :current="Route::currentRouteNamed('testimonial-admin.index')">Testimonial</x-nav-link>
                    </div>
                </div>
                </div>
                <div class="hidden md:block">
                <div class="ml-4 flex items-center md:ml-6">
                    <div class="relative ml-3">
                    <div>
                        <button type="button" @click="isOpen = !isOpen"
                        class="relative flex max-w-xs items-center rounded-full bg-yellow-800/70 text-sm focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-yellow-800/70 focus:outline-hidden" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                        <span class="absolute -inset-1.5"></span>
                        <span class="sr-only">Open user menu</span>
                        <img class="size-8 rounded-full" src="{{ Auth::user()->user_img ? asset('storage/profile/' . Auth::user()->user_img) : asset('images/profile.jpg') }}" alt="">
                        </button> 
                    </div>
                    <div x-show="isOpen" 
                    x-transition:enter="transition ease-out duration-100 transform" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75 transform" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                    class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-yellow-800/70 focus:outline-hidden" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1">
                        <!-- Active: "bg-gray-100 outline-hidden", Not Active: "" -->
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700" role="menuitem" tabindex="-1" id="user-menu-item-0">Your Profile</a>
                       <form action="{{ route('logout') }}" method="POST" class="block px-4 py-2 text-sm text-gray-700 cursor-pointer">
                            @csrf
                            <button type="submit">Log out</button>
                        </form>
                    </div>
                    </div>
                </div>
                </div>
                <div class="-mr-2 flex md:hidden">
                <!-- Mobile menu button -->
                <button type="button" @click="isOpen = !isOpen"
                class="relative inline-flex items-center justify-center rounded-md bg-yellow-800/70 p-2 text-amber-100 hover:bg-yellow-800/50 hover:text-amber-100 focus:ring-2 focus:ring-yellow-800 focus:ring-offset-2 focus:ring-offset-yellow-800/70 focus:outline-hidden" aria-controls="mobile-menu" aria-expanded="false">
                    <span class="absolute -inset-0.5"></span>
                    <span class="sr-only">Open main menu</span>
                    <svg :class="{ 'hidden': isOpen, 'block': !isOpen }" class=" size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg :class="{ 'block': isOpen, 'hidden': !isOpen, }" class=" size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
                </div>
            </div>
            </div>

            <div x-show="isOpen" class="md:hidden" id="mobile-menu">
            <div class="space-y-1 px-2 pt-2 pb-3 sm:px-3">
                <!-- Current: "bg-gray-900 text-yellow-800/70", Default: "text-yellow-800/70 hover:bg-yellow-800/50 hover:text-amber-100" -->
                <x-nav-link-mobile href="{{ route('dashboard') }}" :current="Route::currentRouteNamed('dashboard')">Home</x-nav-link-mobile>
                <x-nav-link-mobile href="{{ route('category-admin.index') }}" :current="Route::is('category-admin.index') || Route::is('category-admin.result')">Category</x-nav-link-mobile>
                <x-nav-link-mobile href="{{ route('product-admin.index') }}" :current="Route::is('product-admin.index') || Route::is('product-admin.result')">Product</x-nav-link-mobile>
                <x-nav-link-mobile href="{{ route('testimonial-admin.index') }}" :current="Route::currentRouteNamed('testimonial-admin.index')">Testimonial</x-nav-link-mobile>
            </div>
            <div class="border-t border-yellow-800/70 pt-4 pb-3">
                <div class="flex items-center px-5">
                <div class="shrink-0">
                    <img class="size-10 rounded-full" src="{{ asset('images/Hammad-min.png') }}" alt="hammad">
                </div>
                <div class="ml-3">
                    <div class="text-base/5 font-medium text-yellow-800/70">{{ Auth::user()->name }}</div>
                    <div class="text-sm font-medium text-yellow-800/50">{{ Auth::user()->email }}</div>
                </div>
                </div>
                <div class="mt-3 space-y-1 px-2">
                    <a href="{{ route('profile.edit') }}" class="block rounded-md px-3 py-2 text-base font-medium text-yellow-800/70 hover:bg-yellow-800/50 hover:text-amber-100">Your Profile</a>
                    <form action="{{ route('logout') }}" method="POST" class="block rounded-md px-3 py-2 text-base font-medium text-yellow-800/70 hover:bg-yellow-800/50 hover:text-amber-100">
                        @csrf
                        <button type="submit">Log Out</button>
                    </form>
                </div>
            </div>
            </div>
        </nav>