<?php
/* =====================================================================
   Detecção de país pelo IP do visitante.
   Retorna 'BR' (Brasil) ou 'INT' (fora do Brasil).

   Ordem:
   1. ?pais=br / ?pais=int na URL (teste manual ou link de troca) → grava cookie
   2. Cookie salvo numa visita anterior (evita consultar a API toda hora)
   3. Cabeçalho de país do Cloudflare / CDN, se existir
   4. Consulta de IP: ipapi.co → ipwho.is → ip-api.com (o que responder primeiro)
   5. Se nada funcionar: região padrão do config.php
   ===================================================================== */

function lp_ip_visitante(): string {
    // Cloudflare (se o domínio estiver atrás dele) envia o IP real aqui
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_REAL_IP'] as $h) {
        if (!empty($_SERVER[$h]) && filter_var($_SERVER[$h], FILTER_VALIDATE_IP)) {
            return $_SERVER[$h];
        }
    }
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
        if (filter_var($ip, FILTER_VALIDATE_IP)) return $ip;
    }
    return $_SERVER['REMOTE_ADDR'] ?? '';
}

function lp_http_get(string $url): ?string {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_TIMEOUT        => 2,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (compatible; LandingGeo/1.0)',
        ]);
        $r = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ($r !== false && $code === 200) ? $r : null;
    }
    $ctx = stream_context_create(['http' => ['timeout' => 2, 'header' => "User-Agent: LandingGeo/1.0\r\n"]]);
    $r = @file_get_contents($url, false, $ctx);
    return $r === false ? null : $r;
}

/** Descobre o código do país (ex.: "BR", "US", "PT") ou null se não conseguir. */
function lp_pais_por_ip(string $ip): ?string {
    if ($ip === '' || !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
        return null; // IP local/privado (ex.: testando no próprio computador)
    }
    $ipq = rawurlencode($ip);

    // 1) ipapi.co — responde só o código do país em texto
    $r = lp_http_get("https://ipapi.co/{$ipq}/country/");
    if ($r && preg_match('/^[A-Z]{2}$/', trim($r))) return trim($r);

    // 2) ipwho.is
    $r = lp_http_get("https://ipwho.is/{$ipq}?fields=success,country_code");
    if ($r && ($j = json_decode($r, true)) && !empty($j['success']) && !empty($j['country_code'])) {
        return strtoupper($j['country_code']);
    }

    // 3) ip-api.com (plano grátis só aceita http)
    $r = lp_http_get("http://ip-api.com/json/{$ipq}?fields=status,countryCode");
    if ($r && ($j = json_decode($r, true)) && ($j['status'] ?? '') === 'success') {
        return strtoupper($j['countryCode']);
    }
    return null;
}

function lp_detectar_regiao(array $cfg): string {
    $cookie = 'lp_regiao';
    $validas = ['BR', 'INT'];

    // 1) Forçado pela URL: ?pais=br ou ?pais=int
    if (isset($_GET['pais'])) {
        $p = strtoupper(trim($_GET['pais']));
        $reg = ($p === 'BR') ? 'BR' : 'INT';
        setcookie($cookie, $reg, ['expires' => time() + 30 * 86400, 'path' => '/', 'samesite' => 'Lax']);
        return $reg;
    }

    // 2) Cookie de visita anterior
    if (!empty($_COOKIE[$cookie]) && in_array($_COOKIE[$cookie], $validas, true)) {
        return $_COOKIE[$cookie];
    }

    // 3) Cabeçalho de país da CDN (Cloudflare etc.)
    $pais = null;
    foreach (['HTTP_CF_IPCOUNTRY', 'HTTP_X_COUNTRY_CODE', 'GEOIP_COUNTRY_CODE'] as $h) {
        if (!empty($_SERVER[$h]) && preg_match('/^[A-Z]{2}$/i', $_SERVER[$h]) && strtoupper($_SERVER[$h]) !== 'XX') {
            $pais = strtoupper($_SERVER[$h]);
            break;
        }
    }

    // 4) Consulta pelo IP
    if ($pais === null) {
        $pais = lp_pais_por_ip(lp_ip_visitante());
    }

    if ($pais === null) {
        return $cfg['regiao_padrao'] ?? 'BR'; // não grava cookie: tenta de novo na próxima visita
    }

    $reg = ($pais === 'BR') ? 'BR' : 'INT';
    setcookie($cookie, $reg, ['expires' => time() + 7 * 86400, 'path' => '/', 'samesite' => 'Lax']);
    return $reg;
}

/** Acrescenta utm_* e afins da URL atual ao link do checkout. */
function lp_link_checkout(string $url, bool $repassar): string {
    if (!$repassar || empty($_GET)) return $url;
    $permitidos = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'src', 'sck', 'fbclid', 'gclid', 'xcod'];
    $extra = array_intersect_key($_GET, array_flip($permitidos));
    $extra = array_filter($extra, 'is_string');
    if (!$extra) return $url;
    return $url . (strpos($url, '?') === false ? '?' : '&') . http_build_query($extra);
}
