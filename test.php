<?php
require __DIR__ . '/vendor/autoload.php';

try {
    // Le pasamos un array dummy solo para ver si logra instanciar la clase principal
    $config = [
        'CONSUMER_KEY' => 'test',
        'CONSUMER_SECRET' => 'test'
    ];
    
    $ht = new \PHT\PHT($config);
    echo "¡Éxito total! El autoloader encontró y cargó la clase PHT.\n";
    var_dump($ht);
    
} catch (\Exception $e) {
    // Si tira una excepción propia de la librería (ej: error de conexión), también es un éxito porque significa que cargó la clase.
    echo "Explotó por lógica interna, pero la clase cargó bien: " . $e->getMessage() . "\n";
} catch (\Error $e) {
    echo "Error fatal: " . $e->getMessage() . "\n";
}