<x-layout :title="'{{ $title }}'">
    <div class="w-full flex justify-between items-center">
        <h1 class="text-4xl font-bold">Product</h1>
        <a href="{{ route('product-admin.create') }}" class="py-2 px-4 md:py-3 md:px-5 bg-blue-600 rounded-2xl text-white font-bold text-sm"><i class="fa-solid fa-plus"></i> New Product</a>
    </div>
    @if (session('success'))
        <div class="bg-green-600 text-white p-5 rounded-lg mt-5">{!! session('success') !!}</div>
    @endif
    <div class="flex mt-3 mb-5">
        <p>Aulia Bakery... Lorem ipsum, dolor sit amet consectetur adipisicing elit. Eos laboriosam repudiandae adipisci consequuntur illum, laborum accusantium ex est excepturi ipsam non harum molestiae ut officiis consequatur eius quidem explicabo inventore!</p>
    </div>
    <div class="w-full flex justify-center relative mb-5">
        <form action="{{ route('product-admin.result') }}" method="post" class="w-full flex items-center relative">
            @csrf
            <i class="bi bi-search absolute left-5 text-gray-500"></i>
            <input type="text" placeholder="Search" name="product_name" value="{{ request('product_name') }}"
            class="pl-12 h-10 w-full bg-gray-200 text-[#333] rounded-lg border-none">
        </form>
    </div>
    {{-- desktop --}}
    <table class="hidden md:table w-full text-start">
        <thead class="bg-yellow-800/70">
            <tr class="text-amber-100 text-start text-xs md:text-base">
                <th class="border-1 p-2 text-start border-yellow-800/70 w-[3%]">ID</th>
                <th class="border-1 p-2 text-start border-yellow-800/70 w-[10%]">Images</th>
                <th class="border-1 p-2 text-start border-yellow-800/70 w-[15%]">Products</th>
                <th class="border-1 p-2 text-start border-yellow-800/70 w-[10%]">Price</th>
                <th class="border-1 p-2 text-start border-yellow-800/70 w-[8%]">Category</th>
                <th class="border-1 p-2 text-start border-yellow-800/70 w-[20%]">Description</th>
                <th class="border-1 p-2 text-start border-yellow-800/70 w-[20%]">Composition</th>
                <th class="border-1 p-2 text-start border-yellow-800/70">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $index => $item)
                <tr>
                    <td class="border-1 border-yellow-800/70 p-2">{{ $item->id }}</td>
                    <td class="border-1 border-yellow-800/70 p-2"><img src="../images/{{ $item->product_img }}" alt="" class="mx-auto w-[80px] h-[80px]"></td>
                    <td class="border-1 border-yellow-800/70 p-2">{{ $item->product_name }}</td>
                    <td class="border-1 border-yellow-800/70 p-2">Rp {{ number_format($item->product_price, 0, ',', '.') }}</td>
                    <td class="border-1 border-yellow-800/70 p-2">{{ $item->product_category }}</td>
                    <td class="border-1 border-yellow-800/70 p-2">{{ $item->product_description }}</td>
                    <td class="border-1 border-yellow-800/70 p-2">{{ $item->product_composition }}</td>
                    <td class="border-1 border-yellow-800/70 p-2">
                        <div class="w-full flex justify-around">
                            <a href="{{ route('product-admin.show', $item->id) }}" class="text-xs bg-blue-500 p-2 rounded-lg text-white">Show</a>
                            <a href="{{ route('product-admin.edit', $item->id) }}" class="text-xs bg-green-600 p-2 rounded-lg text-white">Edit</a>
                            <form action="{{ route('product-admin.destroy', $item->id) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs bg-red-500 p-2 rounded-lg text-white cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr class="w-full text-xl font-bold">
                    <td colspan="3" class="text-center pt-3">Produk "{{ request('product_name') }}" tidak ditemukan!</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{-- mobile --}}
    <div class="md:hidden">
        @forelse ($products as $index => $item)
            <div class="bg-white shadow-lg rounded-lg mb-4 p-4">
                <div class="flex items-center mb-3">
                    <img src="../images/{{ $item->product_img }}" alt="" class="w-[80px] h-[80px] rounded-lg mr-4">
                    <div>
                        <h3 class="text-lg font-semibold">{{ $item->product_name }}</h3>
                        <p class="text-sm text-gray-500">Rp {{ number_format($item->product_price, 0, ',', '.') }}</p>
                    </div>
                </div>
                <p class="text-sm mb-2">{{ $item->product_description }}</p>
                <p class="text-sm mb-2">Category: {{ $item->product_category }}</p>
                <p class="text-sm mb-2">Composition: {{ $item->product_composition }}</p>
                <div class="flex justify-end mt-3 gap-3">
                    <a href="{{ route('product-admin.show', $item->id) }}" class="text-xs bg-blue-500 p-2 rounded-lg text-white">Show</a>
                    <a href="{{ route('product-admin.edit', $item->id) }}" class="text-xs bg-green-600 p-2 rounded-lg text-white">Edit</a>
                    <form action="{{ route('product-admin.destroy', $item->id) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs bg-red-500 p-2 rounded-lg text-white cursor-pointer">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <tr class="w-full text-xl font-bold">
                <td colspan="3" class="text-center pt-3">Produk "{{ request('product_name') }}" tidak ditemukan!</td>
            </tr>
        @endforelse
    </div>
    <div class="w-full flex justify-center items-center mt-5">
        <div>{{ $products->links() }}</div>
    </div>
</x-layout>