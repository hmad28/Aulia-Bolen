<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit a Testimonial</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <h1 class="text-4xl font-bold text-center text-yellow-800/70 py-8">Edit a Testimonial</h1>
    <form action="{{ route('testimonial-admin.store') }}" method="post" enctype="multipart/form-data">
    @csrf
        <div class="p-6 bg-gray-50 min-h-screen flex flex-col items-center justify-center">
            <h1 class="text-gray-600 uppercase text-xs tracking-wider font-bold mb-3">Gambar</h1>
            <div class="w-full flex justify-center pb-5">
                <div class="p-3 rounded-3xl shadow-xl bg-white">
                    <img src="{{ asset('images/' . $testimonial_admin->testimonial_img) }}" alt="" name="testimonial_img" class="form-control block w-full text-sm text-gray-900 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-800/70 file:text-white hover:file:bg-yellow-800/60 cursor-pointer rounded-2xl h-[276px] mb-3">
                    <input type="file" name="testimonial_img" class="form-control block w-full text-sm text-gray-900 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-800/70 file:text-white hover:file:bg-yellow-800/60 cursor-pointer" value="../images/{{ $testimonial_admin->testimonial_img }}">
                </div>
            </div>
            @error('testimonial_img')
                <small class="text-red-500 p-5 font-bold">{{ $message }}</small>
            @enderror
            <div class="w-full max-w-3xl pt-5">
                <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
                    <div class="p-4 bg-gradient-to-r from-yellow-800/70 to-amber-100 text-white text-xl font-semibold">
                        Detail Testimonial
                    </div>
                    <table class="min-w-full table-auto text-sm text-gray-700 ">
                        <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                            <tr>
                                <th class="px-6 py-4 text-left">Nama Testimonial</th>
                                <th class="px-6 py-4 text-left">Status Testimonial</th>
                                <th class="px-6 py-4 text-left w-[30%]">Penilaian Produk</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 ">
                            <tr class="hover:bg-gray-50 transition duration-200">
                                <td class="px-6 py-4"><input type="text" name="testimonial_name" class="form-control p-2 w-full"  placeholder="Nama Testimonial" value="{{ $testimonial_admin->testimonial_name }}"></td>
                                <td class="px-6 py-4"><input type="text" name="testimonial_status" class="form-control p-2 w-full"  placeholder="Status Testimonial" value="{{ $testimonial_admin->testimonial_status }}"></td>
                                <td class="px-6 py-4">
                                    <select name="testimonial_star" class="form-control p-2 w-full ">
                                        <option value="{{ $testimonial_admin->testimonial_star }}">{{ $testimonial_admin->testimonial_star }}</option>
                                        <option value="1" class="text-yellow-400">★</option>
                                        <option value="2" class="text-yellow-400">★★</option>
                                        <option value="3" class="text-yellow-400">★★★</option>
                                        <option value="4" class="text-yellow-400">★★★★</option>
                                        <option value="5" class="text-yellow-400">★★★★★</option>
                                    </select>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="w-full flex justify-between p-2">
                    @error('testimonial_name')
                        <small class="text-red-500 p-5 font-bold">{{ $message }}</small>
                    @enderror
                    @error('testimonial_status')
                        <small class="text-red-500 p-5 font-bold">{{ $message }}</small>
                    @enderror
                    @error('testimonial_star')
                        <small class="text-red-500 p-5 font-bold">{{ $message }}</small>
                    @enderror
                </div>
                <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
                    <table class="min-w-full table-auto text-sm text-gray-700 ">
                        <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                            <tr>
                                <th class="px-6 py-4 text-left">Ulasan Produk</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr class="hover:bg-gray-50 transition duration-200">
                                <td class="px-6 py-4"><textarea name="testimonial_rating" class="form-control p-2 w-full" rows="4" placeholder="Ulasan produk..." value="{{ $testimonial_admin->testimonial_rating }}">{{ $testimonial_admin->testimonial_rating }}</textarea></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="w-full flex justify-between p-2">
                    @error('testimonial_rating')
                        <small class="text-red-500 p-5 font-bold">{{ $message }}</small>
                    @enderror
                </div>
                <div class="w-full flex mt-10 justify-between">
                    <a href="{{ route('testimonial-admin.index') }}" class="text-sm font-semibold py-3 px-5 rounded-2xl bg-black text-white shadow-xl">Back to Testimonial Dashboard</a>
                    <input type="submit" value="Save" name="submit" class="text-sm font-semibold py-3 px-5 rounded-2xl bg-blue-600 hover:bg-blue-600/90 text-white shadow-xl cursor-pointer">
                </div>
            </div>
        </div>
    </form>
</body>
</html>