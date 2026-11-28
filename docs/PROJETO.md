# AssistaAqui — Organização do projeto

Site para os alunos da sala no SENAI assistirem filmes, séries e animes.
**Stack:** Laravel 12 (PHP 8.2) + Blade + Eloquent + SQLite (`database/database.sqlite`) + Bulma 1.0.4. **Sem JavaScript.**
**Design:** UX/UI inspirado na Netflix (padrões de navegação), com identidade própria: nada de logo,
nome, vermelho ou fonte da Netflix.
**Paleta:** preto (fundo), laranja (botão principal / logo, no lugar do vermelho), amarelo (hover e
destaques), azul (links, foco do teclado, item ativo).
**Logo:** esfera de 1 estrela (`public/img/logo-esfera.png`) + "AssistaAqui".

---

## Design estilo Netflix (o que copiamos é o *jeito de navegar*)

### Navbar (todas as páginas)
- Fixa no topo, fundo em degradê preto → transparente (sem JS não dá para escurecer ao rolar, o degradê resolve)
- Esquerda: logo + links **Início · Filmes · Séries · Animes** (`/?tipo=filme` etc.), o ativo em amarelo
- Direita: campo de busca com ícone de lupa

### Vitrine (`/`)
1. **Banner de destaque (hero)**: ocupa ~70% da altura da tela. Imagem larga do título marcado como destaque,
   degradê preto de baixo para cima e da esquerda, nome grande, ano · tipo · classificação,
   sinopse de até 3 linhas, botões **▶ Assistir** (laranja) e **Episódios** (cinza translúcido)
2. **Fileiras horizontais**, uma embaixo da outra: *Adicionados recentemente*, *Filmes*, *Séries*, *Animes*
   - Título da fileira à esquerda; cards rolam para o lado (`overflow-x: auto` + `scroll-snap`), barra de rolagem fina
   - Card = capa 16:9 com o nome; no hover/foco: cresce 1.1×, borda amarela, sombra e aparece uma faixa com ▶ + ano + tipo
3. **Com busca (`/?q=...`) ou filtro (`/?tipo=...`)**: o banner some e vira uma **grade** de cards
   ("Resultados para *naruto*"). Sem resultado: "Nada encontrado para *xyz*" + link "Ver tudo"

### Assistir (`/assistir/{titulo}/{episodio?}`)
- Fundo preto, botão **← Início** no canto superior esquerdo
- Player grande (`<video controls>` ou `<iframe>` para vídeo externo), largura máxima ~1280 px
- Abaixo: nome do título, *T1:E3 Nome do episódio*, ano · tipo · classificação, sinopse
- **Rodapé de episódios** (estilo lista da Netflix, mas em fileira): abas de temporada como links
  (`?temporada=2`), cards com miniatura, número, nome e duração; o episódio atual com borda laranja
  e etiqueta "Assistindo"
- Filme (1 episódio só): sem rodapé, aparece a fileira "Você também pode gostar" (mesmo tipo)
- Título ou episódio que não existe → página 404 com o visual do site e link para o início

### Detalhes visuais
- Fonte: **Inter** (texto) e **Bebas Neue** (nomes grandes no banner), arquivos dentro do projeto
- Bordas pouco arredondadas (4 px), espaços generosos, nada de caixa branca
- `:focus-visible` azul em tudo que é clicável (dá para navegar só com o teclado)
- Celular: fileiras continuam roláveis com o dedo, banner baixa para ~50% da altura, links da navbar viram só ícones

---

## Pastas (padrão Laravel; só o que vamos mexer)

```
C:\xampp\htdocs\AssistaAqui\        → abre em http://localhost/AssistaAqui/public  (ou php artisan serve)
│
├── routes\web.php                  GET /  e  GET /assistir/{titulo}/{episodio?}
│
├── app\
│   ├── Models\
│   │   ├── Titulo.php              hasMany(Episodio); scopes: busca(q), doTipo(tipo)
│   │   └── Episodio.php            belongsTo(Titulo)
│   └── Http\Controllers\
│       ├── CatalogoController.php  index: destaque + fileiras, ou grade da busca/filtro
│       └── AssistirController.php  show: título + episódio atual + episódios da temporada
│
├── database\
│   ├── migrations\                 create_titulos_table, create_episodios_table
│   └── seeders\TituloSeeder.php    títulos e episódios de exemplo
│
├── resources\views\
│   ├── layouts\app.blade.php       <head>, Bulma + app.css, navbar, @yield('conteudo')
│   ├── components\
│   │   ├── navbar.blade.php
│   │   ├── banner-destaque.blade.php
│   │   ├── fileira.blade.php       título + linha rolável de cards
│   │   ├── card-titulo.blade.php
│   │   └── card-episodio.blade.php
│   ├── catalogo\index.blade.php    vitrine / resultado da busca
│   ├── assistir\show.blade.php     player + rodapé de episódios
│   └── errors\404.blade.php
│
├── public\
│   ├── css\bulma.min.css           Bulma salvo localmente
│   ├── css\app.css                 paleta + tudo que é estilo Netflix
│   ├── fonts\                      Inter e Bebas Neue
│   └── img\logo-esfera.png         esfera de 1 estrela, fundo transparente (376×376)
│
├── storage\app\public\             capas\, banners\, videos\  (ligado em public\storage pelo storage:link)
│
└── docs\                           ESTUDO.md + PROJETO.md
```

