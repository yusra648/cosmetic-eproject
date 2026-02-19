<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BackupController extends Controller
{
    public function backupCSV()
    {
        $tables = ['users', 'products', 'user_orders']; 

        $backupPath = storage_path('app/backups');
        if (!File::exists($backupPath)) {
            File::makeDirectory($backupPath, 0777, true, true);
        }

        foreach ($tables as $table) {
            $fileName = $table . '_backup.csv';   // ✅ fixed file name
            $filePath = $backupPath . '/' . $fileName;

            // Agar file exist nahi karti to pehli dafa header bhi likhna hai
            $isNewFile = !File::exists($filePath);

            $data = DB::table($table)->get();
            $handle = fopen($filePath, 'a'); // ✅ append mode

            if ($isNewFile) {
                // Pehli dafa headers likh do
                $columns = DB::getSchemaBuilder()->getColumnListing($table);
                fputcsv($handle, $columns);
            }

            // Naya data append karo
            foreach ($data as $row) {
                fputcsv($handle, (array)$row);
            }

            fclose($handle);
        }

        return "CSV backups appended successfully in storage/app/backups/";
    }
}
