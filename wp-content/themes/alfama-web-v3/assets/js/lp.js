/**
 * LP — Associe-se. Comportamentos específicos da página; o Swiper em si é
 * iniciado pelo app.js a partir de data-aw-swiper.
 *
 *  - Equipe: seletor de grupo alterna o painel e as setas do cabeçalho
 *    passam a controlar o carrossel visível.
 *  - Ex-presidentes: seletor de anos (mobile) sincronizado com o carrossel.
 *  - Notícias: modal e card "Ver mais" (próximos posts via AJAX).
 *  - AdemiCast: vídeo em <dialog>, com o iframe criado só no clique.
 */
(function () {
	'use strict';

	function $(s, ctx) { return (ctx || document).querySelector(s); }
	function $$(s, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(s)); }

	/* Equipe ------------------------------------------------------------ */
	function iniciarEquipe() {
		var secao = $('#equipe');
		if (!secao) { return; }

		var paineis = $$('[data-ademi-eq-painel]', secao);
		var select = $('[data-ademi-eq-grupo]', secao);
		var prev = $('.ademi-eq-prev', secao);
		var next = $('.ademi-eq-next', secao);

		function ativo() {
			var p = paineis.filter(function (el) { return !el.hidden; })[0];
			var sw = p ? $('.swiper', p) : null;
			return sw && sw.swiper ? sw.swiper : null;
		}

		function atualizarSetas() {
			var sw = ativo();
			if (!sw || !prev || !next) { return; }
			var trava = sw.isLocked;
			prev.hidden = next.hidden = !!trava;
			prev.disabled = sw.isBeginning;
			next.disabled = sw.isEnd;
		}

		paineis.forEach(function (p) {
			var sw = $('.swiper', p);
			if (sw && sw.swiper) {
				sw.swiper.on('slideChange resize lock unlock', atualizarSetas);
			}
		});

		if (prev) { prev.addEventListener('click', function () { var sw = ativo(); if (sw) { sw.slidePrev(); } }); }
		if (next) { next.addEventListener('click', function () { var sw = ativo(); if (sw) { sw.slideNext(); } }); }

		if (select) {
			select.addEventListener('change', function () {
				paineis.forEach(function (p) {
					p.hidden = p.getAttribute('data-ademi-eq-painel') !== select.value;
				});
				var sw = ativo();
				if (sw) { sw.update(); sw.slideTo(0, 0); }
				atualizarSetas();
			});
		}

		atualizarSetas();
	}

	/* Ex-presidentes ---------------------------------------------------- */
	function iniciarExPresidentes() {
		var el = $('[data-ademi-ex]');
		if (!el || !el.swiper) { return; }

		var sw = el.swiper;
		var anos = $$('[data-ademi-ex-ir]');
		var nav = $('.ademi-ex__anos');

		function marcar() {
			anos.forEach(function (b, i) {
				var on = i === sw.activeIndex;
				b.classList.toggle('is-ativo', on);
				if (on) {
					b.setAttribute('aria-current', 'true');
					if (nav && nav.scrollWidth > nav.clientWidth) {
						nav.scrollTo({ left: b.offsetLeft - (nav.clientWidth - b.offsetWidth) / 2, behavior: 'smooth' });
					}
				} else {
					b.removeAttribute('aria-current');
				}
			});
		}

		anos.forEach(function (b) {
			b.addEventListener('click', function () {
				sw.slideTo(parseInt(b.getAttribute('data-ademi-ex-ir'), 10));
			});
		});

		sw.on('slideChange', marcar);
		marcar();

		// Tablet/desktop: o texto ocupa a coluna seguinte à da foto. Só mostra quem
		// cabe inteiro (foto + texto); os vizinhos ficam só com o marco da linha.
		function ocultarCortados() {
			var n = Number(sw.params.slidesPerView) || 1;
			sw.slides.forEach(function (slide, i) {
				var cabe = i >= sw.activeIndex && i < sw.activeIndex + n;
				slide.classList.toggle('is-cortado', n > 1 && !cabe);
			});
		}

		sw.on('slideChange resize breakpoint', ocultarCortados);
		ocultarCortados();
	}

	/* AdemiCast --------------------------------------------------------- */
	function iniciarVideo() {
		var link = $('[data-ademi-video]');
		var dialog = $('[data-ademi-video-dialog]');
		if (!link || !dialog || typeof dialog.showModal !== 'function') { return; }

		var frame = $('.ademi-video__frame', dialog);

		function fechar() {
			dialog.close();
		}

		link.addEventListener('click', function (e) {
			e.preventDefault();
			var iframe = document.createElement('iframe');
			iframe.src = link.getAttribute('data-ademi-video');
			iframe.title = dialog.getAttribute('aria-label') || '';
			iframe.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
			iframe.allowFullscreen = true;
			frame.appendChild(iframe);
			dialog.showModal();
		});

		dialog.addEventListener('close', function () {
			frame.innerHTML = '';
			link.focus();
		});

		dialog.addEventListener('click', function (e) {
			if (e.target === dialog) { fechar(); }
		});

		var btn = $('[data-ademi-video-fechar]', dialog);
		if (btn) { btn.addEventListener('click', fechar); }
	}

	/* Notícias em modal -------------------------------------------------- */
	function iniciarNoticias() {
		var dialog = $('[data-ademi-modal-noticia]');
		if (!dialog || typeof dialog.showModal !== 'function') { return; }

		var conteudo = $('[data-ademi-modal-conteudo]', dialog);
		var aviso = $('.ademi-modal-noticia__aviso', dialog);
		var origem = null;

		function urlSemNoticia() {
			var u = new URL(window.location.href);
			u.searchParams.delete('noticia');
			return u.pathname + u.search + u.hash;
		}

		function abrir(id, gatilho) {
			var tpl = document.getElementById('ademi-noticia-' + id);
			if (!tpl) { return false; }

			origem = gatilho || null;
			conteudo.innerHTML = '';
			conteudo.appendChild(tpl.content.cloneNode(true));

			var titulo = $('[data-ademi-modal-titulo]', conteudo);
			if (titulo) { titulo.id = 'ademi-modal-noticia-titulo'; }

			var u = new URL(window.location.href);
			u.searchParams.set('noticia', tpl.getAttribute('data-slug'));
			history.replaceState(null, '', u.pathname + u.search + u.hash);

			dialog.showModal();
			var corpo = $('.ademi-modal-noticia__texto', conteudo);
			if (corpo) { corpo.scrollTop = 0; }
			return true;
		}

		function fechar() {
			if (!dialog.open) { return; }
			dialog.classList.add('is-saindo');
			setTimeout(function () {
				dialog.classList.remove('is-saindo');
				dialog.close();
			}, 200);
		}

		// Delegado: os cards são trocados pelo "Ver mais".
		$('#noticias').addEventListener('click', function (e) {
			var link = e.target.closest('[data-ademi-noticia]');
			if (!link || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.button === 1) { return; }
			if (abrir(link.getAttribute('data-ademi-noticia'), link)) { e.preventDefault(); }
		});

		dialog.addEventListener('close', function () {
			conteudo.innerHTML = '';
			history.replaceState(null, '', urlSemNoticia());
			if (origem) { origem.focus(); }
		});

		// Esc já fecha o <dialog>; o clique no fundo também fecha.
		dialog.addEventListener('click', function (e) {
			if (e.target === dialog) { fechar(); }
		});

		$('[data-ademi-modal-fechar]', dialog).addEventListener('click', fechar);

		// Compartilhar: Web Share API no celular; copia o link no desktop.
		dialog.addEventListener('click', function (e) {
			var btn = e.target.closest('[data-ademi-compartilhar]');
			if (!btn) { return; }

			var url = btn.getAttribute('data-ademi-compartilhar');

			if (navigator.share) {
				navigator.share({ title: btn.getAttribute('data-titulo'), url: url }).catch(function () {});
				return;
			}

			if (navigator.clipboard) {
				navigator.clipboard.writeText(url).then(function () {
					aviso.hidden = false;
					setTimeout(function () { aviso.hidden = true; }, 2500);
				});
			}
		});

		// Link compartilhado (?noticia=slug): abre direto.
		var pedida = dialog.getAttribute('data-abrir');
		if (pedida) {
			var secao = $('#noticias');
			if (secao) { secao.scrollIntoView(); }
			abrir(pedida, null);
		}
	}

	/* Notícias: card "Ver mais" ------------------------------------------ */
	function iniciarVerMais() {
		var secao = $('#noticias');
		var btn = $('[data-ademi-vermais]', secao || document);
		if (!secao || !btn || !window.AW) { return; }

		var AW = window.AW;
		var el = $('.swiper', secao);
		var lista = $('.swiper-wrapper', el);
		var slideMais = btn.closest('[data-ademi-vermais-slide]');
		var erro = $('[data-ademi-vermais-erro]', slideMais);
		var semMovimento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		var VOLTA = semMovimento ? 0 : 800; // ms; o fade em lp.css (.is-trocando) acompanha
		var carregando = false;

		function buscar() {
			var body = new FormData();
			body.set('action', 'ademi_noticias');
			body.set('nonce', AW.nonce || '');
			body.set('lp', btn.getAttribute('data-lp'));
			body.set('pagina', btn.getAttribute('data-pagina'));

			return fetch(AW.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: body })
				.then(function (r) { return r.json(); })
				.then(function (r) {
					if (!r || !r.success || !r.data.cards) { throw new Error('ademi_noticias'); }
					return r.data;
				});
		}

		function trocar(dados) {
			var tmp = document.createElement('div');

			// Modais dos novos posts (um deles pode já existir, via ?noticia=).
			tmp.innerHTML = dados.modais;
			$$('template', tmp).forEach(function (tpl) {
				if (!document.getElementById(tpl.id)) { secao.appendChild(tpl); }
			});

			tmp.innerHTML = dados.cards;
			var novos = Array.prototype.slice.call(tmp.children);

			Array.prototype.slice.call(lista.children).forEach(function (li) {
				if (li !== slideMais) { li.remove(); }
			});
			novos.forEach(function (li, i) {
				$('.ademi-noticia', li).style.setProperty('--ademi-i', String(i));
				lista.insertBefore(li, slideMais);
			});

			btn.setAttribute('data-pagina', String(dados.proxima));

			el.classList.remove('is-trocando');
			if (el.swiper) {
				el.swiper.update();
				el.swiper.slideTo(0, 0);
				// Mesma quantidade de slides não dispara o evento: força o módulo
				// de acessibilidade a rotular os novos.
				el.swiper.emit('slidesLengthChange');
			}

			// O botão clicado ficou fora da tela: o foco segue para a 1ª notícia nova.
			var link = $('[data-ademi-noticia]', novos[0]);
			if (link) { link.focus({ preventScroll: true }); }

			// Entrada dos cards com a mesma animação da página (fade + subida).
			void lista.offsetWidth;
			novos.forEach(function (li) { $('.ademi-noticia', li).classList.add('is-visivel'); });
		}

		function estado(ocupado) {
			carregando = ocupado;
			btn.classList.toggle('is-carregando', ocupado);
			btn.setAttribute('aria-disabled', String(ocupado));
			lista.setAttribute('aria-busy', String(ocupado));
		}

		btn.addEventListener('click', function (e) {
			// defaultPrevented: o Swiper cancela o clique que encerra um arraste.
			if (carregando || e.defaultPrevented) { return; }

			erro.textContent = '';
			estado(true);

			buscar().then(function (dados) {
				el.classList.add('is-trocando');
				if (el.swiper) { el.swiper.slideTo(0, VOLTA); }

				setTimeout(function () {
					trocar(dados);
					estado(false);
				}, VOLTA);
			}).catch(function () {
				erro.textContent = AW.i18n.erroGenerico;
				estado(false);
			});
		});
	}

	/* Animações de entrada ---------------------------------------------- */
	var ANIMA = [
		'.ademi-qs__cabecalho', '.ademi-qs__midia', '.ademi-qs__corpo',
		'.ademi-ben', '.ademi-ben .ademi-cabecalho', '.ademi-ben__card',
		'.ademi-cast .ademi-cabecalho', '.ademi-cast__card',
		'.ademi-eq .ademi-cabecalho', '.ademi-pessoa', '.ademi-eq .ademi-dots',
		'.ademi-ex .ademi-cabecalho', '.ademi-ex__item', '.ademi-ex__anos',
		'.ademi-not .ademi-cabecalho', '.ademi-noticia',
		'.ademi-ass', '.ademi-ass .ademi-cabecalho', '.ademi-assoc',
		'.ademi-form', '.ademi-form .ademi-cabecalho', '.ademi-form__texto', '.ademi-form__campos'
	].join(',');

	// Itens de carrossel/grade entram em cascata (índice dentro da "página" visível).
	var CASCATA = '.ademi-ben__card, .ademi-pessoa, .ademi-ex__item, .ademi-noticia, .ademi-assoc';

	function iniciarAnimacoes() {
		var html = document.documentElement;
		window.ademiAnima = true;

		if (!html.classList.contains('ademi-anima-on')) { return; }

		var alvos = $$(ANIMA);

		$$(CASCATA).forEach(function (el) {
			var slide = el.closest('.swiper-slide') || el;
			var irmaos = slide.parentElement ? Array.prototype.slice.call(slide.parentElement.children) : [slide];
			el.style.setProperty('--ademi-i', String(irmaos.indexOf(slide) % 6));
		});

		if (!('IntersectionObserver' in window)) {
			alvos.forEach(function (el) { el.classList.add('is-visivel'); });
			return;
		}

		var io = new IntersectionObserver(function (entradas) {
			entradas.forEach(function (e) {
				if (e.isIntersecting) {
					e.target.classList.add('is-visivel');
					io.unobserve(e.target);
				}
			});
		}, { rootMargin: '0px 0px -10% 0px', threshold: 0.1 });

		alvos.forEach(function (el) { io.observe(el); });

		// Ao navegar o carrossel (setas) ou trocar de grupo, revela tudo sem
		// cascata — slides que entram por arraste já são pegos pelo observer.
		$$('[data-ademi-eq-grupo]').forEach(function (sel) {
			sel.addEventListener('change', function () { revelarTudo($('#equipe')); });
		});
		$$('.ademi-seta').forEach(function (btn) {
			btn.addEventListener('click', function () { revelarTudo(btn.closest('.ademi-secao')); });
		});

		function revelarTudo(ctx) {
			if (!ctx) { return; }
			$$(CASCATA, ctx).forEach(function (el) {
				el.style.setProperty('--ademi-i', '0');
				el.classList.add('is-visivel');
				io.unobserve(el);
			});
		}
	}

	function iniciar() {
		iniciarEquipe();
		iniciarExPresidentes();
	}

	iniciarVideo();
	iniciarNoticias();
	iniciarVerMais();
	iniciarAnimacoes();

	// O Swiper vem do rodapé e o app.js o inicia no DOMContentLoaded/load.
	if (document.readyState === 'complete') {
		iniciar();
	} else {
		window.addEventListener('load', iniciar);
	}
})();
