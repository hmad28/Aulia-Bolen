<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Add a New Testimonial</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <h1 class="py-8 text-4xl font-bold text-center text-yellow-800/70">Add a New Testimonial</h1>
    <form action="{{ route('testimonial-admin.store') }}" method="post" enctype="multipart/form-data">
    @csrf
        <div class="flex flex-col items-center justify-center min-h-screen p-6 bg-gray-50">
            <h1 class="mb-3 text-xs font-bold tracking-wider text-gray-600 uppercase">Gambar</h1>
            <div class="flex justify-center w-full pb-10">
                <div class="p-3 bg-white shadow-xl rounded-3xl">
                    <input type="file" name="testimonial_img" class="block w-full text-sm text-gray-900 cursor-pointer form-control file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-800/70 file:text-white hover:file:bg-yellow-800/60">
                </div>
                @error('testimonial_img')
                    <small class="p-5 font-bold text-red-500">{{ $message }}</small>
                @enderror
            </div>
            <div class="w-full max-w-3xl">
                <div class="overflow-hidden bg-white shadow-xl rounded-2xl">
                    <div class="p-4 text-xl font-semibold text-white bg-gradient-to-r from-yellow-800/70 to-amber-100">
                        Detail Testimonial
                    </div>
                    <table class="min-w-full text-sm text-gray-700 table-auto ">
                        <thead class="text-xs tracking-wider text-gray-600 uppercase bg-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left">Nama Testimonial</th>
                                <th class="px-6 py-4 text-left">Status Testimonial</th>
                                <th class="px-6 py-4 text-left w-[30%]">Penilaian Produk</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 ">
                            <tr class="transition duration-200 hover:bg-gray-50">
                                <td class="px-6 py-4"><input type="text" name="testimonial_name" class="w-full p-2 form-control"  placeholder="Nama Testimonial"></td>
                                <td class="px-6 py-4"><input type="text" name="testimonial_status" class="w-full p-2 form-control"  placeholder="Status Testimonial"></td>
                                <td class="px-6 py-4">
                                    <select name="testimonial_star" class="w-full p-2 form-control ">
                                        <option disabled selected>Pilih Bintang</option>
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
                <div class="flex justify-between w-full p-2">
                    @error('testimonial_name')
                        <small class="p-5 font-bold text-red-500">{{ $message }}</small>
                    @enderror
                    @error('testimonial_status')
                        <small class="p-5 font-bold text-red-500">{{ $message }}</small>
                    @enderror
                    @error('testimonial_star')
                        <small class="p-5 font-bold text-red-500">{{ $message }}</small>
                    @enderror
                </div>
                <div class="overflow-hidden bg-white shadow-xl rounded-2xl">
                    <table class="min-w-full text-sm text-gray-700 table-auto ">
                        <thead class="text-xs tracking-wider text-gray-600 uppercase bg-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left">Ulasan Produk</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr class="transition duration-200 hover:bg-gray-50">
                                <td class="px-6 py-4"><textarea name="testimonial_rating" class="w-full p-2 form-control" rows="4" placeholder="Ulasan produk..."></textarea></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="flex justify-between w-full p-2">
                    @error('testimonial_rating')
                        <small class="p-5 font-bold text-red-500">{{ $message }}</small>
                    @enderror
                </div>
                <div class="flex justify-between w-full mt-10">
                    <a href="{{ route('testimonial-admin.index') }}" class="px-5 py-3 text-sm font-semibold text-white bg-black shadow-xl rounded-2xl">Back to Testimonial Dashboard</a>
                    <input type="submit" value="Save" name="submit" class="px-5 py-3 text-sm font-semibold text-white bg-blue-600 shadow-xl cursor-pointer rounded-2xl hover:bg-blue-600/90">
                </div>
            </div>
        </div>
    </form>
</body>
</html>