<?php
/**
 * LP — formulário "Venha fazer parte: Associe-se" (Figma 329:1628 / mobile 345:2767).
 *
 * Usa o AW_Form_Dispatcher do tema (nonce, honeypot, reCAPTCHA opcional,
 * envio por AJAX com fallback sem JS). Handler: inc/Forms/handlers/associe-se.php.
 *
 * Campos: lp_form_eyebrow, lp_form_titulo, lp_form_texto, lp_form_botao.
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

$id      = get_the_ID();
$eyebrow = aw_field('lp_form_eyebrow', $id, '');
$titulo  = aw_field('lp_form_titulo', $id, '');
$texto   = aw_field('lp_form_texto', $id, '');
$botao   = aw_field('lp_form_botao', $id, '');

if (!$titulo || !$botao) {
	return;
}

AW_Recaptcha::enqueue();
?>
<section class="ademi-secao ademi-form" id="associe-se" aria-labelledby="ademi-form-titulo">
	<div class="container">
		<header class="ademi-cabecalho">
			<?php if ($eyebrow) : ?>
				<p class="ademi-eyebrow ademi-so-mobile"><?php echo esc_html($eyebrow); ?></p>
			<?php endif; ?>
			<h2 id="ademi-form-titulo" class="ademi-titulo"><?php echo esc_html($titulo); ?></h2>
			<?php ademi_regra(); ?>
		</header>

		<?php if ($texto) : ?>
			<p class="ademi-form__texto"><?php echo esc_html($texto); ?></p>
		<?php endif; ?>

		<form class="ademi-form__campos" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" data-aw-form-ajax>
			<?php AW_Form_Dispatcher::campos_ocultos('associe-se'); ?>

			<div class="ademi-campo">
				<label for="ademi-f-nome"><?php esc_html_e('Nome Completo*', 'alfama-web'); ?></label>
				<input type="text" id="ademi-f-nome" name="nome" placeholder="<?php esc_attr_e('Seu nome', 'alfama-web'); ?>" autocomplete="name" required>
			</div>

			<div class="ademi-campo">
				<label for="ademi-f-email"><?php esc_html_e('Email*', 'alfama-web'); ?></label>
				<input type="email" id="ademi-f-email" name="email" placeholder="<?php esc_attr_e('seu.email@exemplo.com', 'alfama-web'); ?>" autocomplete="email" required>
			</div>

			<div class="ademi-campo">
				<label for="ademi-f-celular"><?php esc_html_e('Celular*', 'alfama-web'); ?></label>
				<input type="tel" id="ademi-f-celular" name="celular" placeholder="<?php esc_attr_e('(79) 99999-9999', 'alfama-web'); ?>" autocomplete="tel" inputmode="tel" data-aw-mask="telefone" required>
			</div>

			<div class="ademi-form__linha">
				<div class="ademi-campo ademi-campo--mensagem">
					<label for="ademi-f-mensagem"><?php esc_html_e('Sua Mensagem', 'alfama-web'); ?></label>
					<input type="text" id="ademi-f-mensagem" name="mensagem" placeholder="<?php esc_attr_e('Digite sua mensagem', 'alfama-web'); ?>">
				</div>

				<button type="submit" class="ademi-btn ademi-btn--branco ademi-form__enviar" data-aw-form-submit>
					<span data-aw-form-label><?php echo esc_html($botao); ?></span>
					<span class="aw-spinner" hidden aria-hidden="true"></span>
				</button>
			</div>

			<p class="aw-form-status ademi-form__status" role="status" aria-live="polite" hidden></p>
		</form>
	</div>
</section>
