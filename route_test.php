<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$request = Illuminate\Http\Request::create('/dokumen/019f2f06-aebc-7060-a46c-a9a2af33ba46', 'DELETE');
$response = $app->handle($request);
echo "Status: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() != 302 && $response->getStatusCode() != 200) {
    echo $response->getContent();
}
