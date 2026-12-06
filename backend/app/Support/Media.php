<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class Media
{
    /** Turn a stored image path into a public URL for the storefront API. */
    public static function url(?string $path): ?string
    {
        if (! filled($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        // Frontend public assets (seeded cut-outs), e.g. /phones/iphone.png
        if (str_starts_with($path, '/phones/') || str_starts_with($path, '/accessories/')) {
            return $path;
        }

        if (str_starts_with($path, '/storage/')) {
            return url($path);
        }

        // Filament FileUpload on the public disk stores paths like "phones/foo.jpg"
        return Storage::disk('public')->url($path);
    }

    /** @param  iterable<int, object>  $records */
    public static function mapCollection(iterable $records): array
    {
        return collect($records)
            ->map(fn ($record) => self::mapRecord($record))
            ->values()
            ->all();
    }

    public static function mapRecord(object $record): array
    {
        $data = $record->toArray();
        if (array_key_exists('image_url', $data)) {
            $data['image_url'] = self::url($data['image_url'] ?? null);
        }

        return $data;
    }
}
