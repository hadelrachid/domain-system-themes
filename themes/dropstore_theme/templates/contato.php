<?php

declare(strict_types=1);

/**
 * Página Institucional /contato — DropStore White-Label (`dropstore_theme`)
 */
$esc = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$baseUrl = defined('BASE_URL') ? rtrim((string)BASE_URL, '/') : '';
$brand = (isset($layoutData['brand']) && is_array($layoutData['brand'])) ? $layoutData['brand'] : [];
$storeName = trim((string)($brand['store_name'] ?? 'Minha Loja Oficial')) ?: 'Minha Loja Oficial';
$intro = trim((string)($brand['contact_page_intro_resolved'] ?? ''));
$introHtml = isset($brand['contact_page_html']) && is_string($brand['contact_page_html']) && trim($brand['contact_page_html']) !== ''
    ? $brand['contact_page_html']
    : ('<p>' . $esc($intro) . '</p>');
$email = trim((string)($brand['support_email'] ?? ''));
$whatsappUrl = trim((string)($brand['whatsapp_url'] ?? ''));
$businessHours = trim((string)($brand['business_hours'] ?? 'Segunda a Sexta, das 09h às 18h'));
$csrfToken = isset($csrfToken) && is_string($csrfToken) ? $csrfToken : '';
$contactFlashSuccess = isset($contactFlashSuccess) && is_string($contactFlashSuccess) ? $contactFlashSuccess : null;
$contactFlashError = isset($contactFlashError) && is_string($contactFlashError) ? $contactFlashError : null;
?>
<section class="ds-catalog-section">
    <div class="ds-container" style="max-width: 900px;">
        <h1 class="ds-section-title" style="margin-bottom: 8px;">Fale Conosco</h1>
        <div class="ds-prose" style="font-size: 15.5px; color: var(--ds-muted); margin-top: 0; line-height: 1.65;">
            <?= $introHtml ?>
        </div>

        <?php if (!empty($contactFlashSuccess)): ?>
            <div style="margin: 16px 0; padding: 14px 16px; border-radius: 10px; background: rgba(16,185,129,0.14); border: 1px solid rgba(16,185,129,0.4); color: #10b981; font-weight: 600;">
                <?= $esc($contactFlashSuccess) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($contactFlashError)): ?>
            <div style="margin: 16px 0; padding: 14px 16px; border-radius: 10px; background: rgba(239,68,68,0.14); border: 1px solid rgba(239,68,68,0.4); color: #ef4444; font-weight: 600;">
                <?= $esc($contactFlashError) ?>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 22px; margin-top: 22px; align-items: start;">
            <div style="padding: 22px; background: var(--ds-surface); border: 1px solid var(--ds-border); border-radius: 12px; display: grid; gap: 12px;">
                <strong style="font-size: 16px;">Canais Diretos — <?= $esc($storeName) ?></strong>
                <?php if ($businessHours !== ''): ?>
                    <p style="margin: 0; font-size: 14px; color: var(--ds-muted);">🕒 <strong>Horário:</strong> <?= $esc($businessHours) ?></p>
                <?php endif; ?>
                <?php if ($email !== ''): ?>
                    <p style="margin: 0; font-size: 14px;">✉️ <strong>E-mail:</strong> <a href="mailto:<?= $esc($email) ?>"><?= $esc($email) ?></a></p>
                <?php endif; ?>
                <?php if ($whatsappUrl !== ''): ?>
                    <a href="<?= $esc($whatsappUrl) ?>" target="_blank" rel="noopener" class="ds-card-btn" style="text-align: center; background: #16a34a; color: #fff;">
                        💬 Chamar no WhatsApp
                    </a>
                <?php endif; ?>
            </div>

            <form action="<?= $esc($baseUrl) ?>/contato" method="POST" style="position: relative; padding: 22px; background: var(--ds-surface); border: 1px solid var(--ds-border); border-radius: 12px; display: grid; gap: 12px;">
                <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
                <div style="position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%);" aria-hidden="true">
                    <label for="dsContactWebsite">Website</label>
                    <input type="text" id="dsContactWebsite" name="website" tabindex="-1" autocomplete="off">
                </div>
                <strong style="font-size: 16px;">Enviar Mensagem</strong>
                <div>
                    <label for="dsContactName" style="display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 4px;">Seu Nome *</label>
                    <input type="text" id="dsContactName" name="name" required style="width: 100%; padding: 10px 12px; border-radius: 8px; border: 1px solid var(--ds-border); background: var(--ds-bg); color: var(--ds-text); box-sizing: border-box;">
                </div>
                <div>
                    <label for="dsContactEmail" style="display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 4px;">Seu E-mail *</label>
                    <input type="email" id="dsContactEmail" name="email" required style="width: 100%; padding: 10px 12px; border-radius: 8px; border: 1px solid var(--ds-border); background: var(--ds-bg); color: var(--ds-text); box-sizing: border-box;">
                </div>
                <div>
                    <label for="dsContactSubject" style="display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 4px;">Assunto</label>
                    <input type="text" id="dsContactSubject" name="subject" placeholder="Ex: Dúvida sobre pedido ou produto" style="width: 100%; padding: 10px 12px; border-radius: 8px; border: 1px solid var(--ds-border); background: var(--ds-bg); color: var(--ds-text); box-sizing: border-box;">
                </div>
                <div>
                    <label for="dsContactMsg" style="display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 4px;">Mensagem *</label>
                    <textarea id="dsContactMsg" name="message" rows="4" required minlength="10" style="width: 100%; padding: 10px 12px; border-radius: 8px; border: 1px solid var(--ds-border); background: var(--ds-bg); color: var(--ds-text); box-sizing: border-box;"></textarea>
                </div>
                <button type="submit" class="ds-card-btn" style="border: none; cursor: pointer;">Enviar Mensagem →</button>
            </form>
        </div>
    </div>
</section>
