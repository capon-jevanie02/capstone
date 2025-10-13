<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-pink-600 leading-tight">
            {{ __('Smart Beauty Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-2xl p-6">

                <!-- Welcome / Upload Section -->
                <div class="flex flex-col md:flex-row items-center justify-between bg-pink-50 p-6 rounded-xl mb-8">
                    <div>
                        <h3 class="text-2xl font-bold mb-2 text-pink-700">
                            Welcome, {{ auth()->user()->name }}!
                        </h3>
                        <p class="text-gray-600">
                            Upload your image to get personalized makeup recommendations based on your facial features.
                        </p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <!-- ✅ Fixed route name from upload.show → upload.form -->
                        <a href="{{ route('upload.form') }}" 
                           class="px-6 py-3 bg-pink-600 hover:bg-pink-700 text-white font-semibold rounded-lg shadow-md transition">
                            Upload Image
                        </a>
                    </div>
                </div>

                <!-- Facial Features Grid -->
                <h3 class="text-xl font-bold mb-4 text-gray-700">Facial Feature Analysis</h3>
                <p class="mb-6 text-gray-500">
                    Click on a facial feature to see makeup recommendations and tutorials.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    <!-- Eyes -->
                    <a href="{{ route('recommendations.region', 'eyes') }}" class="feature-card group">
                        <div class="bg-pink-50 hover:bg-pink-100 transition rounded-xl shadow p-5 text-center cursor-pointer">
                            <img src="{{ asset('images/eyes_icon.png') }}" alt="Eyes" class="mx-auto mb-3 w-24 h-24">
                            <h4 class="text-lg font-semibold group-hover:text-pink-600">Eyes</h4>
                            <p class="text-sm text-gray-500">See recommended eye makeup and tutorials</p>
                        </div>
                    </a>

                    <!-- Lips -->
                    <a href="{{ route('recommendations.region', 'lips') }}" class="feature-card group">
                        <div class="bg-red-50 hover:bg-red-100 transition rounded-xl shadow p-5 text-center cursor-pointer">
                            <img src="{{ asset('images/lips_icon.png') }}" alt="Lips" class="mx-auto mb-3 w-24 h-24">
                            <h4 class="text-lg font-semibold group-hover:text-red-600">Lips</h4>
                            <p class="text-sm text-gray-500">Explore lip colors and tutorials</p>
                        </div>
                    </a>

                    <!-- Brows -->
                    <a href="{{ route('recommendations.region', 'brows') }}" class="feature-card group">
                        <div class="bg-yellow-50 hover:bg-yellow-100 transition rounded-xl shadow p-5 text-center cursor-pointer">
                            <img src="{{ asset('images/brows_icon.png') }}" alt="Brows" class="mx-auto mb-3 w-24 h-24">
                            <h4 class="text-lg font-semibold group-hover:text-yellow-600">Brows</h4>
                            <p class="text-sm text-gray-500">Check brow shaping and tutorials</p>
                        </div>
                    </a>

                    <!-- Skin -->
                    <a href="{{ route('recommendations.region', 'skin') }}" class="feature-card group">
                        <div class="bg-green-50 hover:bg-green-100 transition rounded-xl shadow p-5 text-center cursor-pointer">
                            <img src="{{ asset('images/skin_icon.png') }}" alt="Skin" class="mx-auto mb-3 w-24 h-24">
                            <h4 class="text-lg font-semibold group-hover:text-green-600">Skin</h4>
                            <p class="text-sm text-gray-500">View foundation and skin care tutorials</p>
                        </div>
                    </a>

                    <!-- Contour -->
                    <a href="{{ route('recommendations.region', 'contour') }}" class="feature-card group">
                        <div class="bg-purple-50 hover:bg-purple-100 transition rounded-xl shadow p-5 text-center cursor-pointer">
                            <img src="{{ asset('images/contour_icon.png') }}" alt="Contour" class="mx-auto mb-3 w-24 h-24">
                            <h4 class="text-lg font-semibold group-hover:text-purple-600">Contour</h4>
                            <p class="text-sm text-gray-500">Learn contouring and highlighting tutorials</p>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

<style>
    .feature-card img {
        transition: transform 0.3s ease;
    }
    .feature-card:hover img {
        transform: scale(1.1);
    }
</style>
