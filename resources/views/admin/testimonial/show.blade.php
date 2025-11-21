<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"/>
</head>
<body>
    <div class="p-6 bg-gray-50 min-h-screen flex flex-col items-center justify-center">
        <h1 class="text-gray-600 uppercase text-xs tracking-wider font-bold mb-3">Gambar</h1>
        <div class="w-full flex justify-center pb-10">
            <div class="p-3 rounded-3xl shadow-xl bg-white">
                <img src="../images/{{ $person->testimonial_img }}" alt="" class="w-[300px] rounded-2xl h-[276px]">
            </div>
        </div>
        <div class="w-full max-w-3xl">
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
                            <td class="px-6 py-4"><input type="text" name="testimonial_name" class="form-control p-2 w-full"  placeholder="Nama Testimonial" value="{{ $person->testimonial_name }}"></td>
                            <td class="px-6 py-4"><input type="text" name="testimonial_status" class="form-control p-2 w-full"  placeholder="Status Testimonial" value="{{ $person->testimonial_status }}"></td>
                            <td class="px-6 py-4">
                                <select name="testimonial_star" class="form-control p-2 w-full ">
                                    <option value="{{ $person->testimonial_star }}">{{ $person->testimonial_star }}</option>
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
                            <td class="px-6 py-4"><textarea name="testimonial_rating" class="form-control p-2 w-full" rows="4" placeholder="Ulasan produk..." value="{{ $person->testimonial_rating }}">{{ $person->testimonial_rating }}</textarea></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="w-full flex mt-10 gap-5">
                <a href="{{ route('testimonial-admin.index') }}" class="text-sm font-semibold py-3 px-5 rounded-2xl bg-black text-white shadow-xl">Back to Testimonial Dashboard</a>
                <a href="{{ route('testimonial-admin.edit', $person->id) }}" class="text-sm font-semibold py-3 px-5 rounded-2xl bg-green-600 text-white shadow-xl">Edit</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>