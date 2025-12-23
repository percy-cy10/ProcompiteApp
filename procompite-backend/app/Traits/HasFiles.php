<?php


namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HasFiles
{
    protected $fileFields = [];

    /**
     * Guardar archivo en el sistema de archivos
     */
    protected function storeFile(UploadedFile $file, string $folder, string $disk = 'public')
    {
        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $fileName = Str::slug(pathinfo($originalName, PATHINFO_FILENAME));
        $uniqueName = $fileName . '_' . time() . '_' . Str::random(10) . '.' . $extension;

        $path = $file->storeAs($folder, $uniqueName, $disk);

        return [
            'path' => $path,
            'original_name' => $originalName,
            'size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'extension' => $extension,
        ];
    }

    /**
     * Eliminar archivo del sistema de archivos
     */
    protected function deleteFile(?string $path, string $disk = 'public')
    {
        if ($path && Storage::disk($disk)->exists($path)) {
            return Storage::disk($disk)->delete($path);
        }
        return false;
    }

    /**
     * Obtener URL pública del archivo
     */
    protected function getFileUrl(?string $path, string $disk = 'public')
    {
        if (!$path) {
            return null;
        }

        return Storage::disk($disk)->url($path);
    }

    /**
     * Procesar múltiples archivos
     */
    protected function processFiles(array $data, array $fileFields, string $folder, string $disk = 'public')
    {
        foreach ($fileFields as $field) {
            if (isset($data[$field]) && $data[$field] instanceof UploadedFile) {
                $fileInfo = $this->storeFile($data[$field], $folder, $disk);

                $data[$field] = $fileInfo['path'];
                $data["{$field}_original_name"] = $fileInfo['original_name'];
                $data["{$field}_size"] = $fileInfo['size'];
                $data["{$field}_mime_type"] = $fileInfo['mime_type'];
                $data["{$field}_extension"] = $fileInfo['extension'];
            }
        }

        return $data;
    }

    /**
     * Eliminar archivos asociados al modelo
     */
    protected function deleteModelFiles($model, array $fileFields, string $disk = 'public')
    {
        foreach ($fileFields as $field) {
            if ($model->$field) {
                $this->deleteFile($model->$field, $disk);
            }
        }
    }
}
