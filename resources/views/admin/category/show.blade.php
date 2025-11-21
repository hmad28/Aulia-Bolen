<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <div class="p-6 bg-gray-50 min-h-screen flex flex-col items-center justify-center">
        <div class="w-full max-w-3xl">
            <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
                <div class="p-4 bg-gradient-to-r from-yellow-800/70 to-amber-100 text-white text-xl font-semibold">
                    Jenis Category
                </div>
            <table class="min-w-full table-auto text-sm text-gray-700 ">
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4 text-left">ID</th>
                        <th class="px-6 py-4 text-left">Nama Kategori</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 ">
                    <tr class="hover:bg-gray-50 transition duration-200">
                        <td class="px-6 py-4">{{ $category->id }}</td>
                        <td class="px-6 py-4">{{ $category->category_name }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="w-full flex mt-10 gap-5">
            <a href="{{ route('category-admin.index') }}" class="text-sm font-semibold py-3 px-5 rounded-2xl bg-black text-white shadow-xl">Back to Category Dashboard</a>
            <a href="{{ route('category-admin.edit', $category->id) }}" class="text-sm font-semibold py-3 px-5 rounded-2xl bg-green-600 text-white shadow-xl">Edit</a>
        </div>
    </div>
</div>
</body>
</html>