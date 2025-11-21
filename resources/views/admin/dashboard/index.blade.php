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
            <button><a href="{{ route('admin.dashboard.header.update') }}">Edit</a></button>
        </div>
        
        {{-- Form Slider --}}
        <div class="p-4 mb-8 border rounded shadow">
            <h2 class="mb-2 text-xl">Manage Sliders</h2>
            <button><a href="{{ route('admin.dashboard.slider.index') }}">Edit</a></button>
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