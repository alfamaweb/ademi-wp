<?php
/**
 * LP — "Por que fazer parte?" (Figma 329:1556 / mobile 344:2359).
 *
 * Desktop: 4 cards em linha. Mobile: carrossel de 1 card com setas abaixo.
 *
 * Campos: lp_ben_eyebrow, lp_ben_titulo, lp_ben_itens.
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

$id      = get_the_ID();
$eyebrow = aw_field('lp_ben_eyebrow', $id, '');
$titulo  = aw_field('lp_ben_titulo', $id, '');
$itens   = array_filter((array) aw_field('lp_ben_itens', $id, array()), function ($i) {
	return !empty($i['titulo']);
});

if (!$itens) {
	return;
}
?>
<section class="ademi-secao ademi-ben" id="beneficios" aria-labelledby="ademi-ben-titulo">
	<div class="container">
		<header class="ademi-cabecalho ademi-cabecalho--centro">
			<?php if ($eyebrow) : ?>
				<p class="ademi-eyebrow"><?php echo esc_html($eyebrow); ?></p>
			<?php endif; ?>
			<h2 id="ademi-ben-titulo" class="ademi-titulo ademi-titulo--ben"><?php echo esc_html($titulo); ?></h2>
			<?php ademi_regra(); ?>
		</header>

		<div class="swiper ademi-ben__swiper" data-aw-swiper='<?php echo esc_attr(ademi_swiper_json('ademi-ben', array(
			// Mobile (Figma 344:2366): 2 cards empilhados por página.
			'grid'        => array('rows' => 2, 'fill' => 'row'),
			'breakpoints' => array(
				'768'  => array('slidesPerView' => 2, 'grid' => array('rows' => 1)),
				'1200' => array('slidesPerView' => 4, 'grid' => array('rows' => 1), 'allowTouchMove' => false),
			),
		))); ?>'>
			<ul class="swiper-wrapper">
				<?php foreach ($itens as $item) : ?>
					<li class="swiper-slide ademi-ben__card">
						<span class="ademi-ben__icone"><?php ademi_icone($item['icone'] ?: 'building-2'); ?></span>
						<h3 class="ademi-ben__titulo"><?php echo esc_html($item['titulo']); ?></h3>
						<?php if (!empty($item['descricao'])) : ?>
							<p class="ademi-ben__desc"><?php echo esc_html($item['descricao']); ?></p>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<?php ademi_setas('ademi-ben', 'ademi-setas--claras ademi-setas--abaixo'); ?>
	</div>
</section>
