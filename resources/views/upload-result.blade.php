<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-pink-600">Facial Feature Analysis Result</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-2xl p-8 text-center">

                <img src="{{ $imageUrl }}" alt="Uploaded Image" class="w-64 h-64 mx-auto rounded-xl shadow-lg mb-6 object-cover">

                <h3 class="text-lg font-semibold text-gray-700 mb-4">Detailed Facial Feature Analysis:</h3>

                <div class="grid grid-cols-2 gap-6 text-gray-700 text-base text-left mx-auto w-3/4">
                    <ul class="space-y-2">
                        <li><strong>Face Shape:</strong> {{ $analysis['attributes']['face_shape'] ?? 'N/A' }}</li>
                        <li><strong>Skin Tone:</strong> {{ $analysis['attributes']['skin_tone'] ?? 'N/A' }}</li>
                        <li><strong>Eye Color:</strong> {{ $analysis['attributes']['eye_color'] ?? 'N/A' }}</li>
                        <li><strong>Skin Condition:</strong> {{ $analysis['attributes']['skin_condition'] ?? 'N/A' }}</li>
                        <li><strong>Nose Shape:</strong> {{ $analysis['attributes']['nose_shape'] ?? 'N/A' }}</li>
                        <li><strong>Lip Type:</strong> {{ $analysis['attributes']['lip_type'] ?? 'N/A' }}</li>
                    </ul>

                    <ul class="space-y-2">
                        <li><strong>Eyebrow Thickness:</strong> {{ $analysis['attributes']['eyebrow_thickness'] ?? 'N/A' }}</li>
                        <li><strong>Jawline Type:</strong> {{ $analysis['attributes']['jawline_type'] ?? 'N/A' }}</li>
                        <li><strong>Forehead Size:</strong> {{ $analysis['attributes']['forehead_size'] ?? 'N/A' }}</li>
                        <li><strong>Cheekbone Prominence:</strong> {{ $analysis['attributes']['cheekbone_prominence'] ?? 'N/A' }}</li>
                    </ul>
                </div>

                <div class="mt-8">
                    <a href="{{ route('upload.form') }}" class="bg-pink-600 hover:bg-pink-700 text-white px-5 py-2 rounded-lg shadow-md transition">
                        Upload Another Image
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
