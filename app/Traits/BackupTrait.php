<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;

trait BackupTrait
{
    public static function bootBackupTrait()
    {
        static::created(function ($model) {
            $table = $model->getTable();
            self::backupTable($table);
        });
    }

    protected static function backupTable($table)
    {
        $data = DB::table($table)->get();
        $path = storage_path("app/backups/{$table}.csv");

        // directory ensure karo
        if (!is_dir(storage_path('app/backups'))) {
            mkdir(storage_path('app/backups'), 0755, true);
        }

        $handle = fopen($path, 'w');

        if ($data->count() > 0) {
            fputcsv($handle, array_keys((array)$data[0]));
        }

        foreach ($data as $row) {
            fputcsv($handle, (array)$row);
        }

        fclose($handle);
    }
}
