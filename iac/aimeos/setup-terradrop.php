<?php

/**
 * Configura e povoa o ambiente Aimeos com a identidade e o catálogo real do TerraDrop
 * (Laboratório de Cartografia e Ensino de Geografia — Campus Prof. Alberto Carvalho).
 *
 * Execução idempotente via CLI: php setup-terradrop.php
 */

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "[TerraDrop Setup] Iniciando personalização do portal...\n";

// -----------------------------------------------------------------------------
// 1. Garante moeda BRL e idioma Português (pt) ativos como padrão
// -----------------------------------------------------------------------------
DB::table('mshop_locale_currency')->where('id', 'BRL')->update(['status' => 1]);
DB::table('mshop_locale_language')->where('id', 'pt')->update(['status' => 1]);

// Atualiza site "default" para TerraDrop com tema institucional
DB::table('mshop_locale_site')->where('code', 'default')->update([
    'label' => 'TerraDrop',
    'icon'  => 'terradrop/icon.svg',
    'logo'  => json_encode(['1' => 'terradrop/logo.svg']),
    'config' => json_encode([
        'theme' => [
            'default' => [
                '--ai-bg' => '#ffffff',
                '--ai-bg-alt' => '#f7f5ef',
                '--ai-primary' => '#0f2537',
                '--ai-primary-alt' => '#1f6f5b',
                '--ai-secondary' => '#3a5164',
                '--ai-success' => '#1f6f5b',
                '--ai-radius' => '10px',
            ],
        ],
    ]),
]);

// Define pt + BRL como única localidade ativa padrão (ocultando EN/USD e DE/EUR)
$siteRowId = DB::table('mshop_locale_site')->where('code', 'default')->value('id') ?? 1;
DB::table('mshop_locale')->where('siteid', '1.')->delete();
DB::table('mshop_locale')->insert([
    'site_id'    => $siteRowId,
    'siteid'     => '1.',
    'langid'     => 'pt',
    'currencyid' => 'BRL',
    'pos'        => 0,
    'status'     => 1,
    'mtime'      => now(),
    'ctime'      => now(),
    'editor'     => 'terradrop-setup',
]);

// -----------------------------------------------------------------------------
// 2. Cria assets visuais SVG do TerraDrop e arquivos reais de download
// -----------------------------------------------------------------------------
$mediaRelDir = 'terradrop';
$mediaDir = public_path('aimeos/' . $mediaRelDir);
$secureDir = storage_path('secure/terradrop');

foreach ([$mediaDir, $secureDir] as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
}

file_put_contents($mediaDir . '/icon.svg', <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="64" height="64">
  <rect width="64" height="64" rx="14" fill="#0f2537"/>
  <path d="M14 44C21 31 28 36 34 25C39 16 45 18 50 14" stroke="#58c4a6" stroke-width="4.5" stroke-linecap="round" fill="none"/>
  <circle cx="22" cy="22" r="4.5" fill="#e6b85c"/>
  <path d="M14 50H50" stroke="#ffffff" stroke-opacity="0.4" stroke-width="3" stroke-linecap="round"/>
</svg>
SVG
);

file_put_contents($mediaDir . '/logo.svg', <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 52" width="240" height="52">
  <rect x="4" y="6" width="40" height="40" rx="10" fill="#1f6f5b"/>
  <path d="M12 34C17 25 22 28 26 21C29 15 33 17 36 14" stroke="#ffffff" stroke-width="3" stroke-linecap="round" fill="none"/>
  <circle cx="17" cy="19" r="3" fill="#e6b85c"/>
  <text x="54" y="34" font-family="Segoe UI, Roboto, Arial, sans-serif" font-size="24" font-weight="800" fill="#ffffff">TerraDrop</text>
</svg>
SVG
);

