<?php
/**
 * LP — "Notícias e Novidades" (Figma 407:1803 / mobile 497:1065).
 *
 * Últimos posts publicados. Card: imagem destacada, título e link. O clique
 * abre a notícia em modal (não há página interna — ver inc/ademi.php); o link
 * ?noticia={slug} abre o modal direto, inclusive para notícias fora da lista.
 *
 * Campos: lp_not_eyebrow, lp_not_titulo, lp_not_quantidade, lp_not_cta.
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

$id      = get_the_ID();
$eyebrow = aw_field('lp_not_eyebrow', $id, '');
$titulo  = aw_field('lp_not_titulo', $id, '');
$qtd     = max(1, (int) aw_field('lp_not_quantidade', $id, 6));
$cta     = aw_field('lp_not_cta', $id, '');

$q = new WP_Query(array(
	'post_type'           => 'post',
	'posts_per_page'      => $qtd,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
));

if (!$q->have_posts()) {
	return;
}

$ids     = wp_list_pluck($q->posts, 'ID');
$pedida  = ademi_noticia_pedida();
$modais  = $pedida ? array_unique(array_merge($ids, array($pedida->ID))) : $ids;
?>
<section class="ademi-secao ademi-not ademi-brilho" id="noticias" aria-labelledby="ademi-not-titulo">
	<div class="container">
		<header class="ademi-cabecalho ademi-cabecalho--linha">
			<div>
				<?php if ($eyebrow) : ?>
					<p class="ademi-not__eyebrow"><span class="ademi-not__traco"></span><?php echo esc_html($eyebrow); ?><span class="ademi-not__traco ademi-not__traco--amarelo"></span></p>
				<?php endif; ?>
				<h2 id="ademi-not-titulo" class="ademi-titulo"><?php echo esc_html($titulo); ?></h2>
			</div>
			<?php ademi_setas('ademi-not', 'ademi-setas--desktop'); ?>
		</header>

		<div class="swiper" data-aw-swiper='<?php echo esc_attr(ademi_swiper_json('ademi-not', array(
			'spaceBetween' => 30,
			'breakpoints'  => array('768' => array('slidesPerView' => 2), '1200' => array('slidesPerView' => 3)),
		))); ?>'>
			<ul class="swiper-wrapper">
				<?php while ($q->have_posts()) : $q->the_post(); ?>
					<li class="swiper-slide">
						<article class="ademi-noticia">
							<?php if (has_post_thumbnail()) : ?>
								<?php the_post_thumbnail('ademi-card', array('class' => 'ademi-noticia__img', 'loading' => 'lazy', 'alt' => '', 'sizes' => '(min-width: 1200px) 420px, (min-width: 768px) 50vw, 100vw')); ?>
							<?php endif; ?>
							<span class="ademi-noticia__overlay" aria-hidden="true"></span>
							<h3 class="ademi-noticia__titulo">
								<a href="<?php echo esc_url(ademi_noticia_url(get_the_ID())); ?>" class="ademi-noticia__link" data-ademi-noticia="<?php the_ID(); ?>" aria-haspopup="dialog"><?php the_title(); ?></a>
							</h3>
							<?php if ($cta) : ?>
								<span class="ademi-noticia__cta" aria-hidden="true"><?php ademi_icone('expand'); ?><?php echo esc_html($cta); ?></span>
							<?php endif; ?>
						</article>
					</li>
				<?php endwhile; wp_reset_postdata(); ?>
			</ul>
		</div>

		<?php ademi_setas('ademi-not', 'ademi-setas--mobile'); ?>
	</div>

	<?php foreach ($modais as $pid) {
		get_template_part('template-parts/lp/noticia-modal', null, array('post_id' => $pid));
	} ?>

	<dialog class="ademi-modal-noticia" data-ademi-modal-noticia aria-labelledby="ademi-modal-noticia-titulo"<?php echo $pedida ? ' data-abrir="' . esc_attr($pedida->ID) . '"' : ''; ?>>
		<button type="button" class="ademi-modal-noticia__fechar" data-ademi-modal-fechar>
			<span class="sr-only"><?php esc_html_e('Fechar notícia', 'alfama-web'); ?></span>
			<?php ademi_icone('close'); ?>
		</button>
		<div class="ademi-modal-noticia__conteudo" data-ademi-modal-conteudo></div>
		<p class="ademi-modal-noticia__aviso" role="status" aria-live="polite" hidden><?php esc_html_e('Link copiado!', 'alfama-web'); ?></p>
	</dialog>
</section>
