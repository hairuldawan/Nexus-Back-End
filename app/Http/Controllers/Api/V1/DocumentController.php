<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Http\Resources\DocumentResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    // List semua dokumen + filter mengikut siapa yang login
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Document::with(['uploader', 'department', 'category']);

        // Kawalan akses: Admin nampak semua, Manager nampak depatmen shaja, Employee nampak Public shaja
        if ($user->hasRole('admin')) {
            // Tiada filter, admin nampak semua
        } elseif ($user->hasRole('manager')) {
            $query->where(function ($q) use ($user) {
                $q->where('access_level', 'public')
                  ->orWhere('department_id', $user->department_id)
                  ->orWhere('uploaded_by', $user->id);
            });
        } else {
            $query->where('access_level', 'public');
        }

        // Carian keyword pada title & description
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'ilike', '%' . $request->search . '%')
                  ->orWhere('description', 'ilike', '%' . $request->search . '%');
            });
        }

        // Filter ikut kategori & jabatan
        if ($request->category_id) $query->where('category_id', $request->category_id);
        if ($request->department_id) $query->where('department_id', $request->department_id);

        $documents = $query->get();

        return response()->json([
            'total' => $documents->count(),
            'documents' => DocumentResource::collection($documents), // Tukar data ke format JSON Resource
        ]);
    }

    // Lihat satu dokumen secara spesifik
    public function show($id)
    {
        $document = Document::with(['uploader', 'department', 'category'])->findOrFail($id);
        $this->authorize('view', $document);

        return new DocumentResource($document);
    }

    // Proses upload dokumen baru
    public function store(Request $request)
    {
        $this->authorize('create', Document::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:document_categories,id',
            'department_id' => 'required|exists:departments,id',
            'access_level' => 'required|in:public,department,private',
            'file' => 'required|file|mimes:pdf,docx,xlsx,jpg,png|max:10240',
        ]);

        // Simpan fail fizikal ke storage/app/public/documents
        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('documents', $fileName, 'public');

        // Simpan rekod ke database
        $document = Document::create([
            'title' => $validated['title'],
            'description' => $request->description,
            'file_name' => $fileName,
            'file_path' => $filePath,
            'file_type' => $file->getClientOriginalExtension(),
            'file_size' => $file->getSize(),
            'category_id' => $validated['category_id'],
            'department_id' => $validated['department_id'],
            'access_level' => $validated['access_level'],
            'uploaded_by' => $request->user()->id,
            'download_count' => 0,
        ]);

        return response()->json([
            'message' => 'Document uploaded successfully',
            'document' => new DocumentResource($document->load(['uploader', 'department', 'category'])),
        ], 201);
    }

    // Kemaskini maklumat dokumen
    public function update(Request $request, $id)
    {
        $document = Document::findOrFail($id);
        $this->authorize('update', $document);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:document_categories,id',
            'department_id' => 'required|exists:departments,id',
            'access_level' => 'required|in:public,department,private',
        ]);

        $document->update($validated);

        return response()->json([
            'message' => 'Document updated successfully',
            'document' => new DocumentResource($document->load(['uploader', 'department', 'category'])),
        ]);
    }

    // Padam dokumen & fail fizikal
    public function destroy($id)
    {
        $document = Document::findOrFail($id);
        $this->authorize('delete', $document);

        // Buang fail dari folder storage sebelum delete rekod DB
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return response()->json(['message' => 'Document deleted successfully']);
    }

    // Download fail & tambah kiraan download_count
    public function download($id)
    {
        $document = Document::findOrFail($id);
        $this->authorize('view', $document);

        $document->increment('download_count'); // Tambah +1 pada column download_count

        $filePath = storage_path('app/public/' . $document->file_path);

        if (!file_exists($filePath)) {
            return response()->json(['message' => 'File not found'], 404);
        }

        return response()->download($filePath, $document->file_name);
    }
}