$cardSvgs = [
    'cart-dig-001.svg' => ['#0f2537', '#1f6f5b', 'CARTA TOPOGRAFICA', 'Campus Prof. Alberto Carvalho', 'GeoTIFF / PDF 300 DPI · 1:10.000',
        '<path d="M40 220 Q130 150 220 200 T360 170" stroke="#58c4a6" stroke-width="3" fill="none"/><path d="M40 250 Q140 190 230 230 T360 205" stroke="#7ee2c6" stroke-width="2" fill="none"/><path d="M60 185 Q150 120 240 165 T350 135" stroke="#e6b85c" stroke-width="2.5" fill="none"/><circle cx="200" cy="175" r="9" fill="#e6b85c"/>'],
    'cart-dig-002.svg' => ['#12344d', '#24826b', 'BASE VETORIAL GIS', 'Hidrografia e Rodovias de Sergipe', 'GeoJSON + GeoPackage · SIRGAS 2000',
        '<path d="M50 140 C120 170 160 220 230 190 C290 165 320 210 355 245" stroke="#63d2ff" stroke-width="4" fill="none"/><path d="M120 120 L185 265 M70 225 L340 150" stroke="#e6b85c" stroke-width="2.5" stroke-dasharray="7 5" fill="none"/><circle cx="152" cy="192" r="5" fill="#ffffff"/>'],
    'cart-dig-003.svg' => ['#1a2e40', '#c88d2c', 'MODELO 3D TATIL (.STL)', 'Relevo da Serra de Itabaiana', 'Malha 3D pronta para Fatiamento',
        '<polygon points="70,245 145,155 210,195 275,130 340,245" fill="rgba(230,184,92,0.28)" stroke="#e6b85c" stroke-width="3"/><line x1="70" y1="245" x2="340" y2="245" stroke="#7ee2c6" stroke-width="2"/><path d="M110 215 L155 180 L205 210 L265 160 L310 215" stroke="#ffffff" stroke-opacity="0.6" stroke-width="1.5" fill="none"/>'],
    'cart-dig-004.svg' => ['#0c2f3f', '#2c6b74', 'ORTOMOSAICO AEREO', 'Agreste Sergipano (Alta Resolucao)', 'GeoTIFF Multibanda · 15 cm/pixel',
        '<rect x="75" y="120" width="250" height="130" rx="8" fill="rgba(126,226,198,0.12)" stroke="#58c4a6" stroke-width="2"/><path d="M75 185 H325 M200 120 V250" stroke="#ffffff" stroke-opacity="0.35" stroke-width="1.5"/><circle cx="245" cy="160" r="18" fill="rgba(230,184,92,0.35)" stroke="#e6b85c" stroke-width="2"/>'],
    'cart-dig-005.svg' => ['#1c3c52', '#1f6f5b', 'ATLAS ESCOLAR DIGITAL', 'Sergipe Didatico (PDF + QGIS)', 'Pacote com 18 Mapas Tematicos',
        '<rect x="95" y="125" width="95" height="120" rx="6" fill="rgba(255,255,255,0.14)" stroke="#7ee2c6" stroke-width="2"/><rect x="210" y="125" width="95" height="120" rx="6" fill="rgba(255,255,255,0.14)" stroke="#e6b85c" stroke-width="2"/><path d="M115 165 H170 M115 190 H160 M230 165 H285 M230 190 H275" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>'],
    'cart-dig-006.svg' => ['#19283b', '#316879', 'MODELO DE ELEVACAO', 'Bacia do Rio Sergipe (MDE/SRTM)', 'Raster GeoTIFF + Arquivo .STL',
        '<path d="M50 230 C105 170 155 215 215 150 C265 100 310 175 355 135" stroke="#7ee2c6" stroke-width="3.5" fill="none"/><path d="M50 245 C115 205 165 235 225 185 C275 145 315 200 355 175" stroke="#e6b85c" stroke-width="2" fill="none"/>'],
    'cart-fis-001.svg' => ['#155343', '#0f2537', 'PLOTAGEM GRANDE FORMATO', 'Impressao de Mapas A0 / A1', 'Retirada presencial no Laboratorio',
        '<rect x="95" y="125" width="210" height="125" rx="6" fill="rgba(255,255,255,0.1)" stroke="#7ee2c6" stroke-width="2.5"/><path d="M115 215 C160 160 215 205 280 155" stroke="#e6b85c" stroke-width="3" fill="none"/><line x1="115" y1="145" x2="185" y2="145" stroke="#ffffff" stroke-width="3"/>'],
    'cart-fis-002.svg' => ['#1f6f5b', '#173a4f', 'IMPRESSORA 3D (PLA)', 'Mapa Tatil em Alto Relevo', 'Educacao Inclusiva e Cartografia Tatil',
        '<rect x="90" y="135" width="220" height="115" rx="8" fill="rgba(255,255,255,0.12)" stroke="#e6b85c" stroke-width="2.5"/><path d="M115 225 L165 170 L215 195 L260 155 L290 225 Z" fill="#e6b85c" fill-opacity="0.75"/>'],
    'cart-fis-003.svg' => ['#274659', '#1f6f5b', 'IMPRESSORA BRAILLE', 'Mapa Escolar com Legenda Tatil', 'Formato A3 · Papel 180g em Relevo',
        '<rect x="95" y="125" width="210" height="125" rx="6" fill="rgba(255,255,255,0.1)" stroke="#ffffff" stroke-opacity="0.5" stroke-width="2"/><circle cx="140" cy="165" r="5" fill="#e6b85c"/><circle cx="160" cy="165" r="5" fill="#e6b85c"/><circle cx="140" cy="185" r="5" fill="#e6b85c"/><circle cx="160" cy="205" r="5" fill="#e6b85c"/><circle cx="210" cy="165" r="5" fill="#7ee2c6"/><circle cx="230" cy="185" r="5" fill="#7ee2c6"/><circle cx="210" cy="205" r="5" fill="#7ee2c6"/>'],
    'cart-fis-004.svg' => ['#0f2537', '#8f5f12', 'MAQUETE MODULAR 3D', 'Conjunto 4 Placas Encaixaveis', 'Impressao 3D em PLA Multicolorido',
        '<rect x="90" y="130" width="102" height="54" rx="5" fill="rgba(230,184,92,0.3)" stroke="#e6b85c" stroke-width="2"/><rect x="208" y="130" width="102" height="54" rx="5" fill="rgba(126,226,198,0.25)" stroke="#7ee2c6" stroke-width="2"/><rect x="90" y="196" width="102" height="54" rx="5" fill="rgba(126,226,198,0.25)" stroke="#7ee2c6" stroke-width="2"/><rect x="208" y="196" width="102" height="54" rx="5" fill="rgba(230,184,92,0.3)" stroke="#e6b85c" stroke-width="2"/>'],
    'cart-fis-005.svg' => ['#1a434e', '#0f2537', 'PLOTAGEM EM LONA A0', 'Carta Geologica de Campo', 'Lona Vinilica Impermeavel c/ Ilhos',
        '<rect x="85" y="125" width="230" height="125" rx="6" fill="rgba(255,255,255,0.08)" stroke="#7ee2c6" stroke-width="2.5"/><path d="M105 225 Q175 155 295 190" stroke="#e6b85c" stroke-width="3" fill="none"/><circle cx="96" cy="136" r="4" fill="#ffffff"/><circle cx="304" cy="136" r="4" fill="#ffffff"/><circle cx="96" cy="239" r="4" fill="#ffffff"/><circle cx="304" cy="239" r="4" fill="#ffffff"/>'],
    'cart-fis-006.svg' => ['#155343', '#2c4c63', 'KIT PEDAGOGICO INCLUSIVO', 'Mapa Braille A3 + Relevo 3D', 'Combo Escolar Completo',
        '<rect x="85" y="135" width="105" height="110" rx="6" fill="rgba(255,255,255,0.12)" stroke="#7ee2c6" stroke-width="2"/><circle cx="120" cy="170" r="4.5" fill="#e6b85c"/><circle cx="140" cy="170" r="4.5" fill="#e6b85c"/><circle cx="120" cy="195" r="4.5" fill="#e6b85c"/><polygon points="210,245 245,165 280,195 315,150 330,245" fill="rgba(230,184,92,0.45)" stroke="#e6b85c" stroke-width="2"/>'],
];

