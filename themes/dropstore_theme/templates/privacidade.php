<?php

declare(strict_types=1);

/**
 * Página Institucional /privacidade — DropStore White-Label (`dropstore_theme`)
 */
$esc = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$brand = (isset($layoutData['brand']) && is_array($layoutData['brand'])) ? $layoutData['brand'] : [];
$storeName = trim((string)($brand['store_name'] ?? 'Minha Loja Oficial')) ?: 'Minha Loja Oficial';
$content = trim((string)($brand['privacy_page_content_resolved'] ?? ''));
$contentHtml = isset($brand['privacy_page_html']) && is_string($brand['privacy_page_html']) && trim($brand['privacy_page_html']) !== ''
    ? $brand['privacy_page_html']
    : nl2br($esc($content));
?>
<section class="ds-catalog-section">
    <div class="ds-container" style="max-width: 820px;">
        <h1 class="ds-section-title" style="margin-bottom: 8px;">Política de Privacidade</h1>
        <p style="font-size: 13px; color: var(--ds-muted); margin-top: 0;">
            <?= $esc($storeName) ?> • Em conformidade com a LGPD (Lei nº 13.709/2018)
        </p>

        <div class="ds-prose" style="margin-top: 22px; padding: 24px; background: var(--ds-surface); border: 1px solid var(--ds-border); border-radius: 12px; font-size: 15px; line-height: 1.75; color: var(--ds-muted);">
            <?= $contentHtml ?>
        </div>
    </div>
</section>
