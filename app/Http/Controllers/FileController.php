<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\File;
use Illuminate\Support\Facades\Log;

class FileController extends Controller
{
    public function uploadFiles(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'files' => 'required|array|min:1|max:10',
            'files.*' => 'required|file|mimes:jpg,jpeg,png,pdf,docx,xlsx|max:5120',
        ], [
            'files.required' => 'Please select at least one file to upload.',
            'files.array' => 'Files must be sent as an array.',
            'files.min' => 'You must upload at least one file.',
            'files.max' => 'You cannot upload more than 10 files at once.',
            'files.*.required' => 'Each file is required.',
            'files.*.file' => 'Each upload must be a valid file.',
            'files.*.mimes' => 'Only JPG, JPEG, PNG, PDF, DOCX, and XLSX files are allowed.',
            'files.*.max' => 'Each file must not exceed 5MB in size.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors.',
                'errors' => $validator->errors()
            ], 422);
        }
        $uploadedFiles = [];
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('uploads', $filename, 'public');
                $uploadedFiles[] = [
                    'name' => $filename,
                    'url' => Storage::disk('public')->url($path),
                ];
            }
        }
        File::insert($uploadedFiles);
        Log::info(count($uploadedFiles) . ' files uploaded.');
        return response()->json([
            'success' => true,
            'message' => 'Files uploaded.',
            'files' => $uploadedFiles
        ], 201);
    }
}
