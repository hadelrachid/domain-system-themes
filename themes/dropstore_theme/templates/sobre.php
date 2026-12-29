<?php

declare(strict_types=1);

/**
 * Página Institucional /sobre — DropStore White-Label (`dropstore_theme`)
 */
$esc = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$baseUrl = defined('BASE_URL') ? rtrim((string)BASE_URL, '/') : '';
$brand = (isset($layoutData['brand']) && is_array($layoutData['brand'])) ? $layoutData['brand'] : [];
$storeName = trim((string)($brand['store_name'] ?? 'Minha Loja Oficial')) ?: 'Minha Loja Oficial';
$tagline = trim((string)($brand['tagline'] ?? 'Curadoria Exclusiva & Envio Rastreado'));
$aboutContent = trim((string)($brand['about_page_content_resolved'] ?? ($brand['footer_about'] ?? 'Loja online com curadoria dedicada, checkout seguro e suporte humano.')));
$aboutHtml = isset($brand['about_page_html']) && is_string($brand['about_page_html']) && trim($brand['about_page_html']) !== ''
    ? $brand['about_page_html']
    : nl2br($esc($aboutContent));
$email = trim((string)($brand['support_email'] ?? ''));
$whatsappUrl = trim((string)($brand['whatsapp_url'] ?? ''));
$businessHours = trim((string)($brand['business_hours'] ?? ''));
$legalNotice = trim((string)($brand['footer_legal_notice'] ?? ''));
?>
<section class="ds-catalog-section">
    <div class="ds-container" style="max-width: 820px;">
        <h1 class="ds-section-title" style="margin-bottom: 10px;">Sobre a <?= $esc($storeName) ?></h1>
        <?php if ($tagline !== ''): ?>
            <p style="font-size: 16px; color: var(--ds-accent); font-weight: 700; margin-top: 0;"><?= $esc($tagline) ?></p>
        <?php endif; ?>

        <div class="ds-prose" style="font-size: 15.5px; line-height: 1.75; color: var(--ds-muted); margin-top: 18px;">
            <?= $aboutHtml ?>
        </div>

        <div style="margin-top: 26px; padding: 20px; background: var(--ds-surface); border: 1px solid var(--ds-border); border-radius: 12px; display: grid; gap: 8px;">
            <strong style="font-size: 15px;">Canais de Atendimento</strong>
            <?php if ($businessHours !== ''): ?>
                <p style="margin: 0; font-size: 14px; color: var(--ds-muted);">🕒 Horário: <?= $esc($businessHours) ?></p>
            <?php endif; ?>
            <?php if ($email !== ''): ?>
                <p style="margin: 0; font-size: 14px;">✉️ E-mail: <a href="mailto:<?= $esc($email) ?>"><?= $esc($email) ?></a></p>
            <?php endif; ?>
            <?php if ($whatsappUrl !== ''): ?>
                <p style="margin: 0; font-size: 14px;">💬 WhatsApp: <a href="<?= $esc($whatsappUrl) ?>" target="_blank" rel="noopener">Atendimento direto</a></p>
            <?php endif; ?>
            <?php if ($legalNotice !== ''): ?>
                <p style="margin: 6px 0 0 0; font-size: 12.5px; color: var(--ds-muted);"><?= $esc($legalNotice) ?></p>
            <?php endif; ?>
            <div style="margin-top: 8px;">
                <a href="<?= $esc($baseUrl) ?>/contato" class="ds-card-btn" style="display: inline-block; width: auto; padding: 9px 18px;">Falar com a Equipe →</a>
            </div>
        </div>
    </div>
</section>
