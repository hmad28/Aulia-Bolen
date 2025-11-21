<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Product</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <h1 class="text-4xl font-bold text-center text-yellow-800/70 py-8">Edit a Product</h1>
    <form action="{{ route('product-admin.update', $product_admin->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')
        <div class="p-6 bg-gray-50 min-h-screen flex flex-col items-center justify-center">
            <h1 class="text-gray-600 uppercase text-xs tracking-wider font-bold mb-3">Gambar</h1>
            <div class="w-[300px] flex justify-center pb-10">
                <div class="p-3 rounded-3xl shadow-xl bg-white">
                    <img src="{{ asset('images/' . $product_admin->product_img) }}" alt="" name="product_img" class="form-control block w-full text-sm text-gray-900 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-800/70 file:text-white hover:file:bg-yellow-800/60 cursor-pointer rounded-2xl h-[276px] mb-3">
                    <input type="file" name="product_img" class="form-control block w-full text-sm text-gray-900 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-800/70 file:text-white hover:file:bg-yellow-800/60 cursor-pointer" value="../images/{{ $product_admin->product_img }}">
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
                                <td class="px-2 md:px-6 py-4"><input type="text" name="product_name" class="form-control p-2 w-full"  placeholder="Nama Produk" value="{{ $product_admin->product_name }}"></td>
                                <td class="px-2 md:px-6 py-4"><input type="number" name="product_price" class="form-control p-2 w-full"  placeholder="Harga Produk" value="{{ $product_admin->product_price }}"></td>
                                <td class="px-2 md:px-6 py-4">
                                    <select name="product_category" class="form-control p-2 w-full">
                                        <option value="{{ $product_admin->product_category }}">{{ $product_admin->product_category }}</option>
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
                                <td class="px-6 py-4"><textarea name="product_description" class="form-control p-2 w-full" rows="4" placeholder="Deskripsi produk..." value="{{ $product_admin->product_description }}">{{ $product_admin->product_description }}</textarea></td>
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
                                <td class="px-6 py-4"><textarea name="product_description" class="form-control p-2 w-full" rows="4" placeholder="Deskripsi produk..." value="{{ $product_admin->product_composition }}">{{ $product_admin->product_composition }}</textarea></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="w-full flex mt-10 justify-between">
                    <a href="{{ route('product-admin.index') }}" class="text-sm font-semibold py-3 px-5 rounded-2xl bg-black text-white shadow-xl">Back to Product Dashboard</a>
                    <input type="submit" value="Save" name="submit" class="text-sm font-semibold py-3 px-5 rounded-2xl bg-blue-600 hover:bg-blue-600/90 text-white shadow-xl cursor-pointer">
                </div>
            </div>
        </div>
    </form>
</body>
</html>