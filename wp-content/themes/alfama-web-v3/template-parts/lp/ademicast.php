<?php
/**
 * LP — AdemiCast (Figma 329:1589 / mobile 345:2416).
 *
 * O vídeo abre num <dialog> com o iframe criado só no clique (nada de player
 * do YouTube carregado na primeira pintura). Sem JS, o link leva ao vídeo.
 *
 * Campos: lp_cast_titulo, lp_cast_selo, lp_cast_video_titulo, lp_cast_imagem,
 * lp_cast_video.
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

$id          = get_the_ID();
$titulo      = aw_field('lp_cast_titulo', $id, '');
$selo        = aw_field('lp_cast_selo', $id, '');
$video_tit   = aw_field('lp_cast_video_titulo', $id, '');
$imagem      = (int) aw_field('lp_cast_imagem', $id, 0);
$video_url   = aw_field('lp_cast_video', $id, '');
$video       = aw_video_data($video_url);

if (!$imagem && !$video) {
	return;
}
?>
<section class="ademi-secao ademi-cast" id="ademicast" aria-labelledby="ademi-cast-titulo">
	<div class="container">
		<header class="ademi-cabecalho ademi-cabecalho--centro">
			<h2 id="ademi-cast-titulo" class="ademi-titulo ademi-titulo--cast"><?php echo esc_html($titulo); ?></h2>
			<?php ademi_regra(); ?>
		</header>

		<?php if ($video) : ?>
		<a class="ademi-cast__card" href="<?php echo esc_url($video_url); ?>" data-ademi-video="<?php echo esc_url($video['embed']); ?>" target="_blank" rel="noopener noreferrer">
		<?php else : ?>
		<div class="ademi-cast__card">
		<?php endif; ?>
			<?php echo ademi_img($imagem, 'full', array('class' => 'ademi-cast__img', 'alt' => '', 'sizes' => '(min-width: 1400px) 1320px, 100vw')); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<span class="ademi-cast__overlay" aria-hidden="true"></span>

			<?php if ($selo) : ?>
				<span class="ademi-cast__selo"><?php echo esc_html($selo); ?></span>
			<?php endif; ?>

			<?php if ($video) : ?>
				<span class="ademi-cast__play" aria-hidden="true"><?php ademi_icone('play'); ?></span>
			<?php endif; ?>

			<?php if ($video_tit) : ?>
				<span class="ademi-cast__titulo"><?php echo esc_html($video_tit); ?></span>
			<?php endif; ?>
		<?php if ($video) : ?>
			<span class="sr-only"><?php esc_html_e('Assistir ao vídeo', 'alfama-web'); ?></span>
		</a>
		<?php else : ?>
		</div>
		<?php endif; ?>
	</div>

	<?php if ($video) : ?>
		<dialog class="ademi-video" data-ademi-video-dialog aria-label="<?php echo esc_attr($video_tit ?: $titulo); ?>">
			<button type="button" class="ademi-video__fechar" data-ademi-video-fechar>
				<span class="sr-only"><?php esc_html_e('Fechar vídeo', 'alfama-web'); ?></span>
				<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke-linecap="round" /></svg>
			</button>
			<div class="ademi-video__frame"></div>
		</dialog>
	<?php endif; ?>
</section>
