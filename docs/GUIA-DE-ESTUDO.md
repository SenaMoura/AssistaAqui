# AssistaAqui — Guia de estudo

Este guia explica o projeto inteiro: como está organizado, como cada arquivo foi escrito, **por que**
foi escrito daquele jeito e como usar os frameworks e bibliotecas. A ideia é você conseguir ler o
código sozinho e explicar ele na apresentação.

Ordem sugerida: leia as seções 1 a 3 primeiro (a visão geral) e depois vá abrindo os arquivos junto
com as seções 4 a 9.

---

## 1. Do seu jeito para o jeito do Laravel

No seu projeto anterior (PHP puro), a organização era:

```
Meu projeto/
├── Banco/        → o banco de dados (script .sql, conexão)
├── assets/       → CSS, imagens, fontes
└── *.php         → cada página era um arquivo .php (index.php, assistir.php...)
```

No PHP puro **você** decide onde fica cada coisa. No Laravel quem decide é o **framework**: ele procura
as rotas em `routes/`, as telas em `resources/views/`, as tabelas em `database/migrations/`, e assim por
diante. Se mudar as pastas de lugar, o Laravel não encontra os arquivos. Por isso o projeto não pode
ficar com as suas pastas, mas **as mesmas três ideias continuam lá**, só que com outro nome:

| No seu projeto | No AssistaAqui (Laravel) | O que tem dentro |
|---|---|---|
| `Banco/` | `database/` | `database.sqlite` (o banco), `migrations/` (as tabelas), `catalogo/` (os dados dos filmes) |
| `assets/` | `public/` | `css/` (Bulma + `app.css`), `fonts/`, `img/` (logo) |
| `index.php`, `assistir.php`... | `routes/web.php` + `app/` + `resources/views/` | o PHP foi dividido em 3 partes (ver seção 2) |

Mapa completo, só com o que nós escrevemos (o resto é do Laravel e não precisamos mexer):

```
C:\xampp\htdocs\AssistaAqui\                  ← "Meu projeto"
│
├── database\                                 ← "Banco"
│   ├── database.sqlite                        o banco de dados (um arquivo só)
│   ├── migrations\
│   │   ├── 2026_11_26_000000_create_titulos_table.php
│   │   └── 2026_11_26_000001_create_episodios_table.php
│   └── catalogo\
│       ├── filmes.json                        nome, ano, sinopse... dos 48 filmes
│       ├── series.json                        Dragon Ball Z
│       └── series-pendentes.json              Cavaleiros (ainda não cadastrado)
│
├── public\                                   ← "assets" (e a porta de entrada do site)
│   ├── index.php                              todo acesso passa por aqui (é do Laravel)
│   ├── css\bulma.min.css                      framework de CSS
│   ├── css\app.css                            o nosso CSS (visual estilo Netflix)
│   ├── fonts\inter.woff2, bebas-neue.woff2
│   └── img\logo-esfera.png
│
├── routes\web.php                            ← quais endereços o site tem
│
├── app\                                      ← o PHP "de verdade"
│   ├── Enums\TipoTitulo.php                   filme | série | anime
│   ├── Models\Titulo.php, Episodio.php        as tabelas viram classes
│   ├── Http\Controllers\
│   │   ├── CatalogoController.php             página inicial, busca e filtro
│   │   └── AssistirController.php             página do player
│   ├── Catalogo\                              peças usadas para cadastrar os vídeos
│   │   ├── VideoDoManifesto.php
│   │   ├── LeitorDeManifesto.php
│   │   ├── EnderecoDeMidia.php
│   │   └── GeradorDeQuadros.php
│   └── Console\Commands\ImportarCatalogo.php  comando "php artisan catalogo:importar"
│
├── resources\views\                          ← o HTML (arquivos .blade.php)
│   ├── layouts\app.blade.php                  o "esqueleto" de todas as páginas
│   ├── components\                            pedaços reaproveitados (navbar, card...)
│   ├── catalogo\vitrine.blade.php             página inicial
│   ├── catalogo\resultado.blade.php           busca e filtro
│   ├── assistir\show.blade.php                player + episódios
│   └── errors\404.blade.php                   página "não encontrado"
│
├── config\catalogo.php                       configurações do cadastro de vídeos
├── ferramentas\converter-videos.ps1          converte os vídeos para o navegador
└── docs\                                     ESTUDO.md, PROJETO.md e este guia
```

