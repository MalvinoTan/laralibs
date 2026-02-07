<?php

namespace PsiMikroskil\Laralibs\Database;

use Illuminate\Support\Str;

class ModelWithTimeStamp extends Model
{
    const CREATED_AT = 'waktu_buat';

    const UPDATED_AT = 'waktu_ubah';

    const DELETED_AT = 'waktu_hapus';

    /**
     * Get the table associated with the model.
     *
     * @return string
     */
    public function getTable(): string
    {
        return $this->table ?? Str::snake(class_basename($this));
    }
}