<?php
/**
 * LP — "Galeria dos Ex-Presidentes e Linha do Tempo" (Figma 409:2151 / mobile 450:4751).
 *
 * Desktop: linha do tempo horizontal com foto e texto lado a lado, alternando
 * acima (verde) e abaixo (amarelo) da linha. Cada slide é uma coluna da linha e
 * o texto ocupa a coluna seguinte; a coluna extra do último texto é o
 * padding-right do carrossel (--colunas = slidesPerView + 1, no lp.css). Mobile: um item por vez e seletor
 * de anos entre a foto e o texto. Um único carrossel atende os dois layouts.
 *
 * Campo: lp_ex_titulo. Itens: CPT ex_presidente (título = nome, imagem
 * destacada = retrato, campos periodo/ano_inicio/descricao).
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

$titulo = aw_field('lp_ex_titulo', get_the_ID(), '');

$q = ademi_query('ex_presidente', array(
	'posts_per_page' => 50,
	'meta_key'       => 'ano_inicio', // phpcs:ignore WordPress.DB.SlowDBQuery
	'orderby'        => array('meta_value_num' => 'ASC', 'date' => 'ASC'),
));

if (!$q->have_posts()) {
	return;
}

$itens = array();
while ($q->have_posts()) {
	$q->the_post();
	$itens[] = array(
		'nome'      => get_the_title(),
		'thumb'     => get_post_thumbnail_id(),
		'periodo'   => aw_field('periodo', get_the_ID(), ''),
		'ano'       => aw_field('ano_inicio', get_the_ID(), ''),
		'descricao' => aw_field('descricao', get_the_ID(), ''),
	);
}
wp_reset_postdata();
?>
<section class="ademi-secao ademi-ex" id="ex-presidentes" aria-labelledby="ademi-ex-titulo">
	<div class="container">
		<header class="ademi-cabecalho ademi-cabecalho--linha">
			<div>
				<h2 id="ademi-ex-titulo" class="ademi-titulo"><?php echo esc_html($titulo); ?></h2>
				<?php ademi_regra(); ?>
			</div>
			<?php ademi_setas('ademi-ex', 'ademi-setas--desktop'); ?>
		</header>

		<div class="ademi-ex__wrap">
			<div class="swiper ademi-ex__swiper" data-ademi-ex data-aw-swiper='<?php echo esc_attr(ademi_swiper_json('ademi-ex', array(
				'spaceBetween' => 24,
				'autoHeight'   => true,
				'breakpoints'  => array(
					'768'  => array('slidesPerView' => 2, 'spaceBetween' => 8, 'autoHeight' => false),
					'992'  => array('slidesPerView' => 3, 'spaceBetween' => 8, 'autoHeight' => false),
					'1200' => array('slidesPerView' => 4, 'spaceBetween' => 8, 'autoHeight' => false),
					'1400' => array('slidesPerView' => 5, 'spaceBetween' => 8, 'autoHeight' => false),
				),
			))); ?>'>
				<ol class="swiper-wrapper">
					<?php foreach ($itens as $i => $item) : ?>
						<li class="swiper-slide ademi-ex__item<?php echo $i % 2 ? ' ademi-ex__item--invertido' : ''; ?>">
							<div class="ademi-ex__midia">
								<?php echo ademi_img($item['thumb'], 'ademi-retrato', array('alt' => '', 'sizes' => '(min-width: 768px) 196px, 100vw')); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							</div>
							<span class="ademi-ex__marco ademi-ex__marco--<?php echo $i % 2 ? 'amarelo' : 'verde'; ?>" aria-hidden="true"></span>
							<div class="ademi-ex__texto">
								<h3 class="ademi-ex__periodo">
									<span class="ademi-so-mobile"><?php esc_html_e('Ano:', 'alfama-web'); ?></span>
									<?php echo esc_html($item['periodo']); ?>
								</h3>
								<p class="ademi-ex__desc">
									<strong><?php
									/* translators: %s: nome do ex-presidente. */
									printf(esc_html__('Ex-presidente: %s.', 'alfama-web'), esc_html($item['nome']));
									?></strong>
									<?php echo esc_html($item['descricao']); ?>
								</p>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>

			<nav class="ademi-ex__anos" aria-label="<?php esc_attr_e('Gestões por ano', 'alfama-web'); ?>">
				<?php foreach ($itens as $i => $item) : ?>
					<button type="button" class="ademi-ex__ano<?php echo $i ? '' : ' is-ativo'; ?>" data-ademi-ex-ir="<?php echo esc_attr($i); ?>"<?php echo $i ? '' : ' aria-current="true"'; ?>>
						<span class="ademi-ex__ano-marco" aria-hidden="true"></span>
						<?php echo esc_html($item['ano'] ?: $item['periodo']); ?>
					</button>
				<?php endforeach; ?>
			</nav>
		</div>
	</div>
</section>
