<x-layout :title="'{{ $title }}'">
    <div class="w-full flex justify-between items-center">
        <h1 class="text-4xl font-bold">Category</h1>
        <a href="{{ route('category-admin.create') }}" class="py-2 px-4 md:py-3 md:px-5 bg-blue-600 rounded-2xl text-white font-bold text-sm"><i class="fa-solid fa-plus"></i> New Category</a>
    </div>
    @if (session('success'))
        <div class="bg-green-600 text-white p-5 rounded-lg mt-5">{!! session('success') !!}</div>
    @endif
    <div class="flex mt-3 mb-5">
        <p>Aulia Bakery... Lorem ipsum, dolor sit amet consectetur adipisicing elit. Eos laboriosam repudiandae adipisci consequuntur illum, laborum accusantium ex est excepturi ipsam non harum molestiae ut officiis consequatur eius quidem explicabo inventore!</p>
    </div>
    <div class="w-full flex justify-center relative mb-5">
        <form action="{{ route('category-admin.result') }}" method="post" class="w-full flex items-center relative">
            @csrf
            <i class="bi bi-search absolute left-5 text-gray-500"></i>
            <input type="text" placeholder="Search" name="category_name"
            class="pl-12 h-10 w-full bg-gray-200 text-[#333] rounded-lg border-none" value="{{ request('category_name') }}">
        </form>
    </div>
    <table class="w-full text-start table">
        <thead class="bg-yellow-800/70">
            <tr class="text-amber-100 text-start">
                <th class="border-1 p-2 text-start border-yellow-800/70 w-[8%]">ID</th>
                <th class="border-1 p-2 text-start border-yellow-800/70 md:w-[75%]">Category</th>
                <th class="border-1 p-2 text-start border-yellow-800/70">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($category as $item)
                <tr>
                    <td class="border-1 border-yellow-800/70 p-2">{{ $item->id }}</td>
                    <td class="border-1 border-yellow-800/70 p-2">{{ $item->category_name }}</td>
                    <td class="border-1 border-yellow-800/70 p-2">
                        <div class="w-full flex justify-around">
                            <a href="{{ route('category-admin.show', $item) }}" class="text-xs bg-blue-500 p-1.5 md:p-2 rounded-lg text-white">Show</a>
                            <a href="{{ route('category-admin.edit', $item) }}" class="text-xs bg-green-600 p-1.5 md:p-2 rounded-lg text-white">Edit</a>
                            <form action="{{ route('category-admin.destroy', $item->id) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs bg-red-500 p-1.5 md:p-2 rounded-lg text-white cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr class="w-full text-xl font-bold">
                    <td colspan="3" class="text-center pt-3">Kategori "{{ request('category_name') }}" tidak ditemukan!</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layout>