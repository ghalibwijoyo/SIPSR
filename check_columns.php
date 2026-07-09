<?php

$directories = [__DIR__.'/app', __DIR__.'/resources/views', __DIR__.'/routes'];

$columnsToCheck = [
    // activity_logs
    'role_saat_itu', 'jenis_aktivitas', 'detail', 'ip_address', 'user_agent',
    // banks
    'nama',
    // document_histories
    'field_name', 'old_value', 'new_value', 'changed_by_id', 'changed_at',
    // document_share_links
    'token', 'expired_at', 'revoked_at', 'created_by_id',
    // documents
    'nomor_dokumen', 'nama_dokumen', 'bank_id', 'category_id', 'tanggal_dokumen', 'deskripsi', 'file_path', 'file_name', 'uploader_id', 'updated_by_id', 'deleted_by_id',
    // users
    'nik', 'nama_lengkap', 'role', 'is_active', 'deactivated_at'
];

$results = array_fill_keys($columnsToCheck, 0);

function searchDir($dir, &$results) {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($iterator as $file) {
        if ($file->isFile() && in_array($file->getExtension(), ['php'])) {
            $content = file_get_contents($file->getPathname());
            foreach ($results as $col => &$count) {
                $count += substr_count($content, $col);
            }
        }
    }
}

foreach ($directories as $dir) {
    searchDir($dir, $results);
}

echo "Column Usage Count:\n";
foreach ($results as $col => $count) {
    echo "$col: $count\n";
}