---

## 2. Como uma página é montada (o caminho de um clique)

No PHP puro, o navegador pedia `assistir.php?id=3` e esse arquivo fazia **tudo**: conectava no banco,
fazia o `SELECT`, e no meio do mesmo arquivo misturava `echo` com HTML.

No Laravel esse trabalho é dividido em partes, cada uma com uma função só. Esse jeito de dividir se
chama **MVC** (Model, View, Controller):

```
Navegador pede: http://localhost/AssistaAqui/public/assistir/46
      │
      ▼
Apache (XAMPP) ──► public/index.php            (todo pedido entra por aqui)
      │
      ▼
routes/web.php                                 "/assistir/{titulo}" → AssistirController@show
      │
      ▼
AssistirController::show()          ◄──►  Models (Titulo, Episodio) ◄──► database.sqlite
   (C = Controller: decide o que           (M = Model: conversa com o banco)
    mostrar)
      │
      ▼
resources/views/assistir/show.blade.php      (V = View: só o HTML)
      │
      ▼
HTML pronto volta para o navegador
```

**Por que dividir?** Quando tudo fica num arquivo só, qualquer mudança no HTML corre o risco de
estragar a consulta ao banco, e vice-versa. Dividido, você sabe exatamente onde procurar:
- o visual está errado → **View**;
- o dado está errado → **Controller** ou **Model**;
- o endereço não abre → **rota**.

---

## 3. As ferramentas do projeto (e por que cada uma)

| Ferramenta | O que é | Para que usamos |
|---|---|---|
| **PHP 8.2** (do XAMPP) | a linguagem | todo o lado do servidor |
| **Laravel 12** | framework PHP | rotas, controllers, banco, telas, comandos |
| **Blade** | o sistema de telas do Laravel | os arquivos `.blade.php` |
| **Eloquent** | a parte do Laravel que fala com o banco | `Titulo::where(...)` em vez de escrever SQL |
| **SQLite** | banco de dados num arquivo só | `database/database.sqlite` |
| **Bulma 1.0.4** | framework de CSS (sem JavaScript) | botões, formulário de busca, abas, títulos |
| **Composer** | instalador de bibliotecas PHP | instalou o Laravel (pasta `vendor/`) |
| **Apache** (do XAMPP) | servidor web | entrega as páginas e os vídeos |
| **ffmpeg** | programa de vídeo | converte os vídeos e tira as capas |

**Por que sem JavaScript?** Foi uma regra do projeto. Tudo que precisa "reagir" ao usuário foi feito
com o que o HTML já sabe fazer: **links** (`<a>`), **formulário** (`<form method="get">` na busca)
e a tag **`<video controls>`**, que já vem com play, pausa, volume e barra de tempo. Os efeitos
visuais (zoom no card, fileira que rola para o lado) são só CSS. Por isso, ao criar o projeto, foram
apagados os arquivos de JavaScript que o Laravel traz (`resources/js`, `vite.config.js`,
`package.json`).

**Por que SQLite e não MySQL?** O banco inteiro é um arquivo. Não precisa ligar o MySQL no XAMPP
nem criar usuário e senha, e para levar o projeto para outro PC basta copiar a pasta. Para um site
que só lê dados (ninguém cadastra nada pelo navegador), ele dá conta tranquilamente. Se um dia quiser
MySQL, é só trocar `DB_CONNECTION` no arquivo `.env`: o código não muda, porque o Eloquent esconde
a diferença entre os bancos.

---

## 4. O banco (`database/`)

### 4.1 Migrations: as tabelas escritas em PHP

No PHP puro você criava as tabelas no phpMyAdmin ou num `banco.sql`. No Laravel as tabelas são
escritas em **migrations**: arquivos PHP que descrevem como criar (e desfazer) cada tabela.

`database/migrations/2026_11_26_000000_create_titulos_table.php`:

```php
Schema::create('titulos', function (Blueprint $table) {
    $table->id();                                   // id INTEGER PRIMARY KEY AUTOINCREMENT
    $table->string('nome', 150);                    // VARCHAR(150)
    $table->enum('tipo', array_column(TipoTitulo::cases(), 'value'));   // só filme, serie ou anime
    $table->text('sinopse');
    $table->unsignedSmallInteger('ano');
    $table->string('classificacao', 2);             // L, 10, 12, 14, 16, 18
    $table->string('capa_url');
    $table->string('banner_url')->nullable();       // pode ficar vazio
    $table->boolean('destaque')->default(false);
    $table->timestamps();                           // created_at e updated_at automáticos
});
```

