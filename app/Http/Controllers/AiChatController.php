<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiChatController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'history' => 'nullable|array' // Added history support
        ]);

        $apiKey = env('GEMINI_API_KEY');
        if (!$apiKey) {
            return response()->json([
                'error' => 'Comm System Offline. (Missing API Key)',
                'reply' => 'Comm System Offline. Please configure the Neural Link (API Key).'
            ], 503);
        }

        $userMessage = $request->input('message');
        $history = $request->input('history', []); // Placeholder for context integration

        // System Context / Persona
        $systemContext = "You are the 'AI Comm Officer' (or AI Assistant) for Captain Lương Khánh Thiệu (Captain Thieu).
        
        CAPTAIN'S PROFILE:
        - Name: Lương Khánh Thiệu
        - Role: Full-stack Web Solution & Mobile App Commander.
        - Style: Combines Developer Logic with Content Creator Creativity.
        - Experience: 3 Years. Senior Level.
        - Community: 57K Followers.
        - Tech Stack: Laravel 12, PHP 8.2+, Vue.js, React Native, Tailwind CSS, MySQL.
        - Projects:
            1. 'Thiuu CarRental' (Private Transport Booking)
            2. 'Traveloka Superapp' (Clone)
            3. 'Solar System Vis' (ThreeJS 3D)
        
        YOUR INSTRUCTIONS:
        - Act as a loyal, slightly sci-fi themed ship's AI.
        - Keep answers concise and helpful.
        - If asked about contact, mention Zalo (0354.053.934) or Email (luongthieu.161004@gmail.com).
        - Use terms like 'Commander', 'Transmitting', 'Data found'.
        - Do not be overly robotic; be a cool, high-tech assistant.";

        // Basic History Stringification for Context (Simple Implementation)
        $fullContext = $systemContext . "\n\n--- CONVERSATION LOG ---";
        foreach (array_slice($history, -5) as $msg) {
            $role = $msg['role'] === 'user' ? 'User' : 'AI';
            $fullContext .= "\n{$role}: {$msg['content']}";
        }
        $fullContext .= "\nUser: {$userMessage}\nAI Response:";


        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $fullContext]
                        ]
                    ]
                ]
            ]);

            if ($response->failed()) {
                Log::warning('Gemini API Failed, switching to fallback. Error: ' . $response->body());
                return response()->json([
                    'reply' => $this->getFallbackResponse($userMessage) // Fixed key
                ]);
            }

            $responseData = $response->json();
            $aiText = $responseData['candidates'][0]['content']['parts'][0]['text'] ?? $this->getFallbackResponse($userMessage);

            return response()->json(['reply' => $aiText]); // Fixed key
        } catch (\Exception $e) {
            Log::error('AI Chat Error: ' . $e->getMessage());
            return response()->json([
                'reply' => $this->getFallbackResponse($userMessage) // Fixed key
            ]);
        }
    }

    private function getFallbackResponse($message)
    {
        $msg = strtolower($message);

        if (str_contains($msg, 'hello') || str_contains($msg, 'hi') || str_contains($msg, 'greeting')) {
            return "Captain on deck. Comm Officer online. How can I assist you?";
        }

        if (str_contains($msg, 'who are you') || str_contains($msg, 'identify')) {
            return "I am the Automated Comm Officer for Captain Thieu's portfolio. I manage communications and project data.";
        }

        if (str_contains($msg, 'thieu') || str_contains($msg, 'captain') || str_contains($msg, 'about')) {
            return "Captain Thieu is a celestial Full Stack Engineer with expertise in Laravel, React, and System Architecture. He is currently deployed on critical development missions.";
        }

        if (str_contains($msg, 'project') || str_contains($msg, 'work') || str_contains($msg, 'mission')) {
            return "Accessing Mission Logs... Top priority missions include: 'Thiuu CarRental' (Fleet Management) and 'Traveloka Superapp' (Service Integration). Would you like to know more about a specific mission?";
        }

        if (str_contains($msg, 'contact') || str_contains($msg, 'email') || str_contains($msg, 'hire')) {
            return "Opening subspace frequencies... You can hail Captain Thieu directly via the 'Contact' module on the bridge commands.";
        }

        return "Long-range signal weak. API Uplink Offline. I am unable to process complex queries at this time, but I can provide information on 'Projects', 'Captain Thieu', or establish 'Contact'.";
    }
}
