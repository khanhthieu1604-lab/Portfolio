<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SpotifyWebAPI\Session;
use SpotifyWebAPI\SpotifyWebAPI;
use Illuminate\Support\Facades\Cache;

class MusicController extends Controller
{
    public function index()
    {
        return view('music.index');
    }

    public function search(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:1',
        ]);

        $query = $request->input('query');
        $clientId = env('SPOTIFY_CLIENT_ID');
        $clientSecret = env('SPOTIFY_CLIENT_SECRET');

        if (empty($clientId) || empty($clientSecret)) {
            // Simulation Mode (if credentials missing)
            $simulatedResults = [
                (object)[
                    'name' => 'Simulated Track: ' . $query,
                    'artists' => [(object)['name' => 'Demo Artist']],
                    'album' => (object)[
                        'images' => [(object)['url' => 'https://via.placeholder.com/300x300.png?text=Album+Art']]
                    ],
                    'preview_url' => null, // No preview in simulation
                    'external_urls' => (object)['spotify' => '#']
                ]
            ];
            return response()->json(['tracks' => ['items' => $simulatedResults], 'simulation' => true]);
        }

        try {
            // Try to get token from cache or request new one
            $accessToken = Cache::remember('spotify_access_token', 50, function () use ($clientId, $clientSecret) {
                $session = new Session(
                    $clientId,
                    $clientSecret
                );
                $session->requestCredentialsToken();
                return $session->getAccessToken();
            });

            $api = new SpotifyWebAPI();
            $api->setAccessToken($accessToken);

            $results = $api->search($query, 'track', ['limit' => 12]);

            return response()->json($results);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
