<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use App\Models\Setting;
use App\Http\Controllers\Admin\SettingController;
$png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
file_put_contents($tmp = storage_path('app/kop-test.png'), $png);
$setting = Setting::current();
$request = Illuminate\Http\Request::create('/admin/pengaturan', 'POST', $setting->getAttributes());
$request->files->set('letterhead_file', new Illuminate\Http\UploadedFile($tmp, 'kop.png', 'image/png', null, true));
(new SettingController())->update($request);
$setting->refresh();
echo 'kolom letterhead: ' . $setting->letterhead . PHP_EOL;
echo 'file tersimpan: ' . var_export(Illuminate\Support\Facades\Storage::disk('public')->exists($setting->letterhead), true) . PHP_EOL;
unlink($tmp);

