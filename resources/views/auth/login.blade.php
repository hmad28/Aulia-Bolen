<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sign In</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-amber-100">
    <section class="px-4 pt-20 pb-16 sm:px-40">
        <div class="container mx-auto">
            <div class="relative w-full px-4 pb-5 text-center">
                <span class="bg-yellow-800/70 h-[1px] xl:px-[250px] absolute left-0 top-6 px-[50px] sm:px-[70px] md:px-[100px] lg:px-[150px]"></span>
                <h1 class="text-4xl font-bold text-yellow-800/70 lg:text-5xl">Sign In</h1>
            </div>
            @if (session('message'))
                <div class="w-full p-4 text-center text-white bg-red-600 alert alert-success rounded-xl">
                    {{ session('message') }}
                </div>
            @endif
            <div class="flex justify-center w-full py-10">
                <form action="{{ url('login') }}" method="POST" class="p-5 border-2 border-dashed shadow-2xl w-80 lg:w-100 border-yellow-800/70 lg:p-10 rounded-2xl">
                    @csrf
                    <div class="mb-5 text-3xl font-bold text-center text-yellow-800/70">Aulia Bakery</div>
                    <hr class="mb-5 text-yellow-800/70">
                    <div class="mb-5">
                        <label for="email" class="font-bold text-yellow-800/70">Email</label>
                        <input type="text" class="w-full px-2 py-2 rounded-lg text-amber-100 bg-yellow-800/70" placeholder="Enter Your Email" name="email">
                        @error('email')
                            <div class="mb-2 text-sm font-bold text-red-500">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-10">
                        <label for="password" class="font-bold text-yellow-800/70">Password</label>
                        <input type="text" class="w-full px-2 py-2 rounded-lg text-amber-100 bg-yellow-800/70" placeholder="Enter Your Password" name="password">
                        @error('password')
                            <div class="mb-2 text-sm font-bold text-red-500">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="w-full px-3 py-2 font-bold cursor-pointer bg-yellow-800/70 rounded-xl text-amber-100 hover:shadow-xl">Sign In</button>
                </form>
            </div>
        </div>
    </section>
</body>
</html>