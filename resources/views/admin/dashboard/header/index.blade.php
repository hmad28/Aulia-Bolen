<x-layout :title="'{{ $title }}'">
    <p>Welcome! {{ Auth::user()->name }}!</p>
    <div class="container p-4 mx-auto">
        <h1 class="mb-4 text-2xl">Admin Dashboard</h1>

        @if(session('success'))
            <div class="p-2 mb-4 text-green-700 bg-green-100">{{ session('success') }}</div>
        @endif

        {{-- Form Header --}}
        <div class="p-4 mb-8 border rounded shadow">
            <h2 class="mb-2 text-xl">Edit Header</h2>
            <form action="{{ route('admin.dashboard.header.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label>Phone:</label>
                    <input type="text" name="phone" value="{{ old('phone', $header->phone ?? '') }}" class="w-full p-2 border rounded">
                </div>

                <div class="mb-4">
                    <label>Discount:</label>
                    <input type="text" name="discount" value="{{ old('discount', $header->discount ?? '') }}" class="w-full p-2 border">
                </div>

                <div class="mb-4">
                    <label>Logo Type:</label>
                    <select name="logo_type" id="logo_type" class="w-full p-2 border">
                        <option value="text" {{ ($header->logo_type ?? '') == 'text' ? 'selected' : '' }}>Text</option>
                        <option value="image" {{ ($header->logo_type ?? '') == 'image' ? 'selected' : '' }}>Image</option>
                    </select>
                </div>

                <div class="mb-4" id="logo_text_div">
                    <label>Logo Text:</label>
                    <input type="text" name="logo_text" value="{{ old('logo_text', $header->logo_text ?? '') }}" class="w-full p-2 border">
                </div>

                <div class="mb-4" id="logo_image_div">
                    <label>Logo Image:</label>
                    <input type="file" name="logo_image" class="w-full p-2 border">
                    @if(!empty($header->logo_path))
                        <img src="{{ asset('storage/' . $header->logo_path) }}" class="w-32 mt-2">
                    @endif
                </div>

                <button type="submit" class="px-4 py-2 text-white bg-blue-500">Update Header</button>
            </form>
        </div>
    </div>

    <script>
        const logoTypeSelect = document.getElementById('logo_type');
        const logoTextDiv = document.getElementById('logo_text_div');
        const logoImageDiv = document.getElementById('logo_image_div');

        function toggleLogoFields() {
            if(logoTypeSelect.value === 'text') {
                logoTextDiv.style.display = 'block';
                logoImageDiv.style.display = 'none';
            } else {
                logoTextDiv.style.display = 'none';
                logoImageDiv.style.display = 'block';
            }
        }

        logoTypeSelect.addEventListener('change', toggleLogoFields);
        toggleLogoFields();
    </script>

</x-layout>