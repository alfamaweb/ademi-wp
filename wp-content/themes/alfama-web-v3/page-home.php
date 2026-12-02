<?php
/**
 * Template Name: Home
 *
 * Home de referência: hero em swiper, listagem de destaques e CTA. Os campos
 * vêm do grupo ACF "Home"; enquanto não existirem, os componentes exibem
 * placeholder visível em vez de quebrar.
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

get_header();

$slides = aw_field('home_hero_slides', get_the_ID(), array());
?>
<main id="conteudo">

	<section class="hero-home" aria-label="<?php esc_attr_e('Destaques', 'alfama-web'); ?>">
		<?php if (is_array($slides) && $slides) : ?>
			<div class="swiper hero-swiper" data-aw-swiper='{"loop":true,"autoplay":{"delay":6000},"pagination":{"el":".hero-swiper .swiper-pagination","clickable":true}}'>
				<div class="swiper-wrapper">
					<?php foreach ($slides as $slide) :
						$imagem = $slide['imagem'] ?? array();
						$texto  = $slide['texto'] ?? '';
						$link   = $slide['link'] ?? '';
						?>
						<div class="swiper-slide">
							<?php if (!empty($imagem['url'])) : ?>
								<img src="<?php echo esc_url($imagem['url']); ?>"
									alt="<?php echo esc_attr($imagem['alt'] ?? ''); ?>"
									class="hero-img" loading="eager" fetchpriority="high">
							<?php else : ?>
								<div class="aw-placeholder hero-img">[ <?php esc_html_e('imagem do slide — custom field', 'alfama-web'); ?> ]</div>
							<?php endif; ?>

							<div class="hero-content">
								<div class="container">
									<div class="grid grid-cols-12">
										<div class="col-span-12 md:col-span-8 xl:col-span-6">
											<div class="aw-prose-invertido"><?php echo wp_kses_post($texto); ?></div>
											<?php if ($link) : ?>
												<a href="<?php echo esc_url($link); ?>" class="btn mt-6">
													<?php esc_html_e('Saiba mais', 'alfama-web'); ?>
												</a>
											<?php endif; ?>
										</div>
									</div>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="swiper-pagination"></div>
			</div>
		<?php else : ?>
			<?php get_template_part('template-parts/hero', null, array(
				'title' => get_bloginfo('name'),
				'text'  => get_bloginfo('description'),
			)); ?>
		<?php endif; ?>
	</section>

	<?php
	// Destaques do CPT de referência, sem filtro — a listagem completa mora
	// em page-empreendimentos.php.
	$destaques = new AW_Query_Service('empreendimento', array('paged' => 1), array('por_pagina' => 6));

	if ($destaques->total()) :
		?>
		<section class="py-12 lg:py-20" id="destaques">
			<div class="container">
				<header class="mb-8 flex flex-wrap items-end justify-between gap-4">
					<h2 class="text-2xl font-bold lg:text-3xl">
						<?php echo esc_html(aw_field('home_destaques_titulo', get_the_ID(), __('Empreendimentos em destaque', 'alfama-web'))); ?>
					</h2>
					<a href="<?php echo esc_url(get_permalink(get_page_by_path('empreendimentos'))); ?>" class="btn-outline">
						<?php esc_html_e('Ver todos', 'alfama-web'); ?>
					</a>
				</header>

				<div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
					<?php echo $destaques->render('template-parts/card-empreendimento'); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php get_template_part('template-parts/section-cta'); ?>
</main>
<?php
get_footer();
