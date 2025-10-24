<!DOCTYPE html>
<html>
<head>
    <title>Apache + PHP + SSL</title>
    <style>
        .success { color: green; }
        .warning { color: orange; }
        .info { background: #f0f0f0; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>¡Funciona! Apache con PHP y HTTPS</h1>
    
    <div class="info">
        <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
        <p><strong>Server Software:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?></p>
        <p><strong>Protocolo:</strong> <?php echo $_SERVER['SERVER_PROTOCOL']; ?></p>
        <p><strong>HTTPS:</strong> <?php echo isset($_SERVER['HTTPS']) ? '<span class="success">SÍ</span>' : '<span class="warning">NO</span>'; ?></p>
        
        <?php
        if(isset($_SERVER['HTTPS'])) {
            echo "<p class='success'><strong>✓ Conexión segura HTTPS activa</strong></p>";
        } else {
            echo "<p class='warning'><strong>✗ Conexión NO segura</strong></p>";
        }
        ?>
    </div>
    
    <h2>Información del SSL:</h2>
    <div class="info">
        <pre>
<?php
// Información SSL disponible
$ssl_vars = [
    'SSL_PROTOCOL' => 'Protocolo SSL',
    'SSL_CIPHER' => 'Cifrado SSL', 
    'SSL_CIPHER_USEKEYSIZE' => 'Tamaño clave SSL',
    'SSL_CIPHER_ALGKEYSIZE' => 'Tamaño algoritmo clave',
    'SSL_VERSION_INTERFACE' => 'Interfaz SSL',
    'SSL_VERSION_LIBRARY' => 'Librería SSL'
];

foreach ($ssl_vars as $var => $desc) {
    if(isset($_SERVER[$var])) {
        echo "$desc: " . $_SERVER[$var] . "\n";
    } else {
        echo "$desc: <span class='warning'>No disponible</span>\n";
    }
}

// Información alternativa
echo "\n--- Información alternativa ---\n";
echo "SERVER_PORT: " . ($_SERVER['SERVER_PORT'] ?? 'No disponible') . "\n";
echo "REQUEST_SCHEME: " . ($_SERVER['REQUEST_SCHEME'] ?? 'No disponible') . "\n";

// Verificar conexión SSL mediante OpenSSL
if (function_exists('openssl_get_cipher_methods')) {
    echo "\n--- Cifrados SSL disponibles ---\n";
    $ciphers = openssl_get_cipher_methods(true);
    echo "Total cifrados disponibles: " . count($ciphers) . "\n";
}
?>
        </pre>
    </div>

    <h2>Todas las variables de servidor relacionadas con SSL:</h2>
    <div class="info">
        <pre>
<?php
// Mostrar todas las variables que contengan 'SSL'
foreach ($_SERVER as $key => $value) {
    if (stripos($key, 'SSL') !== false || stripos($key, 'HTTPS') !== false) {
        echo "$key: $value\n";
    }
}

// Si no hay variables SSL, mostrar mensaje
$has_ssl_vars = false;
foreach ($_SERVER as $key => $value) {
    if (stripos($key, 'SSL') !== false) {
        $has_ssl_vars = true;
        break;
    }
}

if (!$has_ssl_vars) {
    echo "\n<span class='warning'>No se detectaron variables SSL específicas.</span>\n";
    echo "Esto es normal en algunas configuraciones de Apache + PHP.\n";
    echo "El certificado SSL está funcionando (ver HTTPS: SÍ arriba).\n";
}
?>
        </pre>
    </div>

    <h2>Verificación del certificado:</h2>
    <div class="info">
        <?php
        // Intentar verificar el certificado
        $cert_file = '/etc/apache2/ssl/server.crt';
        if (file_exists($cert_file)) {
            echo "<p class='success'>✓ Certificado encontrado en: $cert_file</p>";
            
            // Mostrar información del certificado
            $cert_info = openssl_x509_parse(file_get_contents($cert_file));
            if ($cert_info) {
                echo "<pre>";
                echo "Sujeto: " . $cert_info['name'] . "\n";
                echo "Válido desde: " . date('Y-m-d', $cert_info['validFrom_time_t']) . "\n";
                echo "Válido hasta: " . date('Y-m-d', $cert_info['validTo_time_t']) . "\n";
                echo "Emisor: " . $cert_info['issuer']['CN'] . "\n";
                echo "</pre>";
            }
        } else {
            echo "<p class='warning'>✗ No se pudo encontrar el certificado</p>";
        }
        ?>
    </div>
</body>
</html>