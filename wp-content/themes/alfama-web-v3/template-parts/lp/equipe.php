<?php
/**
 * LP — "Confira quem faz parte da Ademi/SE" (Figma 329:1666 / mobile 345:2461).
 *
 * Um carrossel por grupo (Diretoria, Conselho…); o seletor alterna o painel
 * visível e as setas controlam o carrossel ativo (assets/js/lp.js).
 *
 * Campos: lp_eq_titulo, lp_eq_grupos. Membros: CPT equipe (título = nome,
 * imagem destacada = foto, campos cargo/empresa, ordem = "Ordem" do post).
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

$id     = get_the_ID();
$titulo = aw_field('lp_eq_titulo', $id, '');
$ids    = array_map('intval', (array) aw_field('lp_eq_grupos', $id, array()));

$grupos = get_terms(array(
	'taxonomy'   => 'grupo_equipe',
	'hide_empty' => true,
	'include'    => $ids ?: array(),
	'orderby'    => $ids ? 'include' : 'name',
));

if (is_wp_error($grupos)) {
	$grupos = array();
}

$paineis = array();

foreach ($grupos as $grupo) {
	$q = ademi_query('equipe', array(
		'tax_query' => array(array('taxonomy' => 'grupo_equipe', 'terms' => $grupo->term_id)), // phpcs:ignore WordPress.DB.SlowDBQuery
	));

	if ($q->have_posts()) {
		$paineis[] = array('termo' => $grupo, 'query' => $q);
	}
}

if (!$paineis) {
	return;
}
?>
<section class="ademi-secao ademi-eq ademi-brilho" id="equipe" aria-labelledby="ademi-eq-titulo">
	<div class="container">
		<header class="ademi-cabecalho ademi-cabecalho--linha">
			<div>
				<h2 id="ademi-eq-titulo" class="ademi-titulo"><?php echo esc_html($titulo); ?></h2>
				<?php ademi_regra(); ?>
			</div>

			<div class="ademi-eq__controles">
				<?php if (count($paineis) > 1) : ?>
					<label class="ademi-select">
						<span class="sr-only"><?php esc_html_e('Grupo', 'alfama-web'); ?></span>
						<select data-ademi-eq-grupo>
							<?php foreach ($paineis as $i => $p) : ?>
								<option value="<?php echo esc_attr($i); ?>"><?php echo esc_html($p['termo']->name); ?></option>
							<?php endforeach; ?>
						</select>
						<?php ademi_icone('chevron-down'); ?>
					</label>
				<?php else : ?>
					<span class="ademi-select ademi-select--estatico"><?php echo esc_html($paineis[0]['termo']->name); ?></span>
				<?php endif; ?>

				<?php ademi_setas('ademi-eq', 'ademi-setas--desktop'); ?>
			</div>
		</header>

		<?php foreach ($paineis as $i => $p) : ?>
			<div class="ademi-eq__painel" data-ademi-eq-painel="<?php echo esc_attr($i); ?>"<?php echo $i ? ' hidden' : ''; ?>>
				<div class="swiper" data-aw-swiper='<?php echo esc_attr(wp_json_encode(array(
					'slidesPerView' => 1,
					'spaceBetween'  => 30,
					'watchOverflow' => true,
					'observer'      => true,
					'observeParents' => true,
					'pagination'    => array('el' => '[data-ademi-eq-painel="' . $i . '"] .ademi-dots', 'clickable' => true, 'bulletClass' => 'ademi-dot', 'bulletActiveClass' => 'is-ativo'),
					'breakpoints'   => array('768' => array('slidesPerView' => 2), '1200' => array('slidesPerView' => 4)),
				))); ?>'>
					<ul class="swiper-wrapper">
						<?php while ($p['query']->have_posts()) : $p['query']->the_post(); ?>
							<li class="swiper-slide ademi-pessoa">
								<?php if (has_post_thumbnail()) : ?>
									<?php the_post_thumbnail('ademi-avatar', array('class' => 'ademi-pessoa__foto', 'loading' => 'lazy', 'alt' => '')); ?>
								<?php endif; ?>
								<h3 class="ademi-pessoa__nome"><?php the_title(); ?></h3>
								<?php if ($cargo = aw_field('cargo', get_the_ID(), '')) : ?>
									<p class="ademi-pessoa__cargo"><?php echo esc_html($cargo); ?></p>
								<?php endif; ?>
								<?php if ($empresa = aw_field('empresa', get_the_ID(), '')) : ?>
									<p class="ademi-pessoa__empresa"><?php echo esc_html($empresa); ?></p>
								<?php endif; ?>
							</li>
						<?php endwhile; ?>
					</ul>
				</div>
				<div class="ademi-dots"></div>
			</div>
		<?php endforeach; wp_reset_postdata(); ?>
	</div>
</section>
