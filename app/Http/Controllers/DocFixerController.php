<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Convertio\Convertio;
use Convertio\Exceptions\APIException;
use Convertio\Exceptions\CURLException;

class DocFixerController extends Controller
{
    public function index()
    {
        return view('doc-fixer.index');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:docx,doc|max:10240', // Max 10MB
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            // Store file temporarily on public disk for easier access/debug
            $path = $file->storeAs('temp_docs', $filename, 'public');
            $fullPath = storage_path('app/public/' . $path);

            $apiKey = env('CONVERTIO_API_KEY');

            // If no API key, fallback to simulation mode
            if (empty($apiKey)) {
                return response()->json([
                    'success' => true,
                    'message' => 'File uploaded successfully (Simulation Mode)',
                    'filename' => $filename,
                    'redirect_url' => route('doc-fixer.process', ['file' => $filename])
                ]);
            }

            try {
                $API = new Convertio($apiKey);
                // Convert to docx to fix encoding/structure issues
                // Convertio needs a valid local path or URL. 
                $result = $API->start($fullPath, 'docx');
                $convertID = $result->getConvertID();

                return response()->json([
                    'success' => true,
                    'message' => 'Conversion started successfully',
                    'filename' => $filename,
                    'convert_id' => $convertID,
                    'redirect_url' => route('doc-fixer.process', ['file' => $filename, 'id' => $convertID])
                ]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => 'Convertio Error: ' . $e->getMessage()], 500);
            }
        }

        return response()->json(['success' => false, 'message' => 'No file uploaded'], 400);
    }

    public function process(Request $request)
    {
        return view('doc-fixer.process');
    }

    // New method to check status
    public function checkStatus(Request $request)
    {
        $convertID = $request->query('id');
        $apiKey = env('CONVERTIO_API_KEY');

        if (empty($convertID) || empty($apiKey)) {
            // Simulation logic
            return response()->json([
                'step' => 'finish',
                'progress' => 100
            ]);
        }

        try {
            $API = new Convertio($apiKey);
            $API->__set('convert_id', $convertID);
            $API->status();

            return response()->json([
                'step' => $API->step, // upload, convert, finish
                'progress' => $API->step_percent, // Correct property name 
                'message' => $API->error_message ?? ''
            ]);
        } catch (\Exception $e) {
            return response()->json(['step' => 'error', 'message' => $e->getMessage()]);
        }
    }

    public function download(Request $request)
    {
        $filename = $request->query('file');
        $convertID = $request->query('id');
        $apiKey = env('CONVERTIO_API_KEY');

        if (empty($apiKey) || empty($convertID)) {
            // Simulation download: Try to return the original uploaded file
            // We stored it in 'public' disk -> 'temp_docs' directory

            if (\Illuminate\Support\Facades\Storage::disk('public')->exists('temp_docs/' . $filename)) {
                $headers = [
                    'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'Content-Disposition' => 'attachment; filename="fixed_' . basename($filename) . '"',
                ];
                return \Illuminate\Support\Facades\Storage::disk('public')->download('temp_docs/' . $filename, 'fixed_' . basename($filename), $headers);
            }

            // Fallback if file not found
            $headers = [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'Content-Disposition' => 'attachment; filename="fixed_' . basename($filename) . '"',
            ];
            return response('This is a dummy fixed file content for demonstration (Simulation Mode). Uploaded file not found.', 200, $headers);
        }

        try {
            $API = new Convertio($apiKey);
            $API->__set('convert_id', $convertID);
            $API->status(); // Refresh status to get download url

            if ($API->step == 'finish') {
                // We can redirect to the convertio URL or download acts as proxy
                // Redirecting is easier and saves server bandwidth
                $downloadUrl = $result->output->url ?? null; // API might store it differently
                // The library method download() saves to local.
                // We want to stream it to user.

                // Getting direct URL from internal data is safer
                // Let's use the library's approach to fetch content and stream it
                $content = $API->fetchResultContent()->result_content;
                $API->delete(); // Clean up on Convertio side

                $headers = [
                    'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'Content-Disposition' => 'attachment; filename="fixed_' . basename($filename) . '"',
                ];

                return response($content, 200, $headers);
            } else {
                return "File not ready yet.";
            }
        } catch (\Exception $e) {
            return "Error downloading file: " . $e->getMessage();
        }
    }
}
