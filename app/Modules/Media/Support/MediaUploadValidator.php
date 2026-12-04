<?php

namespace App\Modules\Media\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

final class MediaUploadValidator
{
    public const IMAGE_MAX_BYTES = 4 * 1024 * 1024;

    public const PDF_MAX_BYTES = 10 * 1024 * 1024;

    /**
     * @var array<string, list<string>>
     */
    private const IMAGE_TYPES = [
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png' => ['image/png'],
        'gif' => ['image/gif'],
        'webp' => ['image/webp'],
    ];

    public static function validate(UploadedFile $file): void
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $mime = self::acceptedMime($file, self::IMAGE_TYPES[$extension] ?? ['application/pdf']);
        $size = (int) $file->getSize();

        if (isset(self::IMAGE_TYPES[$extension])) {
            if (! in_array($mime, self::IMAGE_TYPES[$extension], true)) {
                throw ValidationException::withMessages([
                    'file' => 'The image type does not match its extension.',
                ]);
            }

            if ($size > self::IMAGE_MAX_BYTES) {
                throw ValidationException::withMessages([
                    'file' => 'Images must be 4 MB or smaller.',
                ]);
            }

            return;
        }

        if ($extension === 'pdf') {
            if ($mime !== 'application/pdf') {
                throw ValidationException::withMessages([
                    'file' => 'The PDF type does not match its extension.',
                ]);
            }

            if ($size > self::PDF_MAX_BYTES) {
                throw ValidationException::withMessages([
                    'file' => 'PDFs must be 10 MB or smaller.',
                ]);
            }

            return;
        }

        throw ValidationException::withMessages([
            'file' => 'Upload a JPG, PNG, GIF, WebP, or PDF file.',
        ]);
    }

    public static function mime(UploadedFile $file): string
    {
        self::validate($file);

        $extension = strtolower($file->getClientOriginalExtension());
        $allowed = self::IMAGE_TYPES[$extension] ?? ['application/pdf'];

        return self::acceptedMime($file, $allowed);
    }

    public static function extension(UploadedFile $file): string
    {
        return strtolower($file->getClientOriginalExtension());
    }

    /**
     * @param  list<string>  $allowed
     */
    private static function acceptedMime(UploadedFile $file, array $allowed): string
    {
        $guessed = strtolower((string) $file->getMimeType());
        $client = strtolower((string) $file->getClientMimeType());
        $generic = ['', 'application/octet-stream', 'application/x-empty', 'inode/x-empty'];

        if (in_array($guessed, $allowed, true)) {
            return $guessed;
        }

        if (in_array($guessed, $generic, true) && in_array($client, $allowed, true)) {
            return $client;
        }

        return $guessed;
    }
}
