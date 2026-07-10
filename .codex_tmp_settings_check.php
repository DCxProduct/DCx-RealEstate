<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$settings = App\Models\Setting::find(1);
if ($settings) {
    echo 'per_page_results=' . $settings->per_page_results . PHP_EOL;
    echo 'verified_properties_only=' . $settings->verified_properties_only . PHP_EOL;
} else {
    echo 'settings_not_found' . PHP_EOL;
}
