<?php

namespace App\Modules\Media\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Media\Requests\UploadMediaRequest;
use App\Modules\Media\Services\MediaService;
use App\Traits\ApiResponse;

class MediaController extends Controller
{
    use ApiResponse;

    protected $mediaService;

    public function __construct(MediaService $mediaService)
    {
        $this->mediaService = $mediaService;
    }

    public function upload(UploadMediaRequest $request)
    {
        $file = $request->file('file');
        
        $mediaAsset = $this->mediaService->uploadMedia($file);
        
        return $this->successResponse('Media uploaded successfully', $mediaAsset, 201);
    }
}