Para criar as tabelas: `php artisan migrate`. **Por que migration?** Porque ela fica junto com o
código: qualquer pessoa que baixar o projeto roda um comando e tem o banco igualzinho. Com o banco
criado "na mão" no phpMyAdmin, cada PC acaba com uma versão diferente.

A tabela de episódios tem duas coisas novas:

```php
$table->foreignId('titulo_id')->constrained('titulos')->cascadeOnDelete();
$table->unique(['titulo_id', 'temporada', 'numero']);
```

- `foreignId(...)->constrained(...)` é a **chave estrangeira**: todo episódio pertence a um título.
  O `cascadeOnDelete()` faz com que, ao apagar um título, os episódios dele sejam apagados junto.
- `unique([...])` impede que o mesmo título tenha dois "T1:E5".

**Filme = título com 1 episódio.** Em vez de criar uma tabela para filmes e outra para séries, o
filme é um título que tem um episódio só. Assim a página do player funciona igual para os dois.

### 4.2 O enum `TipoTitulo` (`app/Enums/TipoTitulo.php`)

```php
enum TipoTitulo: string
{
    case Filme = 'filme';
    case Serie = 'serie';
    case Anime = 'anime';

    public function rotulo(): string { ... }   // 'Filme', 'Série', 'Anime'
    public function plural(): string { ... }   // 'Filmes', 'Séries', 'Animes'
}
```

Um **enum** é uma lista fechada de valores. **Por que usar?** Sem ele, o tipo seria um texto livre
e um erro de digitação (`'flme'`) passaria sem ninguém perceber. Com o enum, se o valor não existir,
o PHP reclama na hora. E as palavras que aparecem na tela ("Séries", "Animes") ficam num lugar só:
a navbar, as fileiras e os cards usam `$tipo->plural()`.

### 4.3 Models: cada tabela vira uma classe (`app/Models/`)

```php
class Titulo extends Model
{
    protected $fillable = ['nome', 'tipo', 'sinopse', 'ano', 'classificacao', 'capa_url', 'banner_url', 'destaque'];

    protected function casts(): array
    {
        return [
            'tipo' => TipoTitulo::class,   // o texto 'filme' do banco vira TipoTitulo::Filme
            'ano' => 'integer',
            'destaque' => 'boolean',
        ];
    }

    public function episodios(): HasMany
    {
        return $this->hasMany(Episodio::class)->orderBy('temporada')->orderBy('numero');
    }
}
```

- **Model** é a classe que representa uma tabela. `Titulo` ↔ tabela `titulos`. O Laravel descobre o
  nome da tabela sozinho (põe no plural).
- **`$fillable`** é a lista de colunas que podem ser preenchidas de uma vez com
  `Titulo::create([...])`. É uma proteção: se alguém mandar um campo a mais num formulário, ele é
  ignorado.
- **`casts`** converte os valores ao ler do banco: `ano` vem como número, `destaque` como
  `true`/`false` e `tipo` como o enum.
- **`hasMany` / `belongsTo`** são os relacionamentos. Com eles, `$titulo->episodios` traz os
  episódios daquele título **sem você escrever o JOIN**. No `Episodio` existe o caminho de volta:
  `$episodio->titulo`.

Comparando com PHP puro:

```php
// PHP puro
$stmt = $pdo->prepare('SELECT * FROM episodios WHERE titulo_id = ? ORDER BY temporada, numero');
$stmt->execute([$id]);
$episodios = $stmt->fetchAll();

// Eloquent
$episodios = $titulo->episodios;
```

### 4.4 O catálogo em JSON (`database/catalogo/`)

Os dados dos filmes (nome, ano, classificação, sinopse) ficam em `filmes.json` e `series.json`, e não
espalhados pelo código. O comando `php artisan catalogo:importar` (seção 8) lê esses arquivos e grava
tudo no banco. **Por que JSON?** Para corrigir uma sinopse você edita o texto e roda o comando de novo,
sem mexer em nenhuma linha de PHP.

> As sinopses e classificações foram escritas pelo Claude sem consultar fonte oficial. Confira a
> classificação etária no site do ClassInd antes de apresentar.

---

## 5. As rotas (`routes/web.php`)

