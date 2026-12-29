<?php
/**
 * Conteúdo de uma notícia para o modal (Figma "Pop-up Notícia" 434:4337).
 *
 * Impresso dentro de <template> — não renderiza nem baixa imagem até o modal
 * abrir. O lp.js clona o template para dentro do <dialog>.
 *
 * @param array $args {
 *     @type int $post_id ID do post.
 * }
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

// Não usar $post aqui: em template-part ela é a global do WP, e trocá-la faz as
// seções seguintes da LP lerem os campos da notícia em vez dos da página.
$noticia = get_post($args['post_id'] ?? 0);

if (!$noticia) {
	return;
}

$url       = ademi_noticia_url($noticia);
$titulo    = get_the_title($noticia);
$instagram = ademi_rede_url('instagram');
$whatsapp  = 'https://wa.me/?text=' . rawurlencode($titulo . ' — ' . $url);
?>
<template id="ademi-noticia-<?php echo esc_attr($noticia->ID); ?>" data-slug="<?php echo esc_attr($noticia->post_name); ?>">
	<div class="ademi-modal-noticia__grade">
		<figure class="ademi-modal-noticia__midia">
			<?php echo get_the_post_thumbnail($noticia, 'large', array('alt' => '', 'sizes' => '(min-width: 992px) 492px, 100vw')); // phpcs:ignore WordPress.Security.EscapeOutput ?>

			<ul class="ademi-modal-noticia__compartilhe" aria-label="<?php esc_attr_e('Compartilhe', 'alfama-web'); ?>">
				<li>
					<a href="<?php echo esc_url($whatsapp); ?>" target="_blank" rel="noopener noreferrer">
						<span class="sr-only"><?php esc_html_e('Compartilhar no WhatsApp', 'alfama-web'); ?></span>
						<?php ademi_icone('whatsapp'); ?>
					</a>
				</li>
				<?php if ($instagram) : ?>
					<li>
						<a href="<?php echo esc_url($instagram); ?>" target="_blank" rel="noopener noreferrer">
							<span class="sr-only"><?php esc_html_e('Instagram da ADEMI-SE', 'alfama-web'); ?></span>
							<?php ademi_icone('instagram'); ?>
						</a>
					</li>
				<?php endif; ?>
				<li>
					<button type="button" data-ademi-compartilhar="<?php echo esc_url($url); ?>" data-titulo="<?php echo esc_attr($titulo); ?>">
						<span class="sr-only"><?php esc_html_e('Compartilhar ou copiar link', 'alfama-web'); ?></span>
						<?php ademi_icone('share-box'); ?>
					</button>
				</li>
			</ul>
		</figure>

		<div class="ademi-modal-noticia__texto">
			<h2 class="ademi-modal-noticia__titulo" data-ademi-modal-titulo><?php echo esc_html($titulo); ?></h2>
			<?php ademi_regra(); ?>
			<div class="ademi-modal-noticia__corpo ademi-prosa">
				<?php echo apply_filters('the_content', $noticia->post_content); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		</div>
	</div>
</template>
