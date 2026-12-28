<?php
/**
 * LP — "A história da ADEMI-SE" (Figma 329:1455 / mobile 342:2116).
 *
 * No desktop: texto à esquerda (533px) e imagem à direita (757px). No mobile a
 * imagem sobe para logo abaixo do título — resolvido com grid-template-areas,
 * sem duplicar markup.
 *
 * A coluna tem altura máxima: texto longo rola dentro de .ademi-qs__texto, e
 * os números e o botão ficam sempre visíveis.
 *
 * Campos: lp_qs_titulo, lp_qs_texto, lp_qs_imagem, lp_qs_numeros, lp_qs_botao.
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

$id      = get_the_ID();
$titulo  = aw_field('lp_qs_titulo', $id, '');
$texto   = aw_field('lp_qs_texto', $id, '');
$imagem  = (int) aw_field('lp_qs_imagem', $id, 0);
$numeros = (array) aw_field('lp_qs_numeros', $id, array());
$botao   = aw_field('lp_qs_botao', $id, array());

if (!$titulo && !$texto) {
	return;
}
?>
<section class="ademi-secao ademi-qs" id="quem-somos" aria-labelledby="ademi-qs-titulo">
	<div class="container ademi-qs__grade<?php echo $imagem ? '' : ' ademi-qs__grade--sem-imagem'; ?>">
		<header class="ademi-cabecalho ademi-qs__cabecalho">
			<h2 id="ademi-qs-titulo" class="ademi-titulo"><?php echo esc_html($titulo); ?></h2>
			<?php ademi_regra(); ?>
		</header>

		<?php if ($imagem) : ?>
			<figure class="ademi-qs__midia">
				<?php echo ademi_img($imagem, 'full', array('sizes' => '(min-width: 1400px) 757px, (min-width: 992px) 57vw, 100vw')); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="ademi-faixa" aria-hidden="true"></span>
			</figure>
		<?php endif; ?>

		<div class="ademi-qs__corpo">
			<div class="ademi-prosa ademi-qs__texto" role="region" aria-labelledby="ademi-qs-titulo" tabindex="0"><?php echo wp_kses_post($texto); ?></div>

			<?php if ($numeros) : ?>
				<ul class="ademi-numeros">
					<?php foreach ($numeros as $n) :
						if (empty($n['valor'])) {
							continue;
						}
						?>
						<li>
							<span class="ademi-numeros__valor"><?php ademi_icone($n['icone'] ?: 'building-2-line'); ?><?php echo esc_html($n['valor']); ?></span>
							<span class="ademi-numeros__rotulo"><?php echo esc_html($n['rotulo']); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if (!empty($botao['url'])) : ?>
				<a class="ademi-btn ademi-btn--contorno" href="<?php echo esc_url($botao['url']); ?>"<?php echo !empty($botao['target']) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html($botao['title']); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
