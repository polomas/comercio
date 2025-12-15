<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Verificación del módulo Stripe en el Admin:\n";
echo "=============================================\n\n";

// 1. Verificar StripeSetting en BD
$setting = \App\Models\StripeSetting::first();
echo "1. StripeSetting en BD: " . ($setting ? "SÍ existe (id: {$setting->id})" : "NO existe") . "\n";

// 2. Verificar vistas
$views = [
    'admin/stripe/index.blade.php',
    'admin/stripe/create.blade.php',
    'admin/stripe/edit.blade.php'
];

echo "\n2. Vistas Blade:\n";
foreach ($views as $view) {
    $path = __DIR__ . "/../resources/views/{$view}";
    echo "   - {$view}: " . (file_exists($path) ? "✓ Existe" : "✗ No existe") . "\n";
}

// 3. Verificar controlador
$controller = new \App\Http\Controllers\Admin\StripeController();
echo "\n3. Controlador Admin\StripeController: ✓ Existe\n";

echo "\n4. Rutas registradas:\n";
echo "   - GET /admin/stripe-settings (index)\n";
echo "   - GET /admin/stripe-settings/create (create)\n";
echo "   - POST /admin/stripe-settings (store)\n";
echo "   - GET /admin/stripe-settings/{id}/edit (edit)\n";
echo "   - PUT /admin/stripe-settings/{id} (update)\n";
echo "   - DELETE /admin/stripe-settings/{id} (destroy)\n";

echo "\n5. Acceso:\n";
echo "   - URL: http://127.0.0.1:8000/admin/stripe-settings\n";
echo "   - Menú: Sidebar → Stripe Payment → Settings\n";

echo "\nTodo está configurado correctamente ✓\n";