```php
Route::get('/', [CatalogoController::class, 'index'])->name('catalogo');

Route::get('/assistir/{titulo}/{episodio?}', [AssistirController::class, 'show'])
    ->scopeBindings()
    ->name('assistir');
```

Esse arquivo é a lista de todos os endereços do site. Cada linha diz: "quando alguém pedir este
endereço, chame este método deste controller".

- **`{titulo}`** é um pedaço variável do endereço. Em `/assistir/46`, `titulo` vale `46`.
- **`{episodio?}`**: o `?` quer dizer opcional. `/assistir/46` e `/assistir/46/1203` caem na mesma rota.
- **Route model binding**: como o método `show` recebe `Titulo $titulo`, o Laravel **busca sozinho** o
  título de id 46 no banco. Se não existir, mostra a página 404. No PHP puro você faria o `SELECT`, o
  `if (!$titulo)` e o `header('HTTP/1.1 404')` à mão.
- **`scopeBindings()`** garante que o episódio pertence àquele título. Sem isso, alguém poderia abrir
  `/assistir/1/999` com o episódio 999 de **outra** série.
- **`->name('assistir')`** dá um nome à rota. Nas telas os links são gerados com
  `route('assistir', $titulo)`. **Por que?** Se um dia o endereço mudar de `/assistir` para `/ver`,
  você troca só aqui e todos os links do site se atualizam.

---

## 6. Os controllers (`app/Http/Controllers/`)

O controller é o "meio de campo": recebe o pedido, busca os dados com os Models e escolhe qual tela
mostrar. Ele **não** tem HTML.

### 6.1 `CatalogoController` (página inicial, busca e filtro)

```php
public function index(Request $request): View
{
    $filtros = $request->validate([
        'q' => ['nullable', 'string', 'max:100'],
        'tipo' => ['nullable', Rule::enum(TipoTitulo::class)],
    ]);

    $busca = trim($filtros['q'] ?? '');
    $tipo = TipoTitulo::tryFrom($filtros['tipo'] ?? '');

    if ($busca === '' && $tipo === null) {
        return $this->vitrine();
    }

    return $this->resultado($busca, $tipo);
}
```

- **`$request->validate()`** confere o que veio do navegador **antes** de usar. A busca tem no máximo
  100 caracteres e o tipo precisa ser `filme`, `serie` ou `anime`. Qualquer coisa fora disso é
  recusada. **Regra de ouro:** nunca confie no que vem do navegador, porque qualquer um pode editar a
  URL.
- **`tryFrom`** transforma o texto `'anime'` em `TipoTitulo::Anime`, ou `null` se vier vazio.
- O método é curto e só **decide**: sem busca e sem filtro, mostra a vitrine; senão, mostra o
  resultado. O trabalho de cada caso fica em métodos separados (`vitrine()` e `resultado()`).
  **Por que?** Um método que faz uma coisa só é mais fácil de ler e de consertar.

A busca:

```php
$titulos = Titulo::query()
    ->when($busca !== '', fn ($consulta) => $consulta->where('nome', 'like', "%{$busca}%"))
    ->when($tipo, fn ($consulta) => $consulta->where('tipo', $tipo))
    ->orderBy('nome')
    ->get();
```

- **`when(condição, ...)`** só acrescenta o filtro se a condição for verdadeira. Substitui aqueles
  `if` que iam montando a string do SQL pedaço por pedaço.
- **SQL injection:** mesmo com `"%{$busca}%"`, o Eloquent manda o valor separado do comando
  (*prepared statement*, o mesmo que o `?` do PDO). Se alguém buscar `'; DROP TABLE titulos; --`,
  isso é procurado como texto e nada acontece.

As fileiras da página inicial:

```php
$fileiras = collect(['Adicionados recentemente' => Titulo::latest()->take(self::LIMITE_RECENTES)->get()]);

foreach (TipoTitulo::cases() as $tipo) {
    $fileiras[$tipo->plural()] = Titulo::where('tipo', $tipo)->orderBy('nome')->get();
}

return $fileiras->filter(fn ($titulos) => $titulos->isNotEmpty());
```

- **`latest()`** ordena do mais novo para o mais velho (pela coluna `created_at`).
- **`TipoTitulo::cases()`** percorre os três tipos. Se um dia entrar o tipo "documentário" no enum,
  ganha a fileira dele **sem mexer aqui**.