## Sem JavaScript: o que foi tirado do Laravel
Ao criar o projeto (Laravel 12.74), foram apagados: `resources\js\` (app.js, bootstrap.js),
`resources\css\` (Tailwind do Vite), `vite.config.js` e `package.json`. No `composer.json`, os
scripts `setup` e `dev` não chamam mais `npm`/`npx`; `composer dev` só roda `php artisan serve`.
Fora da pasta `vendor\` (código do próprio framework, que não mexemos) não existe nenhum `.js`.
Em produção usar `APP_DEBUG=false`, assim nem a tela de erro do framework vai para o navegador.

## Banco de dados (SQLite, migrations em `database/migrations/`)

**titulos**: `id`, `nome`, `tipo` (filme | serie | anime — enum `App\Enums\TipoTitulo`), `sinopse`, `ano`,
`classificacao` (L, 10, 12, 14, 16, 18), `capa_url` (imagem 16:9 do card), `banner_url` (opcional,
imagem larga do topo; sem ela usa a capa), `destaque` (bool), `timestamps`

**episodios**: `id`, `titulo_id` (FK, apaga junto com o título), `temporada`, `numero`, `nome`,
`duracao_min`, `miniatura_url`, `video_url` (MP4), `timestamps`; único por (`titulo_id`, `temporada`, `numero`)

Filme = título com 1 episódio. Os campos `*_url` aceitam link completo (`https://...`) ou caminho do
próprio site (`/storage/videos/x.mp4`).

**O banco está vazio**: os filmes, séries e animes vão ser enviados depois.

## Como rodar
```
cd C:
mpp\htdocs\AssistaAqui
php artisan migrate        (só na primeira vez)
php artisan serve          → http://127.0.0.1:8000
```
(O `php` é o do XAMPP: `C:
mpp\php\php.exe`.)

## Rotas
| URL | Tela |
|---|---|
| `/` | Vitrine: banner de destaque + fileiras |
| `/?q=texto` | Resultado da busca (grade) |
| `/?tipo=filme` / `serie` / `anime` | Só um tipo (grade) |
| `/assistir/{titulo}` | Player no 1º episódio |
| `/assistir/{titulo}/{episodio}?temporada=2` | Player no episódio escolhido, rodapé na temporada 2 |
| qualquer coisa que não existe | 404 com o visual do site |

## Ordem de construção
1. ✅ Composer, Laravel 12.74, JS removido, logo sem fundo
2. ✅ Migrations + models (`Titulo`, `Episodio`) — SQLite
3. ✅ Layout, navbar, `app.css` (paleta, fontes Inter/Bebas Neue locais), Bulma local
4. ✅ Vitrine: banner de destaque + fileiras roláveis + aviso de catálogo vazio
5. ✅ Busca e filtro por tipo (grade)
6. ✅ Página assistir (player `<video>`, abas de temporada, episódios, "Você também pode gostar") + 404
7. ✅ Testado com dados temporários (apagados): todas as rotas, nenhuma tag `<script>`, celular (500 px)
8. ✅ 48 filmes cadastrados (28/11); ⏳ Dragon Ball Z e Cavaleiros do Zodíaco convertendo

## Catálogo e vídeos (28/11)
Os vídeos originais ficam em `F:\Movies` e `F:\Series` e **nunca são alterados**.
1. `ferramentas\converter-videos.ps1 -Origem <pasta> -Destino C:\AssistaAqui-videos\<grupo>` gera cópias MP4
   (H.264 + AAC/MP3, faixa em português) que o navegador toca, e um `_manifesto.csv`. O que já toca como está
   não é copiado: o manifesto aponta para o original.
2. `database\catalogo\filmes.json` e `series.json` têm nome, ano, classificação e sinopse (escritas pelo Claude,
   **revisar a classificação no ClassInd**).
3. `php artisan catalogo:importar` (ou `--apenas=filmes` / `--apenas=series`) cadastra tudo e tira capa, banner e
   miniaturas de um quadro do próprio vídeo (escolhe um quadro bem iluminado), em `C:\AssistaAqui-videos\imagens`.

O Apache publica os vídeos em `/midia/...` (`C:\xampp\apache\conf\extra\httpd-assistaaqui.conf`), então o site
**roda pelo Apache**: http://localhost/AssistaAqui/public. O `artisan serve` não serve os vídeos (não tem os
`/midia`, atende uma pessoa por vez e não deixa avançar o vídeo).