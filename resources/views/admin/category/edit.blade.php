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
    <h1 class="text-4xl font-bold text-center text-yellow-800/70 py-8">Create a New Category</h1>
    <form action="{{ route('category-admin.update', $category_admin->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')
        <div class="p-6 bg-gray-50 min-h-screen flex flex-col items-center">
            <div class="w-full max-w-3xl mt-10">
                <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
                    <div class="p-4 bg-gradient-to-r from-yellow-800/70 to-amber-100 text-white text-xl font-semibold">
                        Detail Produk
                    </div>
                    <table class="min-w-full table-auto text-sm text-gray-700 ">
                        <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                            <tr>
                                <th class="px-6 py-4 text-left">Nama Category</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 ">
                            <tr class="hover:bg-gray-50 transition duration-200">
                                <td class="px-6 py-4"><input type="text" name="category_name" class="form-control p-2 w-full"  placeholder="Nama Kategori" value="{{ $category_admin->category_name }}"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="w-full flex justify-between p-2">
                    @error('category_name')
                        <small class="text-red-500 p-5 font-bold">{{ $message }}</small>
                    @enderror
                </div>
                <div class="w-full flex mt-10 justify-between">
                    <a href="{{ route('category-admin.index') }}" class="text-sm font-semibold py-3 px-5 rounded-2xl bg-black text-white shadow-xl">Back to Category Dashboard</a>
                    <input type="submit" value="Save" name="submit" class="text-sm font-semibold py-3 px-5 rounded-2xl bg-blue-600 hover:bg-blue-600/90 text-white shadow-xl cursor-pointer">
                </div>
            </div>
        </div>
    </form>
</body>
</html>