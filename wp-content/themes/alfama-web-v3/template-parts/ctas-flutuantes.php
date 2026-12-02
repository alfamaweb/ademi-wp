<?php
/**
 * Botões flutuantes (lateral direita): associe-se, WhatsApp e Instagram.
 *
 * Cada botão só aparece se o dado existir em Opções do Site:
 *  - associe-se: campo "Botão flutuante — associe-se" (aba Cabeçalho);
 *  - WhatsApp:  número da aba Contato (whatsapp_numero);
 *  - Instagram: rede "Instagram" da aba Redes (ícones).
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

$associado = aw_field('ademi_flut_associado', 'option', array());
$whatsapp  = aw_whatsapp_url('api');
$instagram = ademi_rede_url('instagram');

$botoes = array_filter(array(
	!empty($associado['url']) ? array('url' => $associado['url'], 'rotulo' => $associado['title'] ?: __('Associe-se', 'alfama-web'), 'icone' => 'person', 'mod' => 'azul', 'externo' => false) : null,
	$whatsapp ? array('url' => $whatsapp, 'rotulo' => __('Falar no WhatsApp', 'alfama-web'), 'icone' => 'whatsapp', 'mod' => 'verde', 'externo' => true) : null,
	$instagram ? array('url' => $instagram, 'rotulo' => __('Instagram', 'alfama-web'), 'icone' => 'instagram-mdi', 'mod' => 'amarelo', 'externo' => true) : null,
));

if (!$botoes) {
	return;
}
?>
<ul class="ademi-flutuantes" aria-label="<?php esc_attr_e('Atalhos', 'alfama-web'); ?>">
	<?php foreach ($botoes as $b) : ?>
		<li>
			<a class="ademi-flutuantes__btn ademi-flutuantes__btn--<?php echo esc_attr($b['mod']); ?>" href="<?php echo esc_url($b['url']); ?>"<?php echo $b['externo'] ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
				<span class="sr-only"><?php echo esc_html($b['rotulo']); ?></span>
				<?php ademi_icone($b['icone']); ?>
			</a>
		</li>
	<?php endforeach; ?>
</ul>
