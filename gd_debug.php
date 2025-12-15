<?php
echo "<h2>Debug Específico - Extensión GD</h2>";

// 1. Información del sistema
echo "<h3>Información del Sistema</h3>";
echo "PHP Version: " . phpversion() . "<br>";
echo "SAPI: " . php_sapi_name() . "<br>";
echo "Archivo php.ini: " . php_ini_loaded_file() . "<br>";
echo "Directorio extensiones: " . ini_get('extension_dir') . "<br>";

// 2. Verificar archivo GD
$ext_dir = ini_get('extension_dir');
$gd_dll = $ext_dir . '\\php_gd2.dll';
echo "Ruta GD DLL: " . $gd_dll . "<br>";
echo "¿Existe archivo?: " . (file_exists($gd_dll) ? '✅ SÍ' : '❌ NO') . "<br>";
echo "Tamaño archivo: " . (file_exists($gd_dll) ? filesize($gd_dll) . ' bytes' : 'N/A') . "<br>";

// 3. Verificar dependencias de GD
echo "<h3>Dependencias de GD</h3>";
$required_extensions = ['mbstring', 'fileinfo', 'exif'];
foreach ($required_extensions as $ext) {
    echo "{$ext}: " . (extension_loaded($ext) ? '✅ Cargada' : '❌ Faltante') . "<br>";
}

// 4. Intentar cargar GD manualmente
echo "<h3>Carga Manual de GD</h3>";
if (!extension_loaded('gd')) {
    echo "GD no está cargado automáticamente.<br>";

    // Intentar diferentes formas de cargar
    $load_methods = [
        'dl("php_gd2.dll")',
        'dl("gd2.dll")',
        'extension_loaded("gd")'
    ];

    foreach ($load_methods as $method) {
        $result = @eval("return {$method};");
        echo "{$method}: " . ($result ? '✅ Éxito' : '❌ Falló') . "<br>";
    }
}

// 5. Verificar funciones específicas de GD
echo "<h3>Funciones GD</h3>";
$gd_functions = [
    'gd_info',
    'imagecreate',
    'imagecreatetruecolor',
    'imagejpeg',
    'imagepng',
    'imagegif'
];

foreach ($gd_functions as $func) {
    echo "{$func}: " . (function_exists($func) ? '✅ Existe' : '❌ No existe') . "<br>";
}

// 6. Listar TODAS las extensiones cargadas
echo "<h3>Extensiones Cargadas (ordenadas)</h3>";
$extensions = get_loaded_extensions();
sort($extensions);
echo "<div style='column-count: 3; font-size: 12px;'>";
foreach ($extensions as $ext) {
    echo $ext . "<br>";
}
echo "</div>";

// 7. Probar creación de imagen
echo "<h3>Prueba de Creación de Imagen</h3>";
if (function_exists('imagecreate')) {
    $im = @imagecreate(100, 100);
    if ($im) {
        echo "✅ Imagen creada exitosamente<br>";

        // Probar colores
        $background = imagecolorallocate($im, 255, 255, 255);
        $text_color = imagecolorallocate($im, 0, 0, 0);

        if ($background !== false && $text_color !== false) {
            echo "✅ Colores asignados correctamente<br>";
        }

        imagedestroy($im);
        echo "✅ Imagen liberada de memoria<br>";
    } else {
        echo "❌ No se pudo crear imagen<br>";
    }
} else {
    echo "❌ Función imagecreate no disponible<br>";
}
