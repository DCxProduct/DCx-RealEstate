<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$types = App\Models\Rental_Type::orderBy('id')->get(['id','title_en','title_km']);
foreach ($types as $type) {
    $count = App\Models\OtherRental::where('type', $type->id)->count();
    echo $type->id . '|' . $type->title_en . '|' . $count . PHP_EOL;
}
echo 'other_rentals_total=' . App\Models\OtherRental::count() . PHP_EOL;
