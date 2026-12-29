<?php
declare(strict_types=1);

/**
 * Entrada de checkout do catálogo Meta, exclusiva do curso Reggaeroots.
 * Nenhum pagamento ou evento de conversão é registrado nesta página.
 */
function rr_checkout_target(mixed $products, mixed $coupon = null): string
{
    // A oferta Hotmart representa uma matrícula. Não descartar outras
    // quantidades ou produtos silenciosamente.
    if ($products !== '1:1') {
        throw new InvalidArgumentException('Selecione uma unidade do curso Reggaeroots (ID 1).');
    }
    if ($coupon !== null && (!is_string($coupon) ||
        ($coupon !== '' && preg_match('/\A[A-Za-z0-9_-]{1,64}\z/D', $coupon) !== 1))) {
        throw new InvalidArgumentException('Cupom inválido.');
    }
    $query = [
        'off' => 'yd6e5mh0',
        'hotfeature' => '32',
        'sck' => 'meta_shops',
    ];
    if ($coupon !== null && $coupon !== '') {
        $query['offDiscount'] = $coupon;
    }
    return 'https://pay.hotmart.com/R100577930F?' .
        http_build_query($query, '', '&', PHP_QUERY_RFC3986);
}

function rr_checkout_page(string $message, bool $showLink = false): void
{
    header('Content-Type: text/html; charset=UTF-8');
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'HEAD') {
        return;
    }
    echo '<!doctype html><html lang="pt-BR"><head><meta charset="utf-8">' .
        '<meta name="viewport" content="width=device-width, initial-scale=1">' .
        '<title>Checkout | Reggaeroots</title>' .
        '<style>body{font:1rem/1.6 system-ui,sans-serif;background:#101b14;color:#fff;margin:0;padding:24px}main{max-width:580px;margin:10vh auto;padding:28px;border:1px solid #42664c;border-radius:16px;background:#18271e}h1{line-height:1.2}a{color:#b6f7bb}a.cta{display:inline-block;margin:14px 0;background:#c2f5c2;color:#142415;border-radius:8px;padding:12px 18px;font-weight:700;text-decoration:none}</style>' .
        '</head><body><main><h1>Checkout Reggaeroots</h1><p>' .
        htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
    if ($showLink) {
        echo '<p><a class="cta" href="?products=1%3A1">Continuar para o pagamento na Hotmart</a></p>';
    }
    echo '<p><a href="/">Voltar ao Reggaeroots</a></p></main></body></html>';
}

function rr_checkout_dispatch(): void
{
    header('Cache-Control: no-store');
    header('Referrer-Policy: no-referrer');
    header('X-Content-Type-Options: nosniff');
    header('X-Robots-Tag: noindex, nofollow');
    header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; base-uri 'none'; frame-ancestors 'none'");
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (!in_array($method, ['GET', 'HEAD'], true)) {
        http_response_code(405);
        header('Allow: GET, HEAD');
        rr_checkout_page('Método não permitido.');
        return;
    }
    if (!array_key_exists('products', $_GET)) {
        rr_checkout_page('Curso Sua música vale dinheiro. Confira o preço e as condições de compra no checkout oficial da Hotmart.', true);
        return;
    }
    try {
        $target = rr_checkout_target($_GET['products'], $_GET['coupon'] ?? null);
    } catch (InvalidArgumentException $e) {
        http_response_code(400);
        rr_checkout_page($e->getMessage());
        return;
    }
    // Host e oferta fixos: nenhuma URL de destino informada pelo visitante.
    header('Location: ' . $target, true, 302);
}

if (PHP_SAPI !== 'cli') {
    rr_checkout_dispatch();
}
