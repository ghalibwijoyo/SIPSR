<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
Auth::login(App\Models\User::first());
$dokumen = App\Models\Document::first();
$html = view('dokumen.show', ['dokumen' => $dokumen])->render();
file_put_contents('test_view.html', $html);
echo "Done";
