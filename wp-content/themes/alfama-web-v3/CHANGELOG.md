# Changelog

## ADEMI-SE 1.2.0 — 2026-12-28

### Alterado

- Quem somos: coluna de texto com altura máxima (500px; 520px no mobile) e rolagem interna no texto
- Associados: card só com a logo, clicável quando o campo "Link do site" está preenchido; carrossel com 2 / 3 / 4 / 5 / 6 itens (base / 576 / 768 / 992 / 1200px)
- Ex-presidentes (a partir de 768px): foto e texto lado a lado, alternando acima e abaixo da linha do tempo; item que não cabe inteiro mostra só o marco
- `group_ademi_associado.json`: removidos endereço, contatos, Instagram, e-mail e telefone

### Corrigido

- Associados: título cadastrado não aparecia — `noticia-modal.php` sobrescrevia a global `$post`, e a seção lia o campo da notícia em vez do da página

## ADEMI-SE 1.1.0 — 2026-12-22

### Adicionado

- Notícias: card fixo "Ver mais" no fim do carrossel — carrega via AJAX (`ademi_noticias`) os próximos posts no lugar dos atuais e volta ao início. Depois da última página, recomeça pelos mais recentes
- `template-parts/lp/noticia-card.php` — card único para a carga inicial e o AJAX

## ADEMI-SE 1.0.0 — 2026-11-30

LP "Associe-se" a partir do Figma `ADEMI - SE` (desktop `329:1437`, mobile `342:2089`).

### Adicionado

- `page-lp.php` (Template "LP — Associe-se") + `template-parts/lp/*` — uma seção por arquivo
- `inc/ademi.php` — CPTs `equipe` (+ taxonomia `grupo_equipe`), `ex_presidente`, `associado`; menu `rodape_acesso`; tamanhos de imagem; helpers `ademi_icone()`, `ademi_img()`, `ademi_regra()`, `ademi_setas()`, `ademi_swiper_json()`; assets da LP
- `acf-json/group_ademi_*.json` — LP, Opções (identidade/cabeçalho/rodapé), equipe, ex-presidente, associado
- `inc/Forms/handlers/associe-se.php` — formulário da LP no dispatcher do tema
- `assets/css/lp.css`, `assets/js/lp.js`, `assets/css/fonts.css` (Montserrat self-hosted + Gotham via `local()`)
- `assets/img/icons/` — ícones SVG (mesmos sets do Figma: Lucide, Mingcute, Mynaui, Iconify…), herdam `currentColor`
- `wp-content/mu-plugins/ademi-seed.php` — seed único (versionado) com texto e imagens do Figma

### Alterado

- `header.php` / `footer.php` — layout ADEMI (header sobreposto na LP, rodapé em 5 colunas)
- `style.css` — tokens apontados para a paleta ADEMI; container de 1320px no desktop e 50px de respiro no mobile
- Botões flutuantes (associe-se / WhatsApp / Instagram) substituem o WhatsApp flutuante do starter

## 3.0.0 — 2026-09-02

Primeira versão. Reescrita do boilerplate **Alfama WEB v2** ("None Plate"), a
partir do levantamento dos seis projetos em `espelho-tema/` (cassind,
condominial, enkan, kraft, stanza, nova-bairros).

### Mantido da v2

Constantes de caminho, um CSS por página, scaffolding na publicação,
desindexação de staging por convenção de domínio, ACF como camada de conteúdo
com página de Opções do Site, AJAX devolvendo HTML pronto, formulários autorais
com SMTP próprio, grade e breakpoints do Bootstrap dentro do Tailwind,
português no domínio e inglês na infraestrutura.

### Removido

- Toda a herança do Twenty Sixteen: `inc/back-compat.php`, `inc/customizer.php`,
  `inc/template-tags.php`, `genericons/`, `css/ie.css`, `css/ie7.css`,
  `css/ie8.css`, `js/html5.js`, `languages/twentysixteen.pot` e o corpo de
  `twentysixteen_scripts()`
- Bootstrap 5 (o CSS de 232 KB e o JS de 80 KB)
- jQuery 1.11.1
- WOW.js e `animate.min.css`
- Overlay `.loading`, que atrasava o primeiro paint

### Corrigido

- Nonce obrigatório em todo endpoint AJAX, inclusive `nopriv`
- Nenhuma credencial no tema; SMTP e reCAPTCHA por constantes de `wp-config.php`
- `blog_public` filtrado na leitura, sem escrita em option a cada request
- Scaffolding restrito a ambiente de desenvolvimento, com checagem de permissão
  e desligável por `AW_SCAFFOLDING`
- Cache de listagem invalidado em `save_post`, `deleted_post` e `edited_term`
- Seed de termos executado uma vez, com flag em option
- Modelagem versionada: CPTs em PHP e sincronia `acf-json/` ligada
- Uploads validados por extensão real, com teto de 10 MB e limpeza dos temporários
- Redirect pós-envio passando por `wp_validate_redirect()`

### Adicionado

- `functions.php` como bootstrap, com um módulo por responsabilidade em `inc/`
- `AW_Query_Service`, `AW_Ajax_Controller`, `AW_Form_Dispatcher`, `AW_Mailer`,
  `AW_Recaptcha`
- `aw_paginacao_html()` — uma implementação de paginação, usada no SSR e no AJAX
- `app.js` em vanilla ES2018: menu, swiper por data-attribute, filtro com
  debounce e `AbortController`, cascata de taxonomia, formulário por AJAX,
  máscara de telefone e toast
- Acessibilidade: skip link, `aria-*` no menu, foco visível,
  `prefers-reduced-motion`, `aria-live` no contador de resultados
- `.gitignore`, `.editorconfig`, `docs/` e caso de referência completo
