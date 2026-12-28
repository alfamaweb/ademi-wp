<?php
/**
 * LP — "Conheça alguns dos nossos Associados" (Figma 329:1456 / mobile 342:2325).
 *
 * Campo: lp_ass_titulo. Itens: CPT associado (título = nome, imagem destacada
 * = logo, campo site = link do card). O card mostra só a logo; sem site
 * cadastrado, não é clicável.
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

$titulo = aw_field('lp_ass_titulo', get_the_ID(), '');
$q      = ademi_query('associado');

if (!$q->have_posts()) {
	return;
}
?>
<section class="ademi-secao ademi-ass" id="associados" aria-labelledby="ademi-ass-titulo">
	<div class="container">
		<header class="ademi-cabecalho ademi-cabecalho--linha">
			<div>
				<h2 id="ademi-ass-titulo" class="ademi-titulo"><?php echo esc_html($titulo); ?></h2>
				<?php ademi_regra(); ?>
			</div>
			<?php ademi_setas('ademi-ass', 'ademi-setas--desktop ademi-setas--claras'); ?>
		</header>

		<div class="swiper" data-aw-swiper='<?php echo esc_attr(ademi_swiper_json('ademi-ass', array(
			'slidesPerView'            => 2,
			'spaceBetween'             => 16,
			'centerInsufficientSlides' => true,
			'breakpoints'              => array(
				'576'  => array('slidesPerView' => 3, 'spaceBetween' => 16),
				'768'  => array('slidesPerView' => 4, 'spaceBetween' => 20),
				'992'  => array('slidesPerView' => 5, 'spaceBetween' => 20),
				'1200' => array('slidesPerView' => 6, 'spaceBetween' => 24),
			),
		))); ?>'>
			<ul class="swiper-wrapper">
				<?php while ($q->have_posts()) : $q->the_post();
					$site = aw_field('site', get_the_ID(), '');
					$tag  = $site ? 'a' : 'div';
					?>
					<li class="swiper-slide ademi-assoc">
						<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput ?> class="ademi-assoc__card"<?php if ($site) : ?> href="<?php echo esc_url($site); ?>" target="_blank" rel="noopener noreferrer" draggable="false"<?php endif; ?>>
							<?php if (has_post_thumbnail()) : ?>
								<?php the_post_thumbnail('medium', array('class' => 'ademi-assoc__logo', 'loading' => 'lazy', 'draggable' => 'false', 'sizes' => '180px', 'alt' => get_the_title())); ?>
							<?php else : ?>
								<span class="ademi-assoc__nome"><?php the_title(); ?></span>
							<?php endif; ?>
							<?php if ($site) : ?>
								<span class="sr-only"><?php esc_html_e('(abre o site em nova aba)', 'alfama-web'); ?></span>
							<?php endif; ?>
						</<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
					</li>
				<?php endwhile; wp_reset_postdata(); ?>
			</ul>
		</div>

		<?php ademi_setas('ademi-ass', 'ademi-setas--mobile ademi-setas--claras'); ?>
	</div>
</section>
