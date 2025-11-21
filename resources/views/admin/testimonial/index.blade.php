<x-layout :title="'{{ $title }}'">
    <div class="w-full flex justify-between items-center">
        <h1 class="text-4xl font-bold">Testimonial</h1>
        <a href="{{ route('testimonial-admin.create') }}" class="py-2 px-4 md:py-3 md:px-5 bg-blue-600 rounded-2xl text-white font-bold text-sm"><i class="fa-solid fa-plus"></i> New Product</a>
    </div>
    @if (session('success'))
        <div class="bg-green-600 text-white p-5 rounded-lg mt-5">{!! session('success') !!}</div>
    @endif
    <div class="flex mt-3 mb-5">
        <p>Aulia Bakery... Lorem ipsum, dolor sit amet consectetur adipisicing elit. Eos laboriosam repudiandae adipisci consequuntur illum, laborum accusantium ex est excepturi ipsam non harum molestiae ut officiis consequatur eius quidem explicabo inventore!</p>
    </div>
    {{-- desktop --}}
    <table class="hidden w-full text-start md:table">
        <thead class="bg-yellow-800/70">
            <tr class="text-amber-100 text-start">
                <th class="border-1 p-2 text-start border-yellow-800/70 w-[3%]">ID</th>
                <th class="border-1 p-2 text-start border-yellow-800/70 w-[10%]">Images</th>
                <th class="border-1 p-2 text-start border-yellow-800/70 w-[20%]">Name</th>
                <th class="border-1 p-2 text-start border-yellow-800/70 w-[12%]">Status</th>
                <th class="border-1 p-2 text-start border-yellow-800/70 w-[25%]">Ulasan</th>
                <th class="border-1 p-2 text-start border-yellow-800/70 w-[15%]">Penilaian</th>
                <th class="border-1 p-2 text-start border-yellow-800/70">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($person as $item)
                <tr>
                    <td class="border-1 border-yellow-800/70 p-2">{{ $item->id }}</td>
                    <td class="border-1 border-yellow-800/70 p-2 "><img src="../images/{{ $item->testimonial_img }}" alt="" class="w-[80px] h-[80px] mx-auto"></td>
                    <td class="border-1 border-yellow-800/70 p-2">{{ $item->testimonial_name }}</td>
                    <td class="border-1 border-yellow-800/70 p-2">{{ $item->testimonial_status }}</td>
                    <td class="border-1 border-yellow-800/70 p-2">{{ $item->testimonial_rating }}</td>
                    <td class="border-1 border-yellow-800/70 p-2">
                        <div class="w-full flex justify-center items-center text-yellow-400 text-xl mb-3">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $item->testimonial_star)
                                    ★
                                @else
                                    ☆
                                @endif
                            @endfor
                        </div>
                    </td>
                    <td class="border-1 border-yellow-800/70 p-2">
                        <div class="w-full flex justify-around">
                            <a href="{{ route('testimonial-admin.show', $item->id) }}" class="text-xs bg-blue-500 p-2 rounded-lg text-white">Show</a>
                            <a href="{{ route('testimonial-admin.edit', $item->id) }}" class="text-xs bg-green-600 p-2 rounded-lg text-white">Edit</a>
                            <form action="{{ route('testimonial-admin.destroy', $item->id) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs bg-red-500 p-2 rounded-lg text-white cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    {{-- mobile --}}    
    <div class="md:hidden">
        @foreach ($person as $index => $item)
            <div class="bg-white shadow-lg rounded-lg mb-4 p-4">
                <div class="flex items-center mb-3">
                    <img src="../images/{{ $item->testimonial_img }}" alt="" class="w-[80px] h-[80px] rounded-lg mr-4">
                    <div>
                        <h3 class="text-lg font-semibold">{{ $item->testimonial_name }}</h3>
                        <p class="text-sm text-gray-500">{{ $item->testimonial_status }}</p>
                    </div>
                </div>
                <p class="text-sm mb-2">{{ $item->testimonial_rating }}</p>
                <p class="w-full text-sm mb-2 flex items-center justify-between">
                    <span class="">Bintang Penilaian:</span> 
                    <span class="flex justify-center items-center text-yellow-400 text-xl mb-3 ">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= $item->testimonial_star)
                                ★
                            @else
                                ☆
                            @endif
                        @endfor
                    </span>
                </p>
                <div class="flex justify-end mt-3 gap-3">
                    <a href="{{ route('testimonial-admin.show', $item->id) }}" class="text-xs bg-blue-500 p-2 rounded-lg text-white">Show</a>
                    <a href="{{ route('testimonial-admin.edit', $item->id) }}" class="text-xs bg-green-600 p-2 rounded-lg text-white">Edit</a>
                    <form action="{{ route('testimonial-admin.destroy', $item->id) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs bg-red-500 p-2 rounded-lg text-white cursor-pointer">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</x-layout>