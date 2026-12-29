<?php

declare(strict_types=1);

$esc = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$baseUrl = defined('BASE_URL') ? rtrim((string)BASE_URL, '/') : '';
$brand = (isset($layoutData['brand']) && is_array($layoutData['brand'])) ? $layoutData['brand'] : [];

$storeName = trim((string)($brand['store_name'] ?? 'Minha Loja Oficial')) ?: 'Minha Loja Oficial';
$footerAbout = trim((string)($brand['footer_about'] ?? 'Loja online com curadoria dedicada, checkout seguro e suporte humano.'));
$footerLegal = trim((string)($brand['footer_legal_notice'] ?? ''));
$supportEmail = trim((string)($brand['support_email'] ?? ''));
$whatsappUrl = trim((string)($brand['whatsapp_url'] ?? ''));
$socialLinks = is_array($brand['social_links'] ?? null) ? $brand['social_links'] : [];
$socialLabels = [
    'instagram' => 'Instagram',
    'tiktok'    => 'TikTok',
    'facebook'  => 'Facebook',
    'youtube'   => 'YouTube',
    'pinterest' => 'Pinterest',
    'x'         => 'X (Twitter)',
    'linkedin'  => 'LinkedIn',
    'telegram'  => 'Telegram',
];
$socialIcons = [
    'instagram' => '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>',
    'youtube'   => '<svg viewBox="0 0 24 24" width="17" height="17" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>',
    'facebook'  => '<svg viewBox="0 0 24 24" width="17" height="17" fill="currentColor" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>',
    'tiktok'    => '<svg viewBox="0 0 24 24" width="17" height="17" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.76a4.85 4.85 0 0 1-1.01-.07z"/></svg>',
    'pinterest' => '<svg viewBox="0 0 24 24" width="17" height="17" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-3.64 19.31c-.05-.83-.09-2.1.02-3 .1-.81.67-5.16.67-5.16s-.17-.34-.17-.85c0-.8.46-1.39 1.04-1.39.49 0 .73.37.73.81 0 .49-.31 1.23-.48 1.91-.14.57.29 1.04.85 1.04 1.02 0 1.81-1.08 1.81-2.63 0-1.38-.99-2.34-2.4-2.34-1.64 0-2.6 1.23-2.6 2.5 0 .49.19 1.02.43 1.31.05.06.05.11.04.17l-.16.65c-.03.11-.09.13-.2.08-.74-.34-1.2-1.43-1.2-2.3 0-1.87 1.36-3.59 3.92-3.59 2.06 0 3.66 1.47 3.66 3.43 0 2.05-1.29 3.7-3.08 3.7-.6 0-1.17-.31-1.36-.68l-.37 1.41c-.13.52-.5 1.17-.74 1.56A10 10 0 1 0 12 2z"/></svg>',
    'x'         => '<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
    'linkedin'  => '<svg viewBox="0 0 24 24" width="17" height="17" fill="currentColor" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>',
    'telegram'  => '<svg viewBox="0 0 24 24" width="17" height="17" fill="currentColor" aria-hidden="true"><path d="M21.94 2.66a1 1 0 0 0-1.08-.15L2.39 10.1a1 1 0 0 0 .06 1.87l4.66 1.55 1.77 5.51a1 1 0 0 0 1.65.41l2.63-2.55 4.44 3.27a1 1 0 0 0 1.57-.58l3.1-15.9a1 1 0 0 0-.33-1.02zM9.7 13.7l8.2-5.4-6.5 6.8-.3 2.5-1.1-3.5-3.4-1.1 11.3-4.7-8.2 5.4z"/></svg>',
];
?>
<footer class="ds-footer">
    <div class="ds-container ds-footer-grid">
        <div>
            <strong class="ds-footer-title"><?= $esc($storeName) ?></strong>
            <p class="ds-footer-text"><?= $esc($footerAbout) ?></p>
        </div>

        <div>
            <strong class="ds-footer-heading">Navegação</strong>
            <ul class="ds-footer-list">
                <li><a href="<?= $esc($baseUrl) ?>/loja">Catálogo Completo</a></li>
                <li><a href="<?= $esc($baseUrl) ?>/blog">Blog &amp; Guias</a></li>
                <li><a href="<?= $esc($baseUrl) ?>/rastrear">Rastrear Pedido</a></li>
                <li><a href="<?= $esc($baseUrl) ?>/minha-conta">Minha Conta</a></li>
            </ul>
        </div>

        <div>
            <strong class="ds-footer-heading">Institucional</strong>
            <ul class="ds-footer-list">
                <li><a href="<?= $esc($baseUrl) ?>/sobre">Sobre Nós</a></li>
                <li><a href="<?= $esc($baseUrl) ?>/contato">Fale Conosco</a></li>
                <li><a href="<?= $esc($baseUrl) ?>/privacidade">Política de Privacidade</a></li>
                <li><a href="<?= $esc($baseUrl) ?>/termos">Termos de Uso</a></li>
                <li><a href="<?= $esc($baseUrl) ?>/politica-de-envio">Política de Envio</a></li>
            </ul>
        </div>

        <div>
            <strong class="ds-footer-heading">Atendimento &amp; Redes</strong>
            <ul class="ds-footer-list">
                <?php if ($supportEmail !== ''): ?>
                    <li><a href="mailto:<?= $esc($supportEmail) ?>">✉️ <?= $esc($supportEmail) ?></a></li>
                <?php endif; ?>
                <?php if ($whatsappUrl !== ''): ?>
                    <li><a href="<?= $esc($whatsappUrl) ?>" target="_blank" rel="noopener">💬 Falar no WhatsApp</a></li>
                <?php endif; ?>
            </ul>
            <?php if (!empty($socialLinks)): ?>
                <div class="ds-social-icons" aria-label="Redes Sociais">
                    <?php foreach ($socialLinks as $key => $url): ?>
                        <?php if (is_string($url) && $url !== ''): ?>
                            <?php $sLabel = $socialLabels[$key] ?? ucfirst((string)$key); ?>
                            <a href="<?= $esc($url) ?>" target="_blank" rel="noopener noreferrer" class="ds-social-btn ds-social-<?= $esc((string)$key) ?>" title="<?= $esc($sLabel) ?>" aria-label="<?= $esc($sLabel) ?>">
                                <?= $socialIcons[$key] ?? '🌐' ?>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div>
            <strong class="ds-footer-heading">Pagamento Protegido</strong>
            <div class="ds-payment-badges">
                <span class="ds-pay-pill" title="Pix Instantâneo">
                    <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path fill="#32BCAD" d="M12 2L6.5 7.5a3.5 3.5 0 0 0 0 5l5.5 5.5 5.5-5.5a3.5 3.5 0 0 0 0-5L12 2zm0 3.2L15.3 8.5a1.2 1.2 0 0 1 0 1.7L12 13.5l-3.3-3.3a1.2 1.2 0 0 1 0-1.7L12 5.2z"/></svg>
                    Pix
                </span>
                <span class="ds-pay-pill">💳 Cartão</span>
                <span class="ds-pay-pill">🔒 SSL</span>
            </div>
        </div>
    </div>

    <div class="ds-footer-bottom">
        <div class="ds-container ds-footer-bottom-inner">
            <span>© <?= date('Y') ?> <?= $esc($storeName) ?>. Todos os direitos reservados.</span>
            <?php if ($footerLegal !== ''): ?>
                <span><?= $esc($footerLegal) ?></span>
            <?php endif; ?>
        </div>
    </div>
</footer>
