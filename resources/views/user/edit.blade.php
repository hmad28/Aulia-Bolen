<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Profile</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <div class="container p-5 md:p-0">
        <div class="md:max-w-lg mx-auto p-6 bg-amber-100 rounded-2xl shadow-lg md:mt-10">
            <h2 class="text-xl font-semibold text-yellow-800/70 mb-4">Edit Profile</h2>
            @if (session('success'))
                <p style="color: green;">{{ session('success') }}</p>
            @endif
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <!-- Edit Profile Image -->
                <div class="mb-4">
                    @if ($user->user_img)
                    <div class="w-full flex justify-center items-center flex-col py-2">
                        <p class="mb-4 px-5 py-2 bg-yellow-800/70 text-amber-100 rounded-xl">Foto Sekarang:</p>
                        <img src="{{ asset('storage/profile/' . $user->user_img) }}" class="rounded-full w-[200px] h-[200px] p-2 bg-yellow-800/70">
                    </div>
                    @endif
                    <label class="block text-yellow-800/70 font-medium mb-2">New Profile Image</label>
                    <input type="file" class="block w-full text-sm text-yellow-800/70 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-yellow-800/70 file:text-amber-100 hover:file:bg-yellow-800/90" name="user_img" accept="image/*"/>
                </div>
                @error('user_img')
                    <div class="text-red-500 text-sm mb-2 font-bold">{{ $message }}</div>
                @enderror
    
                <!-- Edit Email -->
                <div class="mb-4">
                    <label class="block text-yellow-800/70 font-medium mb-2" for="email">Email</label>
                    <input name="email" type="email" class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-800/70 bg-white text-yellow-800/70" placeholder="your@email.com" value="{{ $user->email }}"/>
                </div>
                @error('email')
                    <div class="text-red-500 text-sm mb-2 font-bold">{{ $message }}</div>
                @enderror
    
                <!-- Edit Password -->
                <div class="mb-8">
                    <label class="block text-yellow-800/70 font-medium mb-2" for="password">New Password</label>
                    <input name="password" type="password" class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-800/70 bg-white text-yellow-800/70" placeholder="Enter new password"/>
                </div>
                @error('password')
                    <div class="text-red-500 text-sm mb-2 font-bold">{{ $message }}</div>
                @enderror
                <!-- Submit Button -->
                <div class="flex justify-between">
                    <a href="{{ route('dashboard') }}" class="px-6 py-2 bg-black text-white font-semibold rounded-lg hover:bg-yellow-800/90 transition duration-200 text-xs md:text-base">
                    Back to Dashboard
                    </a>
                    <button type="submit" class="px-6 py-2 bg-yellow-800/70 text-white font-semibold rounded-lg hover:bg-yellow-800/90 transition duration-200 text-xs md:text-base">
                    Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>