- **`filter(...)`** tira as fileiras vazias. Hoje não há séries, então a fileira "Séries" não aparece.
- **`LIMITE_RECENTES = 15`** é uma constante. **Por que não escrever 15 direto?** Porque um número
  solto no meio do código não explica o que significa. Com nome, fica claro e muda-se num lugar só.

### 6.2 `AssistirController` (o player)

```php
public function show(Request $request, Titulo $titulo, ?Episodio $episodio = null): View
{
    $episodios = $titulo->episodios;
    $episodio ??= $episodios->first() ?? abort(404);
    $temEpisodios = $episodios->count() > 1;
    ...
}
```

- **`??=`** quer dizer "se `$episodio` estiver vazio, use o que vem depois". Sem episódio no endereço,
  abre o primeiro. Se o título não tiver nenhum, mostra a página 404.
- **`$temEpisodios`**: filme (1 episódio) não mostra a lista de episódios. Em vez dela, mostra a
  fileira "Você também pode gostar".
- As **temporadas** viram abas, e a aba aberta vem de `?temporada=2` no endereço. Como é um link
  comum, funciona sem JavaScript.
- **`recomendados()`** sorteia (`inRandomOrder`) até 10 títulos do mesmo tipo, tirando o próprio
  título (`whereKeyNot`).

---

## 7. As telas (`resources/views/`, Blade)

Blade é o HTML com alguns comandos a mais. Tudo que começa com `@` ou está entre `{{ }}` é Blade.

### 7.1 Layout: o esqueleto que todas as páginas usam

`layouts/app.blade.php` tem o `<head>`, a navbar e o rodapé **uma vez só**:

```blade
<head>
    <link rel="stylesheet" href="{{ asset('css/bulma.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <x-navbar />
    <main class="conteudo">
        @yield('conteudo')         {{-- aqui entra o miolo de cada página --}}
    </main>
</body>
```

E cada página só preenche o miolo:

```blade
@extends('layouts.app')            {{-- "use o esqueleto app" --}}
@section('titulo', 'Início')
@section('conteudo')
    ...só o conteúdo desta página...
@endsection
```

**Por que?** No PHP puro, ou você copiava o `<head>` em cada arquivo, ou usava `include`. Com o
layout, mudar o rodapé é mexer em um arquivo só.

- **`asset('css/app.css')`** monta o endereço certo do arquivo. Funciona tanto em
  `localhost/AssistaAqui/public` quanto em `localhost:8000`.

### 7.2 `{{ }}` protege contra ataques

```blade
<h1>{{ $titulo->nome }}</h1>
```

O `{{ }}` faz `echo` **e** converte `<` em `&lt;` (o `htmlspecialchars` do PHP puro). Se alguém
cadastrar um título chamado `<script>alert(1)</script>`, aparece o texto na tela em vez de rodar o
código. Esse ataque se chama **XSS**. Existe também `{!! !!}`, que **não** protege; ele não é usado
no projeto.

### 7.3 Componentes: pedaços reaproveitados (`components/`)

O card de um filme aparece em três lugares: nas fileiras, na busca e em "Você também pode gostar".
Em vez de copiar o HTML três vezes, ele virou um **componente**:

```blade
{{-- components/card-titulo.blade.php --}}
@props(['titulo'])

<a class="card-titulo" href="{{ route('assistir', $titulo) }}">
    <img class="card-titulo-capa" src="{{ $titulo->capa_url }}" alt="" loading="lazy">
    <span class="card-titulo-nome">{{ $titulo->nome }}</span>
    ...
</a>
```

E é usado assim, como se fosse uma tag HTML:

```blade
<x-card-titulo :titulo="$titulo" />
```

- **`@props(['titulo'])`** declara o que o componente recebe.
- **`:titulo="$titulo"`**: os dois-pontos querem dizer "isto é PHP, não texto".
- **`loading="lazy"`**: o navegador só baixa a capa quando ela está para aparecer na tela. Com 48
  capas, a página abre bem mais rápido.

Componentes do projeto: `navbar`, `banner-destaque`, `fileira`, `card-titulo`, `card-episodio` e
`info-titulo` (a linha "12 · 2019 · Filme", que aparece no banner e no player).

### 7.4 Comandos Blade usados

