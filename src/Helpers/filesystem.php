<?php


use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

if (!function_exists('storeUploaded')) {
    /**
     * Store uploaded file to selected disk
     *
     * @param string $disk
     * @param UploadedFile $uploadedFile
     * @param string|null $filename
     * @param bool $use_original_name
     * @param bool $return_path
     * @param int $max_filename
     * @return string
     */
    function storeUploaded(string $disk, UploadedFile $uploadedFile, ?string $filename = null, bool $use_original_name = false, bool $return_path = false, int $max_filename = 32): string
    {
        $extension = $uploadedFile->clientExtension();
        $content = $uploadedFile->getContent();

        if ($use_original_name) {
            $filename = $uploadedFile->getClientOriginalName();
        } else {
            if (!$filename) {
                $uniqueHash = md5(uniqid(rand()));
                $filename = substr($uniqueHash, 0, $max_filename - strlen($extension) - 1) . '.' . $extension;
            }
        }

        if (Storage::disk($disk)->put($filename, $content)) {
            return $return_path ? disk_path($disk, $filename) : $filename;
        }
        return false;
    }
}


if (!function_exists('disk_path')) {
    /**
     * Get filesystem disk path
     *
     * @param string $disk
     * @param string|null $path
     * @return string
     */
    function disk_path(string $disk, ?string $path = null): string
    {
        return config('filesystems.disks.' . $disk . '.root') . '/' . $path;
    }
}