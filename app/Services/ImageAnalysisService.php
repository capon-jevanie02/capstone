<?php

namespace App\Services;

use GuzzleHttp\Client;

class ImageAnalysisService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client();
    }

    public function analyze($imagePath)
    {
        // Simulated facial analysis (replace with real AI API later)
        $features = [
            'face_shape' => ['Oval', 'Round', 'Square', 'Heart', 'Diamond', 'Oblong'],
            'skin_tone' => ['Fair', 'Light', 'Medium', 'Tan', 'Olive', 'Dark'],
            'eye_color' => ['Brown', 'Blue', 'Green', 'Hazel', 'Gray', 'Amber'],
            'skin_condition' => ['Normal', 'Dry', 'Oily', 'Combination', 'Sensitive'],

            // 🔹 Enhanced features
            'nose_shape' => ['Straight', 'Button', 'Aquiline', 'Nubian', 'Snub'],
            'lip_type' => ['Full', 'Thin', 'Heart-shaped', 'Round', 'Wide'],
            'eyebrow_thickness' => ['Thick', 'Medium', 'Thin', 'Arched', 'Straight'],
            'jawline_type' => ['Sharp', 'Rounded', 'Square', 'Soft'],
            'forehead_size' => ['Small', 'Medium', 'Large', 'High'],
            'cheekbone_prominence' => ['High', 'Moderate', 'Low'],
        ];

        // Pick random traits (mock AI analysis)
        return [
            'attributes' => [
                'face_shape' => $this->random($features['face_shape']),
                'skin_tone' => $this->random($features['skin_tone']),
                'eye_color' => $this->random($features['eye_color']),
                'skin_condition' => $this->random($features['skin_condition']),
                'nose_shape' => $this->random($features['nose_shape']),
                'lip_type' => $this->random($features['lip_type']),
                'eyebrow_thickness' => $this->random($features['eyebrow_thickness']),
                'jawline_type' => $this->random($features['jawline_type']),
                'forehead_size' => $this->random($features['forehead_size']),
                'cheekbone_prominence' => $this->random($features['cheekbone_prominence']),
            ]
        ];
    }

    protected function random($array)
    {
        return $array[array_rand($array)];
    }
}