| Comando | O que faz | Exemplo no projeto |
|---|---|---|
| `@if / @else / @endif` | condição | mostrar ou não as abas de temporada |
| `@foreach` | repetição | um card para cada título |
| `@forelse ... @empty` | repetição com um "se estiver vazio" | aviso "Nenhum título cadastrado ainda" |
| `@class([...])` | põe a classe só se a condição for verdadeira | `@class(['ativo' => ...])` no link da navbar |
| `@php ... @endphp` | um trecho de PHP | calcular se está na página inicial |
| `@use(...)` | importar uma classe | `@use('App\Enums\TipoTitulo')` na navbar |
| `{{-- --}}` | comentário que não vai para o HTML | |

### 7.5 A página 404

Basta existir `resources/views/errors/404.blade.php`: quando o Laravel não acha uma rota ou um
título, ele mostra essa tela automaticamente, com o visual do site.

---

## 8. Os vídeos: do HD até o player

Esta é a parte que mais fugiu do "site comum", então vale entender bem.

### 8.1 Por que os vídeos precisaram ser convertidos

O navegador só toca **MP4 com vídeo H.264 e áudio AAC ou MP3**. Os arquivos em `F:\Movies` e
`F:\Series` eram, em boa parte, `.avi`, `.mkv` com áudio AC3/DTS (o navegador toca **sem som**) ou
vídeo HEVC/4K (o navegador nem abre). Além disso, sem JavaScript não dá para trocar a faixa de áudio
no player, então a cópia já precisa ter a faixa **em português** como a primeira.

### 8.2 `ferramentas/converter-videos.ps1`

É um script PowerShell que usa o **ffmpeg**. Para cada vídeo ele:

1. **Lê como o arquivo é feito** (`ffprobe`): o formato do vídeo, a altura da imagem, as faixas de áudio e o idioma de cada uma.
2. **Decide o que fazer:**
   - já toca no navegador → **não copia**, usa o original;
   - vídeo bom, mas áudio ou formato errado → **remux**: copia o vídeo sem perder qualidade e só
     converte o áudio. Leva segundos;
   - vídeo incompatível (HEVC, 4K, `.avi` antigo) ou pesado demais → **recodifica** para H.264 em até
     1080p. Os filmes 4K HDR ainda passam por um *tone mapping*, senão a imagem fica lavada.
3. **Confere** se a duração da cópia bate com a do original. Se não bater, apaga a cópia e marca erro.
4. **Anota** o resultado em `_manifesto.csv` (de onde veio, onde ficou, duração, o que foi feito).

