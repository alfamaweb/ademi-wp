<?php
/**
 * Empreendimento único — caso de referência de single de CPT.
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

get_header();

while (have_posts()) :
	the_post();

	$post_id      = get_the_ID();
	$localizacao  = aw_field('localizacao_texto', $post_id, '');
	$diferenciais = aw_field('diferenciais', $post_id, array());
	$galeria      = aw_field('galeria', $post_id, array());
	$video        = aw_video_data(aw_field('video', $post_id, ''));
	$esgotado     = aw_esta_esgotado($post_id);
	$preco        = aw_field('preco_a_partir', $post_id, '');
	?>
	<main id="conteudo">
		<?php
		get_template_part('template-parts/hero', null, array(
			'title'    => get_the_title(),
			'text'     => $localizacao,
			'bg_image' => get_the_post_thumbnail_url($post_id, 'aw-hero'),
		));
		?>

		<section class="py-12 lg:py-20">
			<div class="container">
				<div class="grid gap-10 lg:grid-cols-12">

					<div class="lg:col-span-8">
						<nav class="aw-breadcrumb" aria-label="<?php esc_attr_e('Você está aqui', 'alfama-web'); ?>">
							<a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Início', 'alfama-web'); ?></a>
							<span aria-hidden="true">/</span>
							<a href="<?php echo esc_url(get_permalink(get_page_by_path('empreendimentos'))); ?>">
								<?php esc_html_e('Empreendimentos', 'alfama-web'); ?>
							</a>
							<span aria-hidden="true">/</span>
							<span><?php the_title(); ?></span>
						</nav>

						<div class="aw-prose mt-6">
							<?php the_content(); ?>
						</div>

						<?php if (is_array($diferenciais) && $diferenciais) : ?>
							<h2 class="mt-10 text-xl font-semibold"><?php esc_html_e('Diferenciais', 'alfama-web'); ?></h2>
							<ul class="aw-diferenciais mt-4">
								<?php foreach ($diferenciais as $item) :
									$titulo = is_array($item) ? ($item['titulo'] ?? '') : (string) $item;
									$icone  = is_array($item) ? ($item['icone']['url'] ?? '') : '';

									if (!$titulo) {
										continue;
									}
									?>
									<li>
										<?php if ($icone) : ?>
											<img src="<?php echo esc_url($icone); ?>" alt="" width="24" height="24" loading="lazy" aria-hidden="true">
										<?php endif; ?>
										<span><?php echo esc_html($titulo); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>

						<?php if ($video) : ?>
							<h2 class="mt-10 text-xl font-semibold"><?php esc_html_e('Vídeo', 'alfama-web'); ?></h2>
							<div class="aw-video mt-4">
								<a href="<?php echo esc_url($video['embed']); ?>" data-fancybox class="aw-video-capa">
									<?php if ($video['thumb']) : ?>
										<img src="<?php echo esc_url($video['thumb']); ?>" alt="" loading="lazy">
									<?php endif; ?>
									<span class="aw-video-play" aria-hidden="true"></span>
									<span class="sr-only"><?php esc_html_e('Assistir ao vídeo', 'alfama-web'); ?></span>
								</a>
							</div>
						<?php endif; ?>

						<?php if (is_array($galeria) && $galeria) : ?>
							<h2 class="mt-10 text-xl font-semibold"><?php esc_html_e('Galeria', 'alfama-web'); ?></h2>
							<div class="aw-galeria mt-4">
								<?php foreach ($galeria as $imagem) :
									if (empty($imagem['url'])) {
										continue;
									}
									?>
									<a href="<?php echo esc_url($imagem['url']); ?>" data-fancybox="galeria"
										data-caption="<?php echo esc_attr($imagem['caption'] ?? ''); ?>">
										<img src="<?php echo esc_url($imagem['sizes']['aw-card'] ?? $imagem['url']); ?>"
											alt="<?php echo esc_attr($imagem['alt'] ?? ''); ?>" loading="lazy">
									</a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>

					<aside class="lg:col-span-4">
						<div class="aw-ficha">
							<?php if ($esgotado) : ?>
								<p class="aw-badge aw-badge--esgotado"><?php esc_html_e('100% vendido', 'alfama-web'); ?></p>
							<?php elseif ($preco) : ?>
								<p class="aw-meta"><?php esc_html_e('A partir de', 'alfama-web'); ?></p>
								<p class="aw-preco"><?php echo esc_html($preco); ?></p>
							<?php endif; ?>

							<?php
							$termos = get_the_terms($post_id, 'status_obra');
							if ($termos && !is_wp_error($termos)) :
								?>
								<p class="aw-meta mt-4"><?php esc_html_e('Status da obra', 'alfama-web'); ?></p>
								<p class="font-medium"><?php echo esc_html($termos[0]->name); ?></p>
							<?php endif; ?>

							<?php if (!$esgotado) : ?>
								<div class="mt-6">
									<?php get_template_part('template-parts/form-contato', null, array(
										'titulo'         => __('Quero saber mais', 'alfama-web'),
										'empreendimento' => get_the_title(),
										'compacto'       => true,
									)); ?>
								</div>
							<?php endif; ?>
						</div>
					</aside>
				</div>
			</div>
		</section>
	</main>
	<?php
endwhile;

get_footer();
