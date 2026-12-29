<?php
declare(strict_types=1);
require dirname(__DIR__) . '/checkout.php';

$target = 'https://pay.hotmart.com/R100577930F?off=yd6e5mh0&hotfeature=32&sck=meta_shops';
foreach ([null, ''] as $coupon) {
    if (rr_checkout_target('1:1', $coupon) !== $target) {
        throw new RuntimeException('Destino incorreto sem cupom');
    }
}
if (rr_checkout_target('1:1', 'CURSO_10') !== $target . '&offDiscount=CURSO_10') {
    throw new RuntimeException('Cupom incorreto');
}
foreach ([
    ['2:1', null], ['1:2', null], ['1:0', null], ['1:1,2:1', null],
    ['1:1,1:1', null], ['1:1', ['X']], [['1:1'], null],
    ['1:1', "A\r\nLocation: https://example.invalid"],
    ['1:1', 'a&foo=bar'], ['1:1', str_repeat('X', 65)],
    ['', null], ['1:1:1', null]
] as [$products, $coupon]) {
    try {
        rr_checkout_target($products, $coupon);
        throw new RuntimeException('Entrada inválida não foi rejeitada');
    } catch (InvalidArgumentException $expected) {
        // esperado
    }
}
echo "Testes do checkout concluídos. Nenhuma solicitação externa foi realizada.\n";
