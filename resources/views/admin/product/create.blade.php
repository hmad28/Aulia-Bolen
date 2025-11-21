<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Create a New Product</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <h1 class="py-8 text-4xl font-bold text-center text-yellow-800/70">Create a New Product</h1>
    <form action="{{ route('product-admin.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="flex flex-col items-center justify-center min-h-screen p-6 bg-gray-50">
            <h1 class="mb-3 text-xs font-bold tracking-wider text-gray-600 uppercase">Gambar</h1>
            <div class="flex justify-center w-full pb-10">
                <div class="p-3 bg-white shadow-xl rounded-3xl">
                    <input type="file" name="product_img" class="block w-full text-sm text-gray-900 cursor-pointer form-control file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-800/70 file:text-white hover:file:bg-yellow-800/60">
                </div>
                @error('product_img')
                    <small class="p-5 font-bold text-red-500">{{ $message }}</small>
                @enderror
            </div>
            <div class="w-full max-w-3xl">
                <div class="overflow-hidden bg-white shadow-xl rounded-2xl">
                    <div class="p-4 text-xl font-semibold text-white bg-gradient-to-r from-yellow-800/70 to-amber-100">
                        Detail Produk
                    </div>
                    <table class="min-w-full text-xs text-gray-700 table-auto md:text-sm ">
                        <thead class="tracking-wider text-gray-600 uppercase bg-gray-100">
                            <tr>
                                <th class="px-2 py-4 text-left md:px-6">Nama Produk</th>
                                <th class="px-2 py-4 text-left md:px-6">Harga Produk</th>
                                <th class="px-2 py-4 text-left md:px-6">Kategori Produk</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 ">
                            <tr class="transition duration-200 hover:bg-gray-50 ">
                                <td class="px-2 py-4 md:px-6"><input type="text" name="product_name" class="w-full p-2 form-control"  placeholder="Nama Produk"></td>
                                <td class="px-2 py-4 md:px-6"><input type="number" name="product_price" class="w-full p-2 form-control"  placeholder="Harga Produk"></td>
                                <td class="px-2 py-4 md:px-6">
                                    <select name="product_category" class="w-full p-2 form-control">
                                        <option value="">Pilih Kategori</option>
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
                <div class="flex justify-between w-full p-2">
                    @error('product_name')
                        <small class="p-5 font-bold text-red-500">{{ $message }}</small>
                    @enderror
                    @error('product_price')
                        <small class="p-5 font-bold text-red-500">{{ $message }}</small>
                    @enderror
                </div>
                <div class="overflow-hidden bg-white shadow-xl rounded-2xl">
                    <table class="min-w-full text-sm text-gray-700 table-auto ">
                        <thead class="text-xs tracking-wider text-gray-600 uppercase bg-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left">Deskripsi Produk</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr class="transition duration-200 hover:bg-gray-50">
                                <td class="px-6 py-4"><textarea name="product_description" class="w-full p-2 form-control" rows="4" placeholder="Deskripsi produk..."></textarea></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="flex justify-between w-full p-2">
                    @error('product_description')
                        <small class="p-5 font-bold text-red-500">{{ $message }}</small>
                    @enderror
                </div>
                <div class="overflow-hidden bg-white shadow-xl rounded-2xl">
                    <table class="min-w-full text-sm text-gray-700 table-auto ">
                        <thead class="text-xs tracking-wider text-gray-600 uppercase bg-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left">Komposisi Produk</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr class="transition duration-200 hover:bg-gray-50">
                                <td class="px-6 py-4"><textarea name="product_composition" class="w-full p-2 form-control" rows="4" placeholder="Komposisi produk..."></textarea></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="flex justify-between w-full p-2">
                    @error('product_composition')
                        <small class="p-5 font-bold text-red-500">{{ $message }}</small>
                    @enderror
                </div>
                <div class="flex justify-between w-full mt-10">
                    <a href="{{ route('product-admin.index') }}" class="px-5 py-3 text-sm font-semibold text-white bg-black shadow-xl rounded-2xl">Back to Product Dashboard</a>
                    <input type="submit" value="Save" name="submit" class="px-5 py-3 text-sm font-semibold text-white bg-blue-600 shadow-xl cursor-pointer rounded-2xl hover:bg-blue-600/90">
                </div>
            </div>
        </div>
    </form>
</body>
</html>