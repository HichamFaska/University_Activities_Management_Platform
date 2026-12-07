<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileStorageService {

    private const DISK = 'public';

    public function upload(UploadedFile $file, string $directory): string {
        return $file->store($directory, self::DISK);
    }

    public function delete(?string $path): bool {
        if(!$path){
            return false;
        }

        return Storage::disk(self::DISK)->delete($path);
    }


    public function replace(UploadedFile $file, ?string $oldPath, string $directory): string {
        $newPath = $this->upload($file, $directory);

        if($oldPath){
            $this->delete($oldPath);
        }

        return $newPath;
    }

    public function url(?string $path): ?string {

        /** @var \Illuminate\Filesystem\FilesystemAdapter $storage */
        $storage = Storage::disk(self::DISK);

        return $path ? $storage->url($path): null;
    }
}
