<?php
/**
 * Rodapé do site — ADEMI-SE.
 *
 * Conteúdo vem de Opções do Site (aba "Rodapé ADEMI" e "Redes (ícones)") e
 * dos menus "Menu do rodapé" e "Rodapé — Acesse rápido". Bloco sem conteúdo
 * não é impresso.
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

$logo       = (int) aw_field('ademi_logo_escuro', 'option', 0);
$redes      = (array) aw_field('ademi_redes', 'option', array());
$t_contato  = aw_field('ademi_rod_contato_titulo', 'option', '');
$email      = aw_field('ademi_rod_email', 'option', '');
$telefones  = (array) aw_field('ademi_rod_telefones', 'option', array());
$t_confira  = aw_field('ademi_rod_confira_titulo', 'option', '');
$t_acesso   = aw_field('ademi_rod_acesso_titulo', 'option', '');
$t_local    = aw_field('ademi_rod_local_titulo', 'option', '');
$endereco   = aw_field('ademi_rod_endereco', 'option', '');
$horario    = aw_field('ademi_rod_horario', 'option', '');
$copyright  = aw_field('ademi_rod_copyright', 'option', '');
$politica_t = aw_field('ademi_rod_politica', 'option', '');
$politica_u = get_privacy_policy_url();

$icones = array(
	'instagram' => 'instagram',
	'email'     => 'mail',
	'linkedin'  => 'linkedin',
	'whatsapp'  => 'whatsapp',
	'youtube'   => 'youtube',
);
?>
<footer class="ademi-rodape">
	<div class="container ademi-rodape__grade">

		<div class="ademi-rodape__marca">
			<?php if ($logo) : ?>
				<a href="<?php echo esc_url(home_url('/')); ?>" rel="home" class="ademi-rodape__logo">
					<?php echo ademi_img($logo, 'medium', array('alt' => get_bloginfo('name'), 'sizes' => '162px')); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</a>
			<?php endif; ?>

			<?php if ($redes) : ?>
				<ul class="ademi-redes">
					<?php foreach ($redes as $rede) :
						$tipo = $rede['rede'] ?? '';
						if (empty($rede['url']) || !isset($icones[$tipo])) {
							continue;
						}
						$externo = !in_array($tipo, array('email'), true);
						?>
						<li>
							<a href="<?php echo esc_url(ademi_href_rede($tipo, $rede['url'])); ?>"<?php echo $externo ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
								<span class="sr-only"><?php echo esc_html(ucfirst($tipo)); ?></span>
								<?php ademi_icone($icones[$tipo]); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<?php if ($t_contato && ($email || $telefones)) : ?>
			<div class="ademi-rodape__col ademi-rodape__col--contato">
				<h2 class="ademi-rodape__titulo"><?php ademi_icone('user-talk'); ?><?php echo esc_html($t_contato); ?></h2>
				<p class="ademi-rodape__contato">
					<?php if ($email) : ?>
						<span><?php esc_html_e('Email:', 'alfama-web'); ?></span>
						<a href="mailto:<?php echo esc_attr($email); ?>"><strong><?php echo esc_html($email); ?></strong></a><br>
					<?php endif; ?>
					<?php if ($telefones) : ?>
						<span><?php esc_html_e('Telefones:', 'alfama-web'); ?></span>
						<?php foreach ($telefones as $i => $tel) :
							if (empty($tel['numero'])) {
								continue;
							}
							echo $i ? '<br>' : ' ';
							?><a href="<?php echo esc_url(ademi_href_rede('telefone', $tel['numero'])); ?>"><strong><?php echo esc_html($tel['numero']); ?></strong></a><?php
						endforeach; ?>
					<?php endif; ?>
				</p>
			</div>
		<?php endif; ?>

		<?php foreach (array('rodape' => array($t_confira, 'doc-symlink'), 'rodape_acesso' => array($t_acesso, 'ads-click')) as $local => $col) :
			if (!has_nav_menu($local)) {
				continue;
			}
			?>
			<nav class="ademi-rodape__col ademi-rodape__col--menu" aria-label="<?php echo esc_attr($col[0]); ?>">
				<?php if ($col[0]) : ?>
					<h2 class="ademi-rodape__titulo"><?php ademi_icone($col[1]); ?><?php echo esc_html($col[0]); ?></h2>
				<?php endif; ?>
				<?php
				wp_nav_menu(array(
					'theme_location' => $local,
					'container'      => false,
					'menu_class'     => 'ademi-rodape__links',
					'depth'          => 1,
					'fallback_cb'    => false,
				));
				?>
			</nav>
		<?php endforeach; ?>

		<?php if ($endereco || $horario) : ?>
			<div class="ademi-rodape__col ademi-rodape__col--local">
				<?php if ($t_local) : ?>
					<h2 class="ademi-rodape__titulo"><?php ademi_icone('location'); ?><?php echo esc_html($t_local); ?></h2>
				<?php endif; ?>
				<address class="ademi-rodape__endereco">
					<?php echo nl2br(esc_html($endereco)); ?>
					<?php if ($horario) : ?>
						<br><strong><?php echo esc_html($horario); ?></strong>
					<?php endif; ?>
				</address>
			</div>
		<?php endif; ?>
	</div>

	<div class="ademi-rodape__legal">
		<div class="container ademi-rodape__legal-barra">
			<p>
				@<?php echo esc_html(wp_date('Y')); ?> - <?php echo esc_html($copyright); ?>
				<?php if ($politica_u && $politica_t) : ?>
					<a href="<?php echo esc_url($politica_u); ?>"><?php echo esc_html($politica_t); ?></a>
				<?php endif; ?>
			</p>
			<a class="ademi-rodape__credito" href="https://alfamaweb.com.br" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e('Produzido pela', 'alfama-web'); ?>
				<img src="<?php echo esc_url(AW_IMG . 'logo-alfamaweb-cor.png'); ?>" alt="Alfama Web" width="95" height="12" loading="lazy" decoding="async">
			</a>
		</div>
	</div>
</footer>

<?php get_template_part('template-parts/ctas-flutuantes'); ?>
<?php get_template_part('template-parts/form-feedback'); ?>

<?php wp_footer(); ?>
</body>
</html>