foreach ($cardSvgs as $file => [$c1, $c2, $tag, $title, $sub, $shapes]) {
    $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300" width="400" height="300">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$c1}"/>
      <stop offset="100%" stop-color="{$c2}"/>
    </linearGradient>
  </defs>
  <rect width="400" height="300" fill="url(#g)"/>
  <g opacity="0.22" stroke="#ffffff" stroke-width="0.7">
    <line x1="0" y1="60" x2="400" y2="60"/><line x1="0" y1="120" x2="400" y2="120"/>
    <line x1="0" y1="180" x2="400" y2="180"/><line x1="0" y1="240" x2="400" y2="240"/>
    <line x1="80" y1="0" x2="80" y2="300"/><line x1="160" y1="0" x2="160" y2="300"/>
    <line x1="240" y1="0" x2="240" y2="300"/><line x1="320" y1="0" x2="320" y2="300"/>
  </g>
  {$shapes}
  <rect x="24" y="22" width="205" height="26" rx="13" fill="rgba(255,255,255,0.16)"/>
  <text x="36" y="39" font-family="Segoe UI, Arial, sans-serif" font-size="11.5" font-weight="700" fill="#7ee2c6">{$tag}</text>
  <text x="24" y="76" font-family="Segoe UI, Arial, sans-serif" font-size="18" font-weight="800" fill="#ffffff">{$title}</text>
  <text x="24" y="278" font-family="Segoe UI, Arial, sans-serif" font-size="12" fill="#dbe7ee">{$sub}</text>
</svg>
SVG;
    file_put_contents($mediaDir . '/' . $file, $svg);
}

