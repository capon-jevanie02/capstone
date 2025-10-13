    <?php

    namespace App\Http\Controllers;

    use App\Models\Image;
    use App\Models\Recommendation;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Facades\Http;

    class ImageController extends Controller
    {
        /**
         * Show the image upload form
         */
        public function showUpload()
        {
            return view('upload'); // resources/views/upload.blade.php
        }

        /**
         * Handle image upload and analysis
         */
        public function upload(Request $request)
        {
            $request->validate([
                'image' => 'required|image|max:5120', // max 5MB
                'preferred_style' => 'required|in:feminine,masculine',
            ]);

            // Store image locally
            $path = $request->file('image')->store('images', 'public');
            $url = asset('storage/' . $path);
            $imagePath = $request->file('image')->getPathname(); // temp file path

            // Save uploaded image info
            $image = Image::create([
                'user_id' => auth()->id(),
                'file_path' => $path,
                'ephemeral' => true,
            ]);

            // --- Analyze using Flask API ---
            try {
                $response = Http::attach(
                    'image',
                    file_get_contents($imagePath),
                    $request->file('image')->getClientOriginalName()
                )->post('http://127.0.0.1:5000/analyze'); // Flask endpoint

                $skinCondition = $response->json()['result'] ?? 'Unknown';
            } catch (\Exception $e) {
                \Log::error('Flask API analyze failed: '.$e->getMessage());
                $skinCondition = 'Error connecting to API';
            }

            // Build facial metadata manually (defaults)
            $faceMeta = [
                'attributes' => [
                    'skin_condition' => $skinCondition,
                    'eye_spacing' => 'Average',
                    'lip_fullness' => 'Medium',
                    'nose_length' => 'Balanced',
                    'eyelid_type' => 'Double Eyelid',
                    'chin_shape' => 'Rounded',
                    'smile_intensity' => 'Moderate',
                ]
            ];

            // Save facial metadata
            $image->face_meta = $faceMeta;
            $image->save();

            // Display result page
            return view('upload-result', [
                'imageUrl' => $url,
                'analysis' => $faceMeta,
                'preferred_style' => $request->preferred_style,
            ]);
        }

        /**
         * Show recommendations for a specific facial region
         */
        public function showRecommendations($region)
        {
            $recommendations = Recommendation::where('region', $region)->get();
            return view('recommendations', compact('region', 'recommendations'));
        }
    }
