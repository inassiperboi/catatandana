<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MonthlyDocument;
use Illuminate\Support\Str;

class MonthlyDocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = MonthlyDocument::with(['company', 'profile', 'uploader']);

        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }
        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }
        if ($request->filled('month')) {
            $query->where('month', $request->month);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $docs = $query->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($d) {
                return [
                    'id' => $d->id,
                    'company_id' => $d->company_id,
                    'profile_id' => $d->profile_id,
                    'company_name' => $d->company ? $d->company->name : null,
                    'profile_name' => $d->profile ? $d->profile->name : null,
                    'year' => $d->year,
                    'month' => $d->month,
                    'title' => $d->title,
                    'category' => $d->category,
                    'original_filename' => $d->original_filename,
                    'stored_filename' => $d->stored_filename,
                    'file_path' => $d->file_path,
                    'file_size' => $d->file_size,
                    'mime_type' => $d->mime_type,
                    'notes' => $d->notes,
                    'uploader_name' => $d->uploader ? $d->uploader->name : 'Admin',
                    'created_at' => $d->created_at ? $d->created_at->format('Y-m-d H:i') : null,
                ];
            });

        return response()->json(['documents' => $docs, 'count' => $docs->count()]);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:51200', // max 50MB
            'title' => 'required|string',
            'year' => 'required|integer',
            'month' => 'required|integer|between:1,12',
            'category' => 'required|string',
        ]);

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        $allowed = ['pdf', 'xlsx', 'xls', 'docx', 'doc', 'png', 'jpg', 'jpeg', 'webp', 'csv'];

        if (!in_array($ext, $allowed)) {
            return response()->json(['detail' => "Format file '.{$ext}' tidak diizinkan. Gunakan PDF, Excel, Word, atau Gambar."], 400);
        }

        $uploadDir = public_path('uploads/documents');
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $originalName = $file->getClientOriginalName();
        $storedName = $request->year . '_' . $request->month . '_' . Str::random(8) . '_' . $originalName;
        $file->move($uploadDir, $storedName);

        $fileSize = filesize($uploadDir . '/' . $storedName);
        $mimeType = mime_content_type($uploadDir . '/' . $storedName) ?: 'application/octet-stream';
        $userId = auth()->id() ?? 1;

        $doc = MonthlyDocument::create([
            'company_id' => $request->company_id ?: null,
            'profile_id' => $request->profile_id ?: null,
            'entity_type' => $request->entity_type ?? 'perusahaan',
            'year' => (int)$request->year,
            'month' => (int)$request->month,
            'title' => trim($request->title),
            'category' => trim($request->category),
            'original_filename' => $originalName,
            'stored_filename' => $storedName,
            'file_path' => 'uploads/documents/' . $storedName,
            'file_size' => $fileSize,
            'mime_type' => $mimeType,
            'notes' => $request->notes,
            'uploaded_by' => $userId,
        ]);

        return response()->json(['message' => 'Dokumen berhasil diunggah', 'id' => $doc->id]);
    }

    public function download($id)
    {
        $doc = MonthlyDocument::findOrFail($id);
        $fullPath = public_path($doc->file_path);
        if (!file_exists($fullPath)) {
            abort(404, 'File fisik tidak ditemukan di server.');
        }

        return response()->download($fullPath, $doc->original_filename);
    }

    public function view($id)
    {
        $doc = MonthlyDocument::findOrFail($id);
        $fullPath = public_path($doc->file_path);
        if (!file_exists($fullPath)) {
            abort(404, 'File fisik tidak ditemukan di server.');
        }

        return response()->file($fullPath, [
            'Content-Type' => $doc->mime_type,
            'Content-Disposition' => 'inline; filename="' . $doc->original_filename . '"',
        ]);
    }

    public function destroy($id)
    {
        $doc = MonthlyDocument::findOrFail($id);
        $fullPath = public_path($doc->file_path);
        if (file_exists($fullPath)) {
            @unlink($fullPath);
        }
        $doc->delete();

        return response()->json(['message' => 'Dokumen berhasil dihapus']);
    }
}
