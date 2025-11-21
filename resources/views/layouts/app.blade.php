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
    <section class="pt-20 pb-16 px-4 sm:px-40">
        <div class="container mx-auto">
            <div class="w-full px-4 text-center pb-5 relative">
                <span class="bg-yellow-800/70 h-[1px] px-[250px] absolute left-0 top-6"></span>
                <h1 class="text-4xl text-yellow-800/70 font-bold lg:text-5xl">Sign In</h1>
            </div>
            <div class="w-full flex py-10 justify-center">
                <form class="w-100 border-2 border-dashed border-yellow-800/70 shadow-2xl py-10 px-10 rounded-2xl">
                    <div class="text-3xl text-center font-bold text-yellow-800/70 mb-5">Aulia Bakery</div>
                    <hr class="text-yellow-800/70 mb-5">
                    <label for="username" class="text-yellow-800/70 font-bold">Username</label>
                    <input type="text" class="text-amber-100 w-full py-2 px-2 bg-yellow-800/70 rounded-lg mb-5" placeholder="Enter Your Username" name="username">
                    <label for="password" class="text-yellow-800/70 font-bold">Password</label>
                    <input type="text" class="text-amber-100 w-full py-2 px-2 bg-yellow-800/70 rounded-lg mb-10" placeholder="Enter Your Password" name="password">
                    <button onclick="window.location.href='{{ route('dashboard') }}'" class="py-2 px-3 bg-yellow-800/70 w-full rounded-xl text-amber-100 font-bold cursor-pointer hover:shadow-xl">Sign In</button>
                </form>
            </div>
        </div>
    </section>
</body>
</html>