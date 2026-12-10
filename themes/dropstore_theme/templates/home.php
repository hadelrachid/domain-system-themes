<?php

declare(strict_types=1);

/**
 * Template Home — DropStore White-Label (`dropstore_theme`)
 * Consome `$homeData['brand']` (Store Customizer) e `$homeData['storefront']` (DomainDrop).
 */

$esc = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$baseUrl = isset($baseUrl) && is_string($baseUrl) ? rtrim($baseUrl, '/') : (defined('BASE_URL') ? rtrim((string)BASE_URL, '/') : '');
$homeData = (isset($homeData) && is_array($homeData)) ? $homeData : [];
$brand = (isset($homeData['brand']) && is_array($homeData['brand'])) ? $homeData['brand'] : [];
$storefront = (isset($homeData['storefront']) && is_array($homeData['storefront'])) ? $homeData['storefront'] : ['cards' => []];

$heroTitle = trim((string)($brand['hero_title'] ?? 'Produtos Selecionados para o Seu Dia a Dia'));
$heroSubtitle = trim((string)($brand['hero_subtitle'] ?? 'Ofertas escolhidas com carinho, pagamento seguro via Pix ou Cartão e acompanhamento de entrega em tempo real.'));
$heroCtaLabel = trim((string)($brand['hero_cta_label'] ?? 'Ver Catálogo Completo'));
$heroCtaUrl = trim((string)($brand['hero_cta_url'] ?? '/loja'));
$resolvedCta = str_starts_with($heroCtaUrl, '/') ? ($baseUrl . $heroCtaUrl) : $heroCtaUrl;

$cards = is_array($storefront['cards'] ?? null) ? $storefront['cards'] : [];
?>
<section class="ds-hero">
    <div class="ds-container ds-hero-inner">
        <h1 class="ds-hero-title"><?= $esc($heroTitle) ?></h1>
        <?php if ($heroSubtitle !== ''): ?>
            <p class="ds-hero-subtitle"><?= $esc($heroSubtitle) ?></p>
        <?php endif; ?>
        <a href="<?= $esc($resolvedCta) ?>" class="ds-hero-cta"><?= $esc($heroCtaLabel) ?> →</a>

        <div class="ds-trust-grid">
            <div class="ds-trust-card">
                <strong>Curadoria Selecionada</strong>
                <span>Fornecedores verificados e estoque nacional</span>
            </div>
            <div class="ds-trust-card">
                <strong>Compra Protegida</strong>
                <span>Pix, Cartão de Crédito &amp; Checkout SSL</span>
            </div>
            <div class="ds-trust-card">
                <strong>Envio Rastreado</strong>
                <span>Acompanhe seu pedido até a entrega</span>
            </div>
        </div>
    </div>
</section>

<section class="ds-catalog-section">
    <div class="ds-container">
        <div class="ds-section-head">
            <h2 class="ds-section-title">Destaques da Loja</h2>
            <a href="<?= $esc($baseUrl) ?>/loja" class="ds-section-more">Ver todos →</a>
        </div>

        <?php if ($cards === []): ?>
            <div class="ds-empty-state">
                <p>Nenhum produto publicado ainda. Cadastre produtos no painel <strong>DomainDrop</strong> para exibi-los automaticamente aqui.</p>
            </div>
        <?php else: ?>
            <div class="ds-product-grid">
                <?php foreach ($cards as $card): ?>
                    <?php
                    $url = (string)($card['url'] ?? ($baseUrl . '/produto/' . (int)($card['id'] ?? 0)));
                    $cTitle = (string)($card['title'] ?? '');
                    $cImg = (string)($card['image'] ?? '');
                    $price = (float)($card['price_brl'] ?? 0.0);
                    $wasPrice = isset($card['was_price_brl']) ? (float)$card['was_price_brl'] : null;
                    $disc = isset($card['discount_pct']) ? (int)$card['discount_pct'] : null;
                    $origin = (string)($card['origin'] ?? 'UNKNOWN');
                    ?>
                    <article class="ds-product-card">
                        <a href="<?= $esc($url) ?>" class="ds-card-media">
                            <?php if ($cImg !== ''): ?>
                                <img src="<?= $esc($cImg) ?>" alt="<?= $esc($cTitle) ?>" width="360" height="240" loading="lazy" decoding="async">
                            <?php else: ?>
                                <div class="ds-card-placeholder">Sem imagem</div>
                            <?php endif; ?>
                            <?php if ($disc !== null && $disc > 0): ?>
                                <span class="ds-badge-off">-<?= $disc ?>%</span>
                            <?php endif; ?>
                            <?php if ($origin === 'BR'): ?>
                                <span class="ds-badge-origin">🇧🇷 Brasil</span>
                            <?php endif; ?>
                        </a>
                        <div class="ds-card-body">
                            <h3 class="ds-card-title">
                                <a href="<?= $esc($url) ?>"><?= $esc($cTitle) ?></a>
                            </h3>
                            <div class="ds-card-pricing">
                                <?php if ($wasPrice !== null && $wasPrice > $price): ?>
                                    <span class="ds-price-was">R$ <?= number_format($wasPrice, 2, ',', '.') ?></span>
                                <?php endif; ?>
                                <strong class="ds-price-now">R$ <?= number_format($price, 2, ',', '.') ?></strong>
                            </div>
                            <a href="<?= $esc($url) ?>" class="ds-card-btn">Ver Produto</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
