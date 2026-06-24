<?php

namespace App\Modules\Media\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;

class MediaService
{
    public function uploadMedia(UploadedFile $file)
    {
        $id = (string) Str::ulid();
        $fileName = $id . '.' . $file->getClientOriginalExtension();
        
        $filePath = $file->storeAs('media', $fileName, 'public');
        
        $mediaAsset = [
            'id' => $id,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => Storage::url($filePath),
            'mime_type' => $file->getMimeType(),
            'size_bytes' => $file->getSize(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];

        DB::table('media_assets')->insert($mediaAsset);

        return $mediaAsset;
    }
}
