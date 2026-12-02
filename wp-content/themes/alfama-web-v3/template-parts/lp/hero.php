<?php
/**
 * LP — banner (Figma 329:1448 / mobile 342:2092).
 *
 * Campos: lp_hero_imagem, lp_hero_titulo, lp_hero_subtitulo.
 * O botão do mobile reaproveita "Botão do cabeçalho" das Opções do Site.
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

$id        = get_the_ID();
$imagem    = (int) aw_field('lp_hero_imagem', $id, 0);
$titulo    = aw_field('lp_hero_titulo', $id, '');
$subtitulo = aw_field('lp_hero_subtitulo', $id, '');
$cta       = aw_field('ademi_cta', 'option', array());

if (!$titulo) {
	return;
}
?>
<section class="ademi-hero" aria-labelledby="ademi-hero-titulo">
	<?php if ($imagem) : ?>
		<?php echo ademi_img($imagem, 'full', array( // phpcs:ignore WordPress.Security.EscapeOutput
			'class'         => 'ademi-hero__bg',
			'loading'       => 'eager',
			'fetchpriority' => 'high',
			'sizes'         => '100vw',
			'alt'           => '',
		)); ?>
	<?php endif; ?>

	<div class="ademi-hero__conteudo">
		<h1 id="ademi-hero-titulo" class="ademi-hero__titulo">
			<span class="ademi-hero__linha1"><?php echo esc_html($titulo); ?></span>
			<?php if ($subtitulo) : ?>
				<span class="ademi-hero__linha2"><?php echo esc_html($subtitulo); ?></span>
			<?php endif; ?>
		</h1>

		<?php if (!empty($cta['url'])) : ?>
			<a class="ademi-btn ademi-btn--contorno-claro ademi-hero__cta" href="<?php echo esc_url($cta['url']); ?>"><?php echo esc_html($cta['title']); ?></a>
		<?php endif; ?>
	</div>

	<a class="ademi-hero__seta" href="#quem-somos">
		<span class="sr-only"><?php esc_html_e('Ir para o conteúdo', 'alfama-web'); ?></span>
		<?php ademi_icone('seta'); ?>
	</a>

	<span class="ademi-faixa" aria-hidden="true"></span>
</section>