// Arquivos reais de demonstração para download seguro (6 itens digitais)
file_put_contents($secureDir . '/carta-topografica-campus-itabaiana.svg', file_get_contents($mediaDir . '/cart-dig-001.svg'));
file_put_contents($secureDir . '/base-hidrografia-sergipe.geojson', json_encode([
    'type' => 'FeatureCollection',
    'name' => 'TerraDrop_Hidrografia_Sergipe_Demo',
    'crs' => ['type' => 'name', 'properties' => ['name' => 'EPSG:4674']],
    'features' => [
        [
            'type' => 'Feature',
            'properties' => ['nome' => 'Campus Prof. Alberto Carvalho (Itabaiana)', 'laboratorio' => 'Cartografia e Ensino de Geografia'],
            'geometry' => ['type' => 'Point', 'coordinates' => [-37.4295, -10.6852]],
        ],
        [
            'type' => 'Feature',
            'properties' => ['nome' => 'Serra de Itabaiana (Referencia Relevo)', 'escala' => '1:25000'],
            'geometry' => ['type' => 'LineString', 'coordinates' => [[-37.35, -10.75], [-37.34, -10.73], [-37.33, -10.71]]],
        ],
    ],
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

$sampleStl = <<<'STL'
solid terradrop_relevo_demo
  facet normal 0 0 1
    outer loop
      vertex 0 0 0
      vertex 100 0 0
      vertex 50 50 18
    endloop
  endfacet
  facet normal 0 0 1
    outer loop
      vertex 100 0 0
      vertex 100 100 0
      vertex 50 50 18
    endloop
  endfacet
endsolid terradrop_relevo_demo
STL;
file_put_contents($secureDir . '/relevo-serra-itabaiana-tatil.stl', $sampleStl);
file_put_contents($secureDir . '/ortomosaico-agreste-sergipano-meta.geojson', json_encode([
    'type' => 'FeatureCollection',
    'name' => 'Ortomosaico_Agreste_Sergipe_Recorte',
    'crs' => ['type' => 'name', 'properties' => ['name' => 'EPSG:31984']],
    'features' => [['type' => 'Feature', 'properties' => ['resolucao_cm' => 15, 'sensor' => 'VANT RGB'], 'geometry' => ['type' => 'Point', 'coordinates' => [-37.425, -10.685]]]],
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
file_put_contents($secureDir . '/atlas-escolar-sergipe-demo.svg', file_get_contents($mediaDir . '/cart-dig-005.svg'));
file_put_contents($secureDir . '/mde-bacia-rio-sergipe.stl', $sampleStl);

// -----------------------------------------------------------------------------
// 3. Cria contexto Aimeos autenticado no site default (pt / BRL)
// -----------------------------------------------------------------------------
$app->make('aimeos')->get();
$context = $app->make('aimeos.context')->get(false);
$localeManager = \Aimeos\MShop::create($context, 'locale');
$context->setLocale($localeManager->bootstrap('default', 'pt', 'BRL', false));
$context->setEditor('terradrop-setup');

// -----------------------------------------------------------------------------
// 4. Desativa fornecedores demo de roupas e cria núcleos do laboratório
// -----------------------------------------------------------------------------
$supManager = \Aimeos\MShop::create($context, 'supplier');
foreach (DB::table('mshop_supplier')->where('code', 'like', 'demo-%')->pluck('id') as $oldSupId) {
    try {
        $s = $supManager->get((string) $oldSupId);
        $s->setStatus(0);
        $supManager->save($s);
    } catch (\Throwable $e) {
    }
}

$ensureSupplier = function (string $code, string $label) use ($supManager) {
    $existing = DB::table('mshop_supplier')->where('code', $code)->first();
    if ($existing) {
        $s = $supManager->get((string) $existing->id);
        $s->setLabel($label)->setStatus(1);
        return $supManager->save($s);
    }
    $s = $supManager->create()->setCode($code)->setLabel($label)->setStatus(1);
    return $supManager->save($s);
};

$supGis   = $ensureSupplier('nucleo-gis', 'Nucleo de Geoprocessamento (QGIS/ArcGIS)');
$supTatil = $ensureSupplier('cartografia-tatil', 'Setor de Cartografia Tatil e Braille');
$supTopo  = $ensureSupplier('acervo-topografico', 'Acervo Topografico e Sensoriamento');

// -----------------------------------------------------------------------------
// 5. Desativa categorias antigas de roupas e cria categorias TerraDrop
// -----------------------------------------------------------------------------
$catManager = \Aimeos\MShop::create($context, 'catalog');

foreach (DB::table('mshop_catalog')->where('code', 'like', 'demo-%')->pluck('id') as $oldCatId) {
    try {
        $item = $catManager->get((string) $oldCatId);
        $item->setStatus(0);
        $catManager->save($item);
    } catch (\Throwable $e) {
    }
}

$root = $catManager->getTree(null, [], \Aimeos\MW\Tree\Manager\Base::LEVEL_ONE);

$ensureCategory = function (string $code, string $label, string $desc) use ($catManager, $root) {
    $existing = DB::table('mshop_catalog')->where('code', $code)->first();
    if ($existing) {
        $cat = $catManager->get((string) $existing->id, ['text']);
        $cat->setLabel($label)->setStatus(1);
        return $catManager->save($cat);
    }
    $cat = $catManager->create()->setCode($code)->setLabel($label)->setStatus(1);
    $txtManager = \Aimeos\MShop::create($catManager->context(), 'text');
    $t = $txtManager->create()->setType('short')->setDomain('catalog')->setLanguageId('pt')->setLabel($label)->setContent($desc)->setStatus(1);
    $cat->addListItem('text', $catManager->createListItem()->setType('default'), $t);
    return $catManager->insert($cat, $root->getId());
};

$catDigital = $ensureCategory('acervo-digital', 'Acervo Digital (Download)', 'Mapas em alta resolucao, cartas geograficas, bases vetoriais GIS e arquivos .STL para impressao 3D.');
$catFisico  = $ensureCategory('solicitacoes-fisicas', 'Solicitacoes Fisicas (Plotter e Tatil)', 'Pedidos sob encomenda de plotagem em grande formato e fabricacao tatil em impressora 3D e Braille.');

echo "[TerraDrop Setup] Categorias criadas: Digital={$catDigital->getId()}, Fisico={$catFisico->getId()}\n";

// -----------------------------------------------------------------------------
// 6. Desativa produtos de roupas antigos e cria/atualiza 12 itens de Cartografia
// -----------------------------------------------------------------------------
$prodManager = \Aimeos\MShop::create($context, 'product');

foreach (DB::table('mshop_product')->where('code', 'like', 'demo-%')->pluck('id') as $oldProdId) {
    try {
        $p = $prodManager->get((string) $oldProdId);
        $p->setStatus(0);
        $prodManager->save($p);
    } catch (\Throwable $e) {
    }
}

$disabledIds = DB::table('mshop_product')->where('status', 0)->pluck('id');
if ($disabledIds->isNotEmpty()) {
    DB::table('mshop_index_catalog')->whereIn('prodid', $disabledIds)->delete();
    DB::table('mshop_index_supplier')->whereIn('prodid', $disabledIds)->delete();
    DB::table('mshop_index_price')->whereIn('prodid', $disabledIds)->delete();
}

$attrManager  = \Aimeos\MShop::create($context, 'attribute');
$mediaManager = \Aimeos\MShop::create($context, 'media');
$priceManager = \Aimeos\MShop::create($context, 'price');
$textManager  = \Aimeos\MShop::create($context, 'text');
$stockManager = \Aimeos\MShop::create($context, 'stock');

$catalogItems = [
    // --- Acervo Digital (6 itens) ---
    [
        'code' => 'CART-DIG-001',
        'label' => 'Carta Topografica - Campus Prof. Alberto Carvalho e Entorno',
        'cat' => $catDigital,
        'sup' => $supTopo,
        'price' => '0.00',
        'price_label' => 'Acesso Aberto Academico',
        'img' => 'terradrop/cart-dig-001.svg',
        'short' => 'Carta topografica digital georreferenciada (300 DPI, escala 1:10.000) para QGIS, ArcGIS e aulas praticas.',
        'long' => 'Carta topografica oficial do entorno do Campus Professor Alberto Carvalho (Itabaiana/SE). Inclui curvas de nivel, limites do bloco departamental e malha viaria para uso didatico e pesquisa.',
        'download' => ['path' => 'terradrop/carta-topografica-campus-itabaiana.svg', 'label' => 'carta-topografica-campus-itabaiana.svg'],
    ],
    [
        'code' => 'CART-DIG-002',
        'label' => 'Base Vetorial Hidrografica e Rodoviaria de Sergipe (QGIS)',
        'cat' => $catDigital,
        'sup' => $supGis,
        'price' => '0.00',
        'price_label' => 'Acesso Aberto Academico',
        'img' => 'terradrop/cart-dig-002.svg',
        'short' => 'Camadas vetoriais padronizadas em GeoJSON/GeoPackage (SIRGAS 2000) prontas para geoprocessamento.',
        'long' => 'Conjunto de camadas geoespaciais vetoriais para analise espacial no QGIS e ArcGIS, com rios principais, bacias e pontos de referencia do Campus Professor Alberto Carvalho.',
        'download' => ['path' => 'terradrop/base-hidrografia-sergipe.geojson', 'label' => 'base-hidrografia-sergipe.geojson'],
    ],
    [
        'code' => 'CART-DIG-003',
        'label' => 'Modelo 3D Tatil do Relevo da Serra de Itabaiana (.STL)',
        'cat' => $catDigital,
        'sup' => $supTatil,
        'price' => '0.00',
        'price_label' => 'Acesso Aberto Academico',
        'img' => 'terradrop/cart-dig-003.svg',
        'short' => 'Arquivo 3D (.STL) de elevacao digital pronto para fatiamento e impressao tatil em PLA.',
        'long' => 'Modelo tridimensional de relevo desenvolvido para o projeto de Cartografia Tatil e Escolar, permitindo fabricacao de maquetes geograficas acessiveis.',
        'download' => ['path' => 'terradrop/relevo-serra-itabaiana-tatil.stl', 'label' => 'relevo-serra-itabaiana-tatil.stl'],
    ],
    [
        'code' => 'CART-DIG-004',
        'label' => 'Ortomosaico Aereo de Alta Resolucao - Agreste Sergipano',
        'cat' => $catDigital,
        'sup' => $supTopo,
        'price' => '35.00',
        'price_label' => 'Taxa de Processamento / Convenio',
        'img' => 'terradrop/cart-dig-004.svg',
        'short' => 'Recorte aerofotogrametrico multibanda (15 cm/pixel) para analise de uso e ocupacao do solo no QGIS.',
        'long' => 'Ortomosaico georreferenciado obtido por levantamento aereo para projetos de extensao, consultorias e pesquisas avancadas de geoprocessamento.',
        'download' => ['path' => 'terradrop/ortomosaico-agreste-sergipano-meta.geojson', 'label' => 'ortomosaico-agreste-sergipano-meta.geojson'],
    ],
    [
        'code' => 'CART-DIG-005',
        'label' => 'Atlas Escolar Digital de Sergipe (Pacote PDF + Camadas QGIS)',
        'cat' => $catDigital,
        'sup' => $supGis,
        'price' => '15.00',
        'price_label' => 'Kit Didatico Completo',
        'img' => 'terradrop/cart-dig-005.svg',
        'short' => 'Colecao com 18 mapas tematicos escolares (clima, vegetacao, relevo, municipios) prontos para aula.',
        'long' => 'Material organizado para professores da Educacao Basica e estagiarios de licenciatura em Geografia, contendo pranchas em alta definicao e projetos editaveis no QGIS.',
        'download' => ['path' => 'terradrop/atlas-escolar-sergipe-demo.svg', 'label' => 'atlas-escolar-sergipe-demo.svg'],
    ],
    [
        'code' => 'CART-DIG-006',
        'label' => 'Modelo Digital de Elevacao (MDE) Bacia do Rio Sergipe',
        'cat' => $catDigital,
        'sup' => $supTopo,
        'price' => '25.00',
        'price_label' => 'Conjunto Geoespacial',
        'img' => 'terradrop/cart-dig-006.svg',
        'short' => 'Grade altimetrica tratada com curvas de nivel suavizadas e malha .STL para estudos hidrologicos.',
        'long' => 'Modelo Digital de Elevacao corrigido hidrologicamente para delimitacao de bacias, declividade e geracao de maquetes fisicas.',
        'download' => ['path' => 'terradrop/mde-bacia-rio-sergipe.stl', 'label' => 'mde-bacia-rio-sergipe.stl'],
    ],

    // --- Solicitações Físicas sob Encomenda (6 itens) ---
    [
        'code' => 'CART-FIS-001',
        'label' => 'Impressao de Mapa Tematico em Grande Formato (Plotter A0/A1)',
        'cat' => $catFisico,
        'sup' => $supGis,
        'price' => '55.00',
        'price_label' => 'Custo de Papel e Tinta Plotter',
        'img' => 'terradrop/cart-fis-001.svg',
        'short' => 'Plotagem de alta definicao (A0 ou A1) em papel couche ou fosco com retirada presencial no laboratorio.',
        'long' => 'Servico sob encomenda para professores, pesquisadores e disciplinas de Geografia. Informe formato (A0/A1), escala e nome da disciplina nas observacoes do pedido.',
        'download' => null,
    ],
    [
        'code' => 'CART-FIS-002',
        'label' => 'Fabricacao de Mapa Tatil em Relevo (Impressora 3D PLA)',
        'cat' => $catFisico,
        'sup' => $supTatil,
        'price' => '68.00',
        'price_label' => 'Insumo Filamento PLA + Maquina',
        'img' => 'terradrop/cart-fis-002.svg',
        'short' => 'Encomenda de peca cartografica tatil em relevo 3D (20x20 cm) para ensino inclusivo e extensao.',
        'long' => 'Producao sob demanda na impressora 3D do laboratorio em filamento PLA de alto contraste tatil. Acompanhe o andamento pelo portal ate a liberacao para retirada.',
        'download' => null,
    ],
    [
        'code' => 'CART-FIS-003',
        'label' => 'Mapa Escolar com Legenda em Braille e Relevo (Formato A3)',
        'cat' => $catFisico,
        'sup' => $supTatil,
        'price' => '28.00',
        'price_label' => 'Custo de Papel 180g / Relevo',
        'img' => 'terradrop/cart-fis-003.svg',
        'short' => 'Impressao sob encomenda em impressora Braille/relevo voltada a escolas parceiras e acessibilidade.',
        'long' => 'Material didatico acessivel impresso em papel 180g com gravacao em Braille e texturas tateis para ensino inclusivo de Geografia.',
        'download' => null,
    ],
    [
        'code' => 'CART-FIS-004',
        'label' => 'Maquete Topografica Modular em 3D (4 Placas Encaixaveis)',
        'cat' => $catFisico,
        'sup' => $supTatil,
        'price' => '120.00',
        'price_label' => 'Conjunto Didatico Completo',
        'img' => 'terradrop/cart-fis-004.svg',
        'short' => 'Conjunto de 4 blocos topograficos em PLA para demonstracao de bacias, serras e curvas de nivel.',
        'long' => 'Maquete modular em grande escala produzida na impressora 3D do laboratorio para uso em bancadas de ensino e feiras cientificas.',
        'download' => null,
    ],
    [
        'code' => 'CART-FIS-005',
        'label' => 'Plotagem de Carta Geologica em Lona Vinilica (Formato A0)',
        'cat' => $catFisico,
        'sup' => $supTopo,
        'price' => '85.00',
        'price_label' => 'Lona Impermeavel + Acabamento',
        'img' => 'terradrop/cart-fis-005.svg',
        'short' => 'Impressao resistente a agua e dobra com ilhos para aulas de campo e exposicoes.',
        'long' => 'Ideal para atividades externas em campo e exposicoes didaticas, produzida na Plotter de grande formato do laboratorio.',
        'download' => null,
    ],
    [
        'code' => 'CART-FIS-006',
        'label' => 'Kit Pedagogico Inclusivo (Mapa Braille A3 + Relevo 3D)',
        'cat' => $catFisico,
        'sup' => $supTatil,
        'price' => '79.00',
        'price_label' => 'Combo Escolar Inclusivo',
        'img' => 'terradrop/cart-fis-006.svg',
        'short' => 'Combo integrado unindo prancha em Braille A3 e modelo fisico em relevo 3D para educacao basica.',
        'long' => 'Solucao completa de Cartografia Tatil e Escolar preparada sob encomenda pelo laboratorio para atendimento a projetos escolares inclusivos.',
        'download' => null,
    ],
];

foreach ($catalogItems as $pos => $spec) {
    $existingProd = DB::table('mshop_product')->where('code', $spec['code'])->first();
    if ($existingProd) {
        $prod = $prodManager->get((string) $existingProd->id, ['text', 'price', 'media', 'catalog', 'attribute', 'supplier', 'stock']);
        $prod->setLabel($spec['label'])->setStatus(1);

        // Atualiza preço BRL existente
        foreach ($prod->getRefItems('price') as $existingPrice) {
            $existingPrice->setValue($spec['price'])->setLabel($spec['price_label'])->setCurrencyId('BRL');
        }
        // Garante vínculo de fornecedor real
        if ($prod->getListItems('supplier')->isEmpty()) {
            $prod->addListItem('supplier', $prodManager->createListItem()->setType('default')->setRefId($spec['sup']->getId()));
        }
    } else {
        $prod = $prodManager->create()
            ->setType('default')
            ->setCode($spec['code'])
            ->setLabel($spec['label'])
            ->setStatus(1);

        $tShort = $textManager->create()->setType('short')->setDomain('product')->setLanguageId('pt')->setLabel($spec['code'] . ' short')->setContent($spec['short'])->setStatus(1);
        $tLong  = $textManager->create()->setType('long')->setDomain('product')->setLanguageId('pt')->setLabel($spec['code'] . ' long')->setContent($spec['long'])->setStatus(1);
        $prod->addListItem('text', $prodManager->createListItem()->setType('default'), $tShort);
        $prod->addListItem('text', $prodManager->createListItem()->setType('default'), $tLong);

        $m = $mediaManager->create()
            ->setType('default')
            ->setDomain('product')
            ->setMimeType('image/svg+xml')
            ->setLabel($spec['label'])
            ->setUrl($spec['img'])
            ->setPreview($spec['img'])
            ->setStatus(1);
        $prod->addListItem('media', $prodManager->createListItem()->setType('default'), $m);

        $pr = $priceManager->create()
            ->setType('default')
            ->setDomain('product')
            ->setCurrencyId('BRL')
            ->setValue($spec['price'])
            ->setLabel($spec['price_label'])
            ->setStatus(1);
        $prod->addListItem('price', $prodManager->createListItem()->setType('default'), $pr);

        $prod->addListItem('catalog', $prodManager->createListItem()->setType('default')->setPosition($pos)->setRefId($spec['cat']->getId()));
        $prod->addListItem('supplier', $prodManager->createListItem()->setType('default')->setRefId($spec['sup']->getId()));

        if ($spec['download']) {
            $dlAttr = $attrManager->create()
                ->setType('download')
                ->setDomain('product')
                ->setCode($spec['download']['path'])
                ->setLabel($spec['download']['label'])
                ->setStatus(1);
            $prod->addListItem('attribute', $prodManager->createListItem()->setType('hidden'), $dlAttr);
        }
    }

    $savedProd = $prodManager->save($prod);

    // Garante estoque disponível
    if ($savedProd->getStockItems()->isEmpty()) {
        $st = $stockManager->create()->setProductId($savedProd->getId())->setType('default')->setStockLevel(null);
        $stockManager->save($st);
    }
}

// -----------------------------------------------------------------------------
// 7. Serviços de entrega e pagamento institucionais
// -----------------------------------------------------------------------------
$svcManager = \Aimeos\MShop::create($context, 'service');
foreach (DB::table('mshop_service')->where('code', 'like', 'demo-%')->pluck('id') as $oldSvcId) {
    try {
        $sv = $svcManager->get((string) $oldSvcId);
        $sv->setStatus(0);
        $svcManager->save($sv);
    } catch (\Throwable $e) {
    }
}

$ensureService = function (string $code, string $type, string $provider, string $label, string $shortDesc) use ($svcManager, $priceManager, $textManager) {
    if (DB::table('mshop_service')->where('code', $code)->exists()) {
        $id = DB::table('mshop_service')->where('code', $code)->value('id');
        $sv = $svcManager->get((string) $id);
        $sv->setStatus(1)->setLabel($label);
        return $svcManager->save($sv);
    }
    $sv = $svcManager->create()->setType($type)->setCode($code)->setLabel($label)->setProvider($provider)->setStatus(1);
    $pr = $priceManager->create()->setType('default')->setDomain('service')->setCurrencyId('BRL')->setValue('0.00')->setLabel('Sem custo adicional')->setStatus(1);
    $tx = $textManager->create()->setType('short')->setDomain('service')->setLanguageId('pt')->setLabel($label)->setContent($shortDesc)->setStatus(1);
    $sv->addListItem('price', $svcManager->createListItem()->setType('default'), $pr);
    $sv->addListItem('text', $svcManager->createListItem()->setType('default'), $tx);
    return $svcManager->save($sv);
};

$ensureService('terradrop-retirada', 'delivery', 'Standard', 'Retirada no Laboratorio / Download Digital', 'Download imediato na area da conta para mapas digitais ou retirada presencial no Laboratorio de Cartografia.');
$ensureService('terradrop-requisicao', 'payment', 'PostPay', 'Requisicao Institucional / Acerto no Laboratorio', 'Confirmacao imediata da solicitacao sem cobranca online; eventuais custos de insumos fisicos sao conferidos na retirada.');

// -----------------------------------------------------------------------------
// 8. Limpa pedidos fake de loja de roupas
// -----------------------------------------------------------------------------
$demoOrderIds = DB::table('mshop_order')->where('editor', 'setup')->orWhere('currencyid', '!=', 'BRL')->pluck('id');
if ($demoOrderIds->isNotEmpty()) {
    DB::table('mshop_order_product')->whereIn('parentid', $demoOrderIds)->delete();
    DB::table('mshop_order_service')->whereIn('parentid', $demoOrderIds)->delete();
    DB::table('mshop_order_address')->whereIn('parentid', $demoOrderIds)->delete();
    DB::table('mshop_order_coupon')->whereIn('parentid', $demoOrderIds)->delete();
    DB::table('mshop_order_status')->whereIn('parentid', $demoOrderIds)->delete();
    DB::table('mshop_order')->whereIn('id', $demoOrderIds)->delete();
}

// -----------------------------------------------------------------------------
// 9. Atualiza CMS homepage (id=1 / mshop_text id=17) e páginas institucionais
// -----------------------------------------------------------------------------
$catDigId = $catDigital->getId();
$catFisId = $catFisico->getId();

$homeHtml = <<<HTML
<section class="td-hero">
  <div class="container-xl">
    <span class="td-hero-badge">Laboratorio de Cartografia e Ensino de Geografia · Campus Prof. Alberto Carvalho</span>
    <h1>TerraDrop — Acervo Digital e Solicitacoes Cartograficas</h1>
    <p>Portal oficial do laboratorio para download seguro de cartas topograficas, bases GIS (QGIS/ArcGIS) e modelos 3D, alem do registro organizado de impressoes em Plotter e mapas tateis em 3D e Braille.</p>
    <div class="td-hero-actions">
      <a class="td-btn-light" href="/shop/acervo-digital~{$catDigId}">Explorar Acervo Digital (6)</a>
      <a class="td-btn-outline" href="/shop/solicitacoes-fisicas~{$catFisId}">Solicitar Plotter / Mapa Tatil (6)</a>
    </div>
  </div>
</section>
<div class="container-xl">
  <h2 class="td-section-title">Acervo Digital (Download Imediato)</h2>
  <p class="td-section-sub">Cartas geograficas em alta resolucao, camadas vetoriais e modelos .STL disponiveis para pesquisa e ensino.</p>
  <cataloglist class="cataloglist" limit="6" type="default" catid="{$catDigId}"><div class="product"></div><div class="product"></div><div class="product"></div><div class="product"></div><div class="product"></div><div class="product"></div></cataloglist>
</div>
<div class="td-band-alt">
  <div class="container-xl">
    <h2 class="td-section-title">Solicitacoes Fisicas (Plotter, Impressora 3D e Braille)</h2>
    <p class="td-section-sub">Registre sua encomenda sob demanda com estimativa transparente de insumos e acompanhe o status da fila de producao.</p>
    <cataloglist class="cataloglist" limit="6" type="default" catid="{$catFisId}"><div class="product"></div><div class="product"></div><div class="product"></div><div class="product"></div><div class="product"></div><div class="product"></div></cataloglist>
  </div>
</div>
HTML;

$homeCss = '.cataloglist{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1.25rem;white-space:normal;max-height:none;overflow:visible;}.cataloglist .product{width:100%;margin:0;background:#ffffff;border:1px solid #dfe5e8;border-radius:12px;padding:0.75rem;}';

DB::table('mshop_text')->where('id', 17)->update([
    'langid'  => 'pt',
    'label'   => 'TerraDrop: Pagina Inicial',
    'content' => json_encode(['css' => $homeCss, 'html' => $homeHtml], JSON_UNESCAPED_UNICODE),
    'mtime'   => now(),
    'editor'  => 'terradrop-setup',
]);

$cmsManager = \Aimeos\MShop::create($context, 'cms');
$pages = [
    'about'   => ['Sobre o Laboratorio', '<h2>Laboratorio de Cartografia e Ensino de Geografia</h2><p>O portal <strong>TerraDrop</strong> centraliza o acervo cartografico digital e as solicitacoes de impressao em Plotter, relevo 3D e Braille do Campus Professor Alberto Carvalho, sob coordenacao da Profª Leia de Andrade.</p>'],
    'contact' => ['Contato e Atendimento', '<h2>Atendimento do Laboratorio</h2><p>Campus Professor Alberto Carvalho · Bloco Departamental — Laboratorio de Cartografia e Ensino de Geografia.</p><p>Responsavel Tecnico pela Implantacao: Arthur Soares Santana (<code>laboratorio@terradrop.local</code>).</p>'],
    'terms'   => ['Normas de Uso do Acervo', '<h2>Normas de Utilizacao</h2><p>Os mapas digitais e bases GIS disponibilizados no <strong>TerraDrop</strong> destinam-se a atividades de ensino, pesquisa e extensao academica, mantendo os devidos creditos aos autores.</p>'],
    'privacy' => ['Politica de Privacidade', '<h2>Privacidade e Governanca Local</h2><p>Na implantacao local do laboratorio, todos os cadastros, downloads e historicos de solicitacoes permanecem armazenados exclusivamente na infraestrutura da instituicao.</p>'],
    'cancel'  => ['Cancelamento de Solicitacoes', '<h2>Cancelamento de Encomendas Fisicas</h2><p>Solicitacoes de plotagem ou impressao tatil podem ser canceladas junto a coordenacao antes do inicio da producao em maquina.</p>'],
];

foreach ($pages as $slug => [$pLabel, $pHtml]) {
    $existingCms = DB::table('mshop_cms')->whereIn('url', [$slug, '/' . ltrim($slug, '/')])->first();
    if ($existingCms) {
        $cmsItem = $cmsManager->get((string) $existingCms->id, ['text']);
        $cmsItem->setLabel($pLabel)->setStatus(1);
    } else {
        $cmsItem = $cmsManager->create()->setUrl($slug)->setLabel($pLabel)->setStatus(1);
        $tx = $textManager->create()->setType('default')->setDomain('cms')->setLanguageId('pt')->setLabel($pLabel)
            ->setContent(json_encode(['css' => '.cms-page{padding:2rem 1rem;}', 'html' => '<div class="container-xl py-4">' . $pHtml . '</div>'], JSON_UNESCAPED_UNICODE))
            ->setStatus(1);
        $cmsItem->addListItem('text', $cmsManager->createListItem()->setType('default'), $tx);
    }
    $cmsManager->save($cmsItem);
}

echo "[TerraDrop Setup] Reconstruindo indices do catalogo...\n";
\Illuminate\Support\Facades\Artisan::call('aimeos:jobs', ['jobs' => 'index/rebuild']);
\Illuminate\Support\Facades\Artisan::call('aimeos:clear');

echo "[TerraDrop Setup] 12 produtos e 3 nucleos configurados com sucesso!\n";
