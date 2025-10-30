<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

/**
 * Trait untuk mengisi created_by, updated_by, dan deleted_by secara otomatis.
 */
trait Auditable
{
    public static function bootAuditable()
    {
        // 1. Hook "CREATING": Saat data BARU dibuat
        static::creating(function ($model) {
            // Cek apakah ada user yang login
            if (Auth::check()) {
                $model->created_by = Auth::id();
            }
        });

        // 2. Hook "UPDATING": Saat data DI-EDIT
        static::updating(function ($model) {
            // Cek apakah ada user yang login
            if (Auth::check()) {
                $model->updated_by = Auth::id();
            }
        });

        // 3. Hook "DELETING": Saat data DI-SOFT-DELETE
        // Kita cek dulu apakah model ini MENGGUNAKAN SoftDeletes
        if (in_array('Illuminate\Database\Eloquent\SoftDeletes', class_uses($model))) {
            static::deleting(function ($model) {
                // Cek apakah ini beneran soft delete (bukan force delete)
                if (Auth::check() && !$model->isForceDeleting()) {
                    // Set deleted_by
                    $model->deleted_by = Auth::id();

                    // Penting! Kita harus save dulu sebelum datanya beneran "hilang"
                    $model->save();
                }
            });
        }
    }
}
