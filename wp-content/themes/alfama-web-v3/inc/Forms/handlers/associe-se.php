<?php
/**
 * Formulário "Associe-se" da LP.
 *
 * Segurança (nonce, honeypot, reCAPTCHA), redirect e feedback vêm do
 * AW_Form_Dispatcher. Destinatário: "E-mail de contato" das Opções do Site
 * (filtro aw_form_destinatario).
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

add_action('init', 'ademi_registrar_form_associe_se');
function ademi_registrar_form_associe_se()
{
	AW_Form_Dispatcher::registrar('associe-se', array(
		'handler' => 'ademi_handler_associe_se',
		'campos'  => array(
			'nome'     => __('Nome completo', 'alfama-web'),
			'email'    => __('E-mail', 'alfama-web'),
			'celular'  => __('Celular', 'alfama-web'),
			'mensagem' => __('Mensagem', 'alfama-web'),
		),
		'obrigatorios' => array(
			'nome'    => __('Nome completo', 'alfama-web'),
			'email'   => __('E-mail', 'alfama-web'),
			'celular' => __('Celular', 'alfama-web'),
		),
		'anexos' => false,
	));
}

/**
 * @param array    $dados  Campos já higienizados pelo dispatcher.
 * @param string[] $anexos Sempre vazio neste formulário.
 * @return bool|WP_Error
 */
function ademi_handler_associe_se($dados, $anexos)
{
	if (!is_email($dados['email'])) {
		return new WP_Error('aw_email', __('O e-mail informado não parece válido.', 'alfama-web'));
	}

	$corpo = aw_email_shell(
		__('Novo interesse em associação', 'alfama-web'),
		aw_email_secao(__('Dados do interessado', 'alfama-web'))
		. aw_email_tabela(array(
			__('Nome', 'alfama-web')    => $dados['nome'],
			__('E-mail', 'alfama-web')  => $dados['email'],
			__('Celular', 'alfama-web') => $dados['celular'],
		))
		. aw_email_secao(__('Mensagem', 'alfama-web'))
		. aw_email_tabela(array(
			__('Mensagem', 'alfama-web') => $dados['mensagem'],
		))
	);

	$assunto = sprintf(
		/* translators: 1: nome do site, 2: nome de quem enviou. */
		__('[%1$s] Quero me associar — %2$s', 'alfama-web'),
		get_bloginfo('name'),
		$dados['nome']
	);

	return AW_Mailer::enviar(AW_Mailer::destinatario(), $assunto, $corpo, $anexos, $dados['email']);
}
