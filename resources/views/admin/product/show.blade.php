<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Product Detail</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <div class="p-6 bg-gray-50 min-h-screen flex flex-col items-center justify-center">
        <h1 class="text-gray-600 uppercase text-xs tracking-wider font-bold mb-3">Gambar</h1>
        <div class="w-full flex justify-center pb-10">
            <div class="p-3 rounded-3xl shadow-xl bg-white">
                @if ($products)
                    <img src="../images/{{ $products->product_img }}" alt="" class="w-[300px] rounded-2xl h-[276px]">
                @else
                    <p class="text-red-500">Produk tidak ditemukan.</p>
                @endif
            </div>
        </div>
        <div class="w-full max-w-3xl">
            <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
                <div class="p-4 bg-gradient-to-r from-yellow-800/70 to-amber-100 text-white text-xl font-semibold">
                    Detail Produk
                </div>
                <table class="min-w-full table-auto text-xs md:text-sm text-gray-700">
                    <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-2 md:px-6 py-4 text-left">Nama Produk</th>
                            <th class="px-2 md:px-6 py-4 text-left">Harga Produk</th>
                            <th class="px-2 md:px-6 py-4 text-left">Kategori Produk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 ">
                        <tr class="hover:bg-gray-50 transition duration-200">
                            <td class="px-2 md:px-6 py-4"><input type="text" name="product_name" class="form-control p-2 w-full"  placeholder="Nama Produk" value="{{ $products->product_name }}"></td>
                            <td class="px-2 md:px-6 py-4"><input type="number" name="product_price" class="form-control p-2 w-full"  placeholder="Harga Produk" value="{{ $products->product_price }}"></td>
                            <td class="px-2 md:px-6 py-4">
                                <select name="product_category" class="form-control p-2 w-full">
                                    <option value="{{ $products->product_category }}">{{ $products->product_category }}</option>
                                    <option value="Roti">Roti</option>
                                    <option value="Donat">Donat</option>
                                    <option value="Cakes">Cakes</option>
                                    <option value="Cookies">Cookies</option>
                                </select>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            @error('product_name')
                <small class="text-red-500 p-5 font-bold">{{ $message }}</small>
            @enderror
            @error('product_price')
                <small class="text-red-500 p-5 font-bold">{{ $message }}</small>
            @enderror
            <div class="bg-white shadow-xl rounded-2xl overflow-hidden mt-5">
                <table class="min-w-full table-auto text-sm text-gray-700 ">
                    <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-4 text-left">Deskripsi Produk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr class="hover:bg-gray-50 transition duration-200">
                            <td class="px-6 py-4"><textarea name="product_description" class="form-control p-2 w-full" rows="4" placeholder="Deskripsi produk..." value="{{ $products->product_description }}">{{ $products->product_description }}</textarea></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="bg-white shadow-xl rounded-2xl overflow-hidden mt-5">
                <table class="min-w-full table-auto text-sm text-gray-700 ">
                    <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-4 text-left">Komposisi Produk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr class="hover:bg-gray-50 transition duration-200">
                            <td class="px-6 py-4"><textarea name="product_description" class="form-control p-2 w-full" rows="4" placeholder="Deskripsi produk..." value="{{ $products->product_composition }}">{{ $products->product_composition }}</textarea></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="w-full flex mt-10 gap-5">
                <a href="{{ route('product-admin.index') }}" class="text-sm font-semibold py-3 px-5 rounded-2xl bg-black text-white shadow-xl">Back to Product Dashboard</a>
                <a href="{{ route('product-admin.edit', $products->id) }}" class="text-sm font-semibold py-3 px-5 rounded-2xl bg-green-600 text-white shadow-xl">Edit</a>
            </div>
        </div>
    </div>
</body>
</html>