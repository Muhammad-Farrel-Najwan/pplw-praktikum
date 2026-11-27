<?php

namespace App\Services;

use App\Models\Field;
use App\Models\FieldPhoto;
use App\Models\Venue;
use App\Models\VenuePhoto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaService
{
    public function storeVenuePhoto(
        Venue $venue,
        UploadedFile $file,
        string $status = 'active',
        ?int $changeRequestId = null,
    ): VenuePhoto {
        $path = $file->store('venues/'.$venue->id, 'public');
        $sortOrder = (int) $venue->photos()->max('sort_order') + 1;
        $isPrimary = $venue->photos()->where('is_primary', true)->doesntExist();

        return VenuePhoto::create([
            'venue_id' => $venue->id,
            'change_request_id' => $changeRequestId,
            'path' => $path,
            'sort_order' => $sortOrder,
            'is_primary' => $isPrimary,
            'status' => $status,
        ]);
    }

    public function storeFieldPhoto(Field $field, UploadedFile $file): FieldPhoto
    {
        $path = $file->store('fields/'.$field->id, 'public');
        $sortOrder = (int) $field->photos()->max('sort_order') + 1;
        $isPrimary = $field->photos()->where('is_primary', true)->doesntExist();

        return FieldPhoto::create([
            'field_id' => $field->id,
            'path' => $path,
            'sort_order' => $sortOrder,
            'is_primary' => $isPrimary,
        ]);
    }

    public function delete(?string $path): void
    {
        if ($path !== null && $path !== '') {
            Storage::disk('public')->delete($path);
        }
    }
}