**Os originais nunca são alterados**: o script só lê `F:\`, e tudo que gera vai para
`C:\AssistaAqui-videos\`. Se for interrompido, é só rodar de novo: o que já está no manifesto é
pulado.

### 8.3 O Apache entrega os vídeos, não o Laravel

Arquivo `C:\xampp\apache\conf\extra\httpd-assistaaqui.conf`:

```apache
Alias /midia/videos "C:/AssistaAqui-videos"
Alias /midia/filmes-originais "F:/Movies"
```

Um **Alias** diz ao Apache: "quando pedirem `/midia/videos/...`, entregue o arquivo de
`C:\AssistaAqui-videos\...`". **Por que não pelo Laravel ou pelo `php artisan serve`?**
- Para avançar o vídeo, o navegador pede **pedaços** do arquivo (pedido *Range*, resposta 206). O
  Apache faz isso sozinho.
- O `artisan serve` atende **uma pessoa por vez**. Com a sala inteira assistindo, travaria.

Por isso o site roda pelo Apache: **http://localhost/AssistaAqui/public**.

### 8.4 O comando `php artisan catalogo:importar`

`app/Console/Commands/ImportarCatalogo.php` é um **comando Artisan**: um programa que roda no
terminal usando todo o Laravel (Models, banco, configuração). Ele:

1. lê `filmes.json` e `series.json`;
2. para cada filme, encontra o vídeo convertido no `_manifesto.csv`;
3. tira **capa, banner e miniaturas** de um quadro do próprio vídeo;
4. grava tudo no banco com `updateOrCreate`.

**`updateOrCreate`** procura o registro (pelo nome do título, ou pela temporada e número do
episódio). Se achar, atualiza; se não, cria. **Por que?** Assim o comando pode rodar quantas vezes
quiser sem duplicar nada. Corrigiu uma sinopse no JSON? Roda de novo.

O comando usa quatro peças, cada uma com uma tarefa (pasta `app/Catalogo/`):

| Classe | Tarefa única |
|---|---|
| `LeitorDeManifesto` | ler o `_manifesto.csv` e devolver uma lista de vídeos |
| `VideoDoManifesto` | guardar uma linha do manifesto (origem, vídeo, duração) |
| `EnderecoDeMidia` | transformar `C:\AssistaAqui-videos\filmes\x.mp4` em `/midia/videos/filmes/x.mp4` |
| `GeradorDeQuadros` | tirar uma foto do vídeo com o ffmpeg |

**Por que separar em várias classes?** Para cada uma poder ser entendida e consertada sozinha. Quando
a leitura do CSV deu problema (o arquivo começava com um caractere invisível, o BOM), o conserto
ficou todo dentro de `LeitorDeManifesto`, sem tocar no resto.

**Capas sem tela preta:** muitos filmes têm cenas escuras. O `GeradorDeQuadros` tira um quadro, mede
o **brilho médio** com o ffmpeg e, se estiver escuro demais, tenta outro ponto do filme, até 6 vezes.
Fica com o primeiro quadro bem iluminado ou, se nenhum for, com o mais claro.

### 8.5 `config/catalogo.php`

Guarda as configurações do cadastro: onde fica o ffmpeg, onde salvar as imagens e quais pastas o
Apache publica. **Por que num arquivo de configuração?** Se o projeto for para outro PC com os vídeos
em outro disco, muda-se aqui (ou no `.env`) e o código continua igual.

---

## 9. O visual: Bulma + `app.css` (`public/css/`)

### 9.1 Como usar o Bulma

Bulma é um framework **só de CSS**: você não escreve o estilo, só põe as **classes** certas no HTML.

| Classe do Bulma | Onde aparece | O que faz |
|---|---|---|
| `button is-primary` | botões "Buscar", "▶ Assistir" | botão com a cor principal (laranja) |
| `button is-medium` | botão do banner | botão maior |
| `field has-addons` + `control` | busca da navbar | junta o campo de texto e o botão |
| `input` | campo de busca | campo estilizado |
| `title is-3`, `subtitle is-6` | títulos | tamanhos de título prontos |
| `tabs` + `is-active` | abas de temporada | abas com a ativa destacada |
| `tag is-primary` | etiqueta "Assistindo" | etiqueta pequena colorida |

Para usar o Bulma, o arquivo `bulma.min.css` fica dentro do projeto (sem depender da internet, caso a
rede do SENAI bloqueie) e o `<html>` tem `data-theme="dark"`, que liga o tema escuro dele.

**Trocando as cores do Bulma sem recompilar nada:** a versão 1 do Bulma usa **variáveis CSS**. No
`app.css`:

```css
:root[data-theme=dark] {
    --bulma-primary-h: 29deg;    /* matiz do laranja */
    --bulma-primary-s: 100%;
    --bulma-primary-l: 50%;
    --bulma-family-primary: "Inter", "Segoe UI", Roboto, Arial, sans-serif;
    --bulma-radius: 4px;         /* cantos pouco arredondados */
}
```

Todo `is-primary` do site virou laranja só com essas três linhas. O seletor é
`:root[data-theme=dark]`, e não só `[data-theme=dark]`, porque ele é mais **específico**: assim ganha
do valor que o Bulma define.

### 9.2 Os truques de CSS que substituem o JavaScript

**Fileira que rola para o lado (`.trilho`):**

```css
.trilho {
    display: flex;               /* cards um do lado do outro */
    overflow-x: auto;            /* barra de rolagem horizontal */
    scroll-snap-type: x mandatory;   /* ao soltar, para encaixado num card */
}
.card-titulo { scroll-snap-align: start; }
```

**Card que cresce ao passar o mouse:**

```css
.card-titulo { transition: transform 0.25s ease; }
.card-titulo:hover,
.card-titulo:focus-visible {          /* também funciona navegando com TAB */
    transform: scale(1.08);
    box-shadow: 0 0 0 2px var(--amarelo), 0 12px 28px rgb(0 0 0 / 0.7);
}
.card-titulo:hover .card-titulo-info { transform: translateY(0); }   /* a faixa ▶ sobe */
```

**Banner com degradê por cima da imagem** (versão simplificada; no arquivo as cores transparentes estão
escritas como `rgb(11 11 16 / 0)`):

```css
.destaque::before {          /* uma "camada" a mais, sem precisar de outra <div> */
    content: "";
    position: absolute;
    inset: 0;
    background:
        linear-gradient(to top, var(--preto) 0%, transparent 45%),       /* escurece embaixo */
        linear-gradient(to right, rgb(11 11 16 / 0.92) 0%, transparent 100%);  /* e à esquerda */
}
```

Assim o texto branco fica legível em qualquer imagem.

**Outros recursos usados:**

| Recurso | Onde | Para que |
|---|---|---|
| `aspect-ratio: 16 / 9` | cards e player | tudo com a mesma proporção, sem calcular altura |
| `object-fit: cover` | capas | a imagem preenche o card sem distorcer |
| `-webkit-line-clamp: 3` | sinopse do banner | corta em 3 linhas com "…" |
| `clamp(min, ideal, max)` | tamanhos de fonte e de card | tamanho que se adapta à tela, com limites |
| `grid-template-columns: repeat(auto-fill, minmax(14rem, 1fr))` | grade da busca | quantas colunas couberem |
| `:focus-visible` | tudo que é clicável | contorno azul para quem navega com o teclado |
| `@media (max-width: 768px)` | final do `app.css` | ajustes para celular |
| `@font-face` | início do `app.css` | fontes Inter e Bebas Neue a partir de `public/fonts` |

### 9.3 Paleta

As cores ficam em variáveis no topo do `app.css` (`--preto`, `--laranja`, `--amarelo`, `--azul`...) e
o resto do arquivo só usa `var(--laranja)`. Para mudar uma cor no site inteiro, muda-se uma linha.

---

## 10. Por que o código foi escrito desse jeito (resumo das decisões)

1. **Nomes em português e que explicam o que a coisa é** (`LIMITE_RECENTES`, `temporadaAberta`,
   `GeradorDeQuadros`). Quem lê não precisa adivinhar.
2. **Funções curtas, cada uma fazendo uma coisa** (`index` decide, `vitrine` monta a vitrine,
   `resultado` monta a busca).
3. **Nada de número "mágico" solto**: viram constantes com nome (`LIMITE_RECOMENDADOS = 10`,
   `BRILHO_SUFICIENTE = 55`).
4. **Validar tudo que vem de fora** (`$request->validate`) e **escapar tudo que vai para a tela**
   (`{{ }}`).
5. **Não repetir**: layout, componentes, enum com os rótulos, rotas com nome.
6. **Dados fora do código**: catálogo em JSON, configurações em `config/` e `.env`.
7. **Comandos que podem rodar de novo sem estragar nada**: a conversão e a importação.
8. **Nunca mexer nos originais**: os vídeos do `F:` são só lidos.

---

## 11. Comandos do dia a dia

Rodar no terminal, dentro de `C:\xampp\htdocs\AssistaAqui` (o `php` é `C:\xampp\php\php.exe`):

| Comando | Para que |
|---|---|
| `php artisan migrate` | cria as tabelas (primeira vez) |
| `php artisan catalogo:importar` | cadastra ou atualiza filmes e séries a partir dos JSON |
| `php artisan catalogo:importar --apenas=filmes` | só os filmes |
| `php artisan route:list` | lista todas as rotas do site |
| `php artisan tinker` | console para testar código, ex.: `App\Models\Titulo::count()` |
| `php artisan view:clear` | limpa o cache das telas, se uma mudança não aparecer |

Abrir o site: ligar o **Apache** no painel do XAMPP e acessar **http://localhost/AssistaAqui/public**.

---

## 12. Exercícios para fixar

Em ordem de dificuldade. Cada um passa por uma parte diferente do projeto.

1. **(View)** No rodapé (`layouts/app.blade.php`), mostre quantos títulos o site tem.
   Dica: o rodapé está no layout; você vai precisar de `@php` ou passar o valor pela view.
2. **(CSS)** Troque a cor de destaque do hover dos cards de amarelo para azul só no `app.css`.
3. **(Controller)** Aumente a fileira "Adicionados recentemente" para 20 títulos.
   Dica: procure a constante.
4. **(Rota + Controller + View)** Crie a página `/sobre` com um texto sobre o projeto, usando o layout.
5. **(Banco)** Adicione a coluna `genero` (Ação, Comédia...) aos títulos: uma migration nova, o
   `$fillable` do Model, o JSON e o importador.
6. **(Tudo junto)** Na busca, permita filtrar também por gênero, com um `<select>` no formulário (sem
   JavaScript, só `method="get"`).
