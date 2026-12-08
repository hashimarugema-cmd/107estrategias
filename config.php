<?php
/* =====================================================================
   CONFIGURAÇÃO DA PÁGINA — edite só este arquivo
   ===================================================================== */
return [

  // ---- Datas da oferta ----
  'data_oferta'    => '08/12/2026',                 // "OFERTA ESPECIAL SOMENTE HOJE ..."
  'data_reajuste'  => '09/12/2026',                 // "A partir de ... o preço será ajustado"
  'fim_oferta_iso' => '2026-12-09T00:00:00-03:00',  // fim do contador (horário de Brasília)

  // ---- Visitante do BRASIL → checkout WIAPY ----
  'BR' => [
    'gateway'           => 'Wiapy',
    'checkout_basico'   => 'https://COLE-AQUI-O-LINK-WIAPY-DO-PLANO-BASICO',
    'checkout_completo' => 'https://COLE-AQUI-O-LINK-WIAPY-DO-PLANO-COMPLETO',
    'preco_basico'      => 'R$ 27,90',
    'preco_completo'    => 'R$ 37,90',
    'preco_de_completo' => 'R$ 163,50',
    'bonus_de'          => ['R$ 47,90', 'R$ 39,90', 'R$ 27,90', 'R$ 19,90'],
    'selo_pagamento'    => '🔒 Compra 100% segura · Pix, cartão ou boleto · Acesso imediato',
  ],

  // ---- Visitante de FORA do Brasil → checkout STRIPE ----
  // Use os "Payment Links" da Stripe (Dashboard > Payment Links).
  // Se o link da Stripe cobrar em dólar, troque os preços abaixo para "US$ ...".
  'INT' => [
    'gateway'           => 'Stripe',
    'checkout_basico'   => 'https://buy.stripe.com/COLE-AQUI-O-LINK-DO-PLANO-BASICO',
    'checkout_completo' => 'https://buy.stripe.com/COLE-AQUI-O-LINK-DO-PLANO-COMPLETO',
    'preco_basico'      => 'R$ 27,90',
    'preco_completo'    => 'R$ 37,90',
    'preco_de_completo' => 'R$ 163,50',
    'bonus_de'          => ['R$ 47,90', 'R$ 39,90', 'R$ 27,90', 'R$ 19,90'],
    'selo_pagamento'    => '🔒 Pagamento seguro via Stripe · Cartão internacional · Acesso imediato',
  ],

  // Região usada quando não der para identificar o país (IP local, API fora do ar etc.)
  'regiao_padrao' => 'BR',

  // Mostrar o link "Mora fora do Brasil? / Está no Brasil?" embaixo dos botões
  // (ajuda quem usa VPN ou foi identificado errado)
  'mostrar_troca_regiao' => true,

  // Repassar parâmetros de rastreamento (utm_*, src, sck, fbclid...) para o checkout
  'repassar_utm' => true,
];
