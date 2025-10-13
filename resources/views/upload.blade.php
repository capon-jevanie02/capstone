<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-pink-600">Upload Facial Image</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-2xl p-6">

                @if ($errors->any())
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded">
                        <h3 class="text-red-600 font-semibold mb-2">⚠️ Please fix the following errors:</h3>
                        <ul class="list-disc list-inside text-red-500 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- ✅ Fixed route name from upload.submit → upload.process -->
                <form action="{{ route('upload.process') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Select Image:</label>
                        <input type="file" name="image" accept="image/*"
                               class="border border-pink-300 p-2 rounded w-full focus:ring-2 focus:ring-pink-400 focus:outline-none"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Preferred Style:</label>
                        <select name="preferred_style"
                                class="border border-pink-300 p-2 rounded w-full focus:ring-2 focus:ring-pink-400 focus:outline-none"
                                required>
                            <option value="">-- Select Style --</option>
                            <option value="feminine">Feminine</option>
                            <option value="masculine">Masculine</option>
                        </select>
                    </div>

                    <button type="submit"
                            class="px-6 py-3 bg-pink-600 hover:bg-pink-700 text-white font-semibold rounded-lg shadow-md transition">
                        Upload
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

<style>
    input[type="file"]::-webkit-file-upload-button {
        background-color: #ec4899;
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        cursor: pointer;
    }
    input[type="file"]::-webkit-file-upload-button:hover {
        background-color: #db2777;
    }
</style>
