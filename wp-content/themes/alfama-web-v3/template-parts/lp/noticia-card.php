<?php
/**
 * Slide de uma notícia no carrossel da LP (Figma 407:1803).
 *
 * Usado na carga inicial (lp/noticias.php) e na resposta AJAX do card
 * "Ver mais" (ademi_ajax_noticias), para o card nunca divergir entre as duas.
 *
 * @param array $args {
 *     @type int    $post_id ID do post.
 *     @type string $cta     Texto do rodapé do card (lp_not_cta).
 * }
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

$post_id = (int) ($args['post_id'] ?? 0);
$cta     = $args['cta'] ?? '';

if (!$post_id) {
	return;
}
?>
<li class="swiper-slide">
	<article class="ademi-noticia">
		<?php echo get_the_post_thumbnail($post_id, 'ademi-card', array('class' => 'ademi-noticia__img', 'loading' => 'lazy', 'alt' => '', 'sizes' => '(min-width: 1200px) 420px, (min-width: 768px) 50vw, 100vw')); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<span class="ademi-noticia__overlay" aria-hidden="true"></span>
		<h3 class="ademi-noticia__titulo">
			<a href="<?php echo esc_url(ademi_noticia_url($post_id)); ?>" class="ademi-noticia__link" data-ademi-noticia="<?php echo esc_attr($post_id); ?>" aria-haspopup="dialog"><?php echo wp_kses_post(get_the_title($post_id)); ?></a>
		</h3>
		<?php if ($cta) : ?>
			<span class="ademi-noticia__cta" aria-hidden="true"><?php ademi_icone('expand'); ?><?php echo esc_html($cta); ?></span>
		<?php endif; ?>
	</article>
</li>
