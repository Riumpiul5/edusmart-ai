<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;

class MaterialDownloadController extends Controller
{
    public function download(Material $material)
    {
        Gate::authorize('download', $material);

        if (!$material->file_path || !Storage::disk('local')->exists($material->file_path)) {
            abort(404, 'File materi tidak ditemukan.');
        }

        return response()->download(
            Storage::disk('local')->path($material->file_path),
            $material->file_original_name ?? basename($material->file_path)
        );
    }
}