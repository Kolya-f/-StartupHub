<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Startup;
use Illuminate\Support\Str;

$startups = Startup::all();

foreach ($startups as $startup) {
    $slug = Str::slug($startup->name);
    $originalSlug = $slug;
    $counter = 1;
    
    // Проверяем, существует ли уже такой slug (исключая текущий стартап)
    while (Startup::where('slug', $slug)->where('id', '!=', $startup->id)->exists()) {
        $slug = $originalSlug . '-' . $counter++;
    }
    
    // Если slug изменился, обновляем
    if ($slug !== $startup->slug) {
        echo "Updating {$startup->name}: {$startup->slug} -> {$slug}\n";
        $startup->slug = $slug;
        $startup->save();
    }
}

echo "Slugs fixed successfully!\n";
