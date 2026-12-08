<?php
// Página de teste: mostra o IP e o país detectados. APAGUE depois de conferir.
require __DIR__ . '/geo.php';
header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store');
$ip = lp_ip_visitante();
$pais = lp_pais_por_ip($ip);
echo "IP detectado: $ip\n";
echo "País pela API: " . ($pais ?? 'não identificado') . "\n";
echo "Checkout que será usado: " . ($pais === null ? 'padrão do config.php' : ($pais === 'BR' ? 'Wiapy (Brasil)' : 'Stripe (exterior)')) . "\n";
echo "Cabeçalho CF-IPCountry: " . ($_SERVER['HTTP_CF_IPCOUNTRY'] ?? '(não existe)') . "\n";
