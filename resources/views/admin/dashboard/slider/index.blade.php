<x-layout :title="'{{ $title }}'">
    <p>Welcome! {{ Auth::user()->name }}!</p>
    <div class="container p-4 mx-auto">
        <h1 class="mb-4 text-2xl">Admin Dashboard</h1>

        @if(session('success'))
            <div class="p-2 mb-4 text-green-700 bg-green-100">{{ session('success') }}</div>
        @endif
        
        {{-- Manage Sliders --}}
        <div class="p-4 mb-8 border rounded shadow">
            <h2 class="mb-2 text-xl font-semibold">Manage Sliders</h2>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y-2 divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr class="*:font-medium *:text-gray-900">
                            <th class="px-3 py-2">Image</th>
                            <th class="px-3 py-2">Text</th>
                            <th class="px-3 py-2">Button Text</th>
                            <th class="px-3 py-2">Button Link</th>
                            <th class="px-3 py-2">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @foreach($sliders as $slider)
                        <tr>
                            <td class="px-3 py-2">
                                <img src="{{ asset('storage/' . $slider->image) }}" class="h-12 rounded">
                            </td>
                            <td class="px-3 py-2">{{ $slider->text }}</td>
                            <td class="px-3 py-2">{{ $slider->button_text }}</td>
                            <td class="px-3 py-2">{{ $slider->button_link }}</td>
                            <td class="flex gap-2 px-3 py-2">
                                <!-- Tombol Edit -->
                                <button data-modal-target="editModal-{{ $slider->id }}" data-modal-toggle="editModal-{{ $slider->id }}"
                                    class="px-3 py-1 text-white bg-yellow-500 rounded hover:bg-yellow-600">
                                    Edit
                                </button>

                                {{-- Delete Form --}}
                                <form action="{{ route('admin.sliders.destroy', $slider->id) }}" method="POST" 
                                      onsubmit="return confirm('Yakin mau hapus slider ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                        class="px-3 py-1 text-white bg-red-600 rounded hover:bg-red-700">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal -->
                        <div id="editModal-{{ $slider->id }}" tabindex="-1" aria-hidden="true"
                            class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden 
                                overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
                            <div class="relative w-full max-w-lg max-h-full">
                                <!-- Modal content -->
                                <div class="relative bg-white rounded-lg shadow :bg-gray-700">
                                    <!-- Header -->
                                    <div class="flex items-center justify-between p-4 border-b rounded-t :border-gray-600">
                                        <h3 class="text-lg font-semibold text-gray-900 :text-white">
                                            Edit Slider
                                        </h3>
                                        <button type="button"
                                            class="inline-flex items-center justify-center w-8 h-8 text-sm text-gray-400 bg-transparent rounded-lg hover:bg-gray-200 hover:text-gray-900 ms-auto :hover:bg-gray-600 :hover:text-white"
                                            data-modal-hide="editModal-{{ $slider->id }}">
                                            ✕
                                        </button>
                                    </div>
                                    <!-- Body -->
                                    <div class="p-6">
                                        <form action="{{ route('sliders.update', $slider->id) }}" method="POST"
                                            enctype="multipart/form-data" class="space-y-4">
                                            @csrf
                                            @method('PUT')

                                            <div>
                                                <label class="block text-sm font-medium">Text</label>
                                                <input type="text" name="text" value="{{ $slider->text }}"
                                                    class="w-full p-2 border rounded">
                                            </div>

                                            <div>
                                                <label class="block text-sm font-medium">Button Text</label>
                                                <input type="text" name="button_text" value="{{ $slider->button_text }}"
                                                    class="w-full p-2 border rounded">
                                            </div>

                                            <div>
                                                <label class="block text-sm font-medium">Button Link</label>
                                                <input type="text" name="button_link" value="{{ $slider->button_link }}"
                                                    placeholder="https://..." class="w-full p-2 border rounded">
                                            </div>

                                            <div>
                                                <label class="block text-sm font-medium">Image</label>
                                                <input type="file" name="image" class="w-full text-sm">
                                                @if($slider->image)
                                                    <img src="{{ asset('storage/'.$slider->image) }}" 
                                                        class="object-cover w-32 h-20 mt-2 rounded">
                                                @endif
                                            </div>

                                            <div class="flex justify-end gap-2">
                                                <button type="button" data-modal-hide="editModal-{{ $slider->id }}"
                                                    class="px-4 py-2 text-sm text-gray-700 bg-gray-200 rounded hover:bg-gray-300">
                                                    Cancel
                                                </button>
                                                <button type="submit"
                                                    class="px-4 py-2 text-sm text-white bg-yellow-500 rounded hover:bg-yellow-600">
                                                    Update
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout>
