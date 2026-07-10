<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo 'properties_total=' . App\Models\Property::count() . PHP_EOL;
echo 'properties_verified=' . App\Models\Property::where('status', 'verified')->count() . PHP_EOL;
echo 'properties_pending=' . App\Models\Property::where('status', 'pending')->count() . PHP_EOL;
echo 'properties_unverified=' . App\Models\Property::where('status', 'unverified')->count() . PHP_EOL;
echo 'properties_admin=' . App\Models\Property::where('user_type', 'admin')->count() . PHP_EOL;
echo 'properties_user=' . App\Models\Property::where('user_type', 'user')->count() . PHP_EOL;
