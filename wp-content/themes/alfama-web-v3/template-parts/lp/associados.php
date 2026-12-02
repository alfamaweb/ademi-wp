<?php
/**
 * LP — "Conheça alguns dos nossos Associados" (Figma 329:1456 / mobile 342:2325).
 *
 * Campo: lp_ass_titulo. Itens: CPT associado (título = nome, imagem destacada
 * = logo, campos endereco/contatos/instagram/email/telefone/site).
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

$titulo = aw_field('lp_ass_titulo', get_the_ID(), '');
$q      = ademi_query('associado');

if (!$q->have_posts()) {
	return;
}

$canais = array(
	'instagram' => array('icone' => 'instagram', 'rotulo' => 'Instagram'),
	'email'     => array('icone' => 'mail', 'rotulo' => 'E-mail'),
	'telefone'  => array('icone' => 'call', 'rotulo' => __('Telefone', 'alfama-web')),
	'site'      => array('icone' => 'link', 'rotulo' => __('Site', 'alfama-web')),
);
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
			'spaceBetween' => 30,
			'breakpoints'  => array('768' => array('slidesPerView' => 2), '1200' => array('slidesPerView' => 4)),
		))); ?>'>
			<ul class="swiper-wrapper">
				<?php while ($q->have_posts()) : $q->the_post();
					$pid      = get_the_ID();
					$endereco = aw_field('endereco', $pid, '');
					$contatos = aw_field('contatos', $pid, '');
					?>
					<li class="swiper-slide ademi-assoc">
						<div class="ademi-assoc__topo">
							<span class="ademi-assoc__logo">
								<?php if (has_post_thumbnail()) : ?>
									<?php the_post_thumbnail('thumbnail', array('loading' => 'lazy', 'alt' => get_the_title())); ?>
								<?php endif; ?>
							</span>
							<div>
								<h3 class="ademi-assoc__nome"><?php the_title(); ?></h3>
								<?php if ($contatos) : ?>
									<a class="ademi-assoc__contatos" href="<?php echo esc_url($contatos); ?>" target="_blank" rel="noopener noreferrer"><?php ademi_icone('contacts'); ?><?php esc_html_e('Contatos', 'alfama-web'); ?></a>
								<?php endif; ?>
							</div>
						</div>

						<?php if ($endereco) : ?>
							<p class="ademi-assoc__endereco"><?php echo esc_html($endereco); ?></p>
						<?php endif; ?>

						<ul class="ademi-assoc__canais">
							<?php foreach ($canais as $campo => $c) :
								$valor = aw_field($campo, $pid, '');
								if (!$valor) {
									continue;
								}
								$externo = in_array($campo, array('instagram', 'site'), true);
								?>
								<li>
									<a href="<?php echo esc_url(ademi_href_rede($campo, $valor)); ?>"<?php echo $externo ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
										<span class="sr-only"><?php echo esc_html($c['rotulo'] . ' — ' . get_the_title()); ?></span>
										<?php ademi_icone($c['icone']); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</li>
				<?php endwhile; wp_reset_postdata(); ?>
			</ul>
		</div>

		<?php ademi_setas('ademi-ass', 'ademi-setas--mobile ademi-setas--claras'); ?>
	</div>
</section>
