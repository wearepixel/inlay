<?php

declare(strict_types=1);

namespace WeArePixel\Inlay\Livewire\Concerns;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

trait StoresImageUploads
{
    protected function storeImageUpload(TemporaryUploadedFile $file, string $key): string
    {
        // $key comes from the browser. In a rule name, "a\.b" would point the
        // validator at a value that does not exist, and the file would pass.
        $validator = Validator::make(
            ['image' => $file],
            ['image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120']],
        );

        if ($validator->fails()) {
            throw ValidationException::withMessages(["imageUploads.{$key}" => $validator->errors()->get('image')]);
        }

        return (string) $file->store('inlay', config('inlay.disk', 'public'));
    }
}
