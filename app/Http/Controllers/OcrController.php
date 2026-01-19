<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Convertio\Convertio;
use Convertio\Exceptions\APIException;
use Convertio\Exceptions\CURLException;
use Illuminate\Support\Facades\Storage;

class OcrController extends Controller
{
    public function index()
    {
        return view('ocr.index');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,bmp,webp|max:10240', // Max 10MB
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
                    'message' => 'Image uploaded successfully (Simulation Mode)',
                    'filename' => $filename,
                    'redirect_url' => route('ocr.process', ['file' => $filename])
                ]);
            }

            try {
                $API = new Convertio($apiKey);
                // OCR Options
                $options = [
                    'ocr_enabled' => true,
                    'ocr_settings' => [
                        'langs' => ['vie', 'eng'], // Detect Vietnamese and English
                        'page_nums' => '1-100' // Extract all pages (or up to 100)
                    ]
                ];

                $result = $API->start($fullPath, 'docx', $options);
                $convertID = $result->getConvertID();

                return response()->json([
                    'success' => true,
                    'message' => 'OCR started successfully',
                    'filename' => $filename,
                    'convert_id' => $convertID,
                    'redirect_url' => route('ocr.process', ['file' => $filename, 'id' => $convertID])
                ]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => 'Convertio Error: ' . $e->getMessage()], 500);
            }
        }

        return response()->json(['success' => false, 'message' => 'No file uploaded'], 400);
    }

    public function process(Request $request)
    {
        return view('ocr.process');
    }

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
                'progress' => $API->step_percent,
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

        // Note: For simulation, we return the original image renamed to .docx just to show the flow completing.
        // In reality, converting image -> docx drastically changes file content, but for simulation of "download availability" this suffices.
        // Ideally we would return a dummy .txt or .docx file.

        if (empty($apiKey) || empty($convertID)) {
            $localPath = 'temp_docs/' . $filename;

            if (Storage::disk('public')->exists($localPath)) {
                $headers = [
                    'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'Content-Disposition' => 'attachment; filename="ocr_result_' . pathinfo($filename, PATHINFO_FILENAME) . '.docx"',
                ];
                // We return the image file pretending it's the result, user will see garbage if opened as docx, 
                // but verifies the download logic. 
                // BETTER: Create a dummy text file saying "OCR Simulation Result"

                $dummyContent = "This is a simulated OCR result for file: " . $filename;

                return response($dummyContent, 200, [
                    'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'Content-Disposition' => 'attachment; filename="ocr_result_' . pathinfo($filename, PATHINFO_FILENAME) . '.docx"',
                ]);
            }

            return response('File not found', 404);
        }

        try {
            $API = new Convertio($apiKey);
            $API->__set('convert_id', $convertID);
            $API->status();

            if ($API->step == 'finish') {
                $content = $API->fetchResultContent()->result_content;
                $API->delete();

                $headers = [
                    'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'Content-Disposition' => 'attachment; filename="ocr_result_' . pathinfo($filename, PATHINFO_FILENAME) . '.docx"',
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
