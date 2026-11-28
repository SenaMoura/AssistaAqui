<p align="center"><img src="public/img/logo-esfera.png" width="120" alt="Logo do AssistaAqui"></p>

<h1 align="center">AssistaAqui</h1>

<p align="center">Catálogo de filmes e séries com a navegação no estilo da Netflix: feito em Laravel e Bulma, sem nenhuma linha de JavaScript.</p>

---

## Sobre

O AssistaAqui é um site de streaming feito como projeto de aula no **SENAI**. A tela inicial é uma
vitrine com destaque (hero), fileiras horizontais por categoria e pesquisa por nome. Cada título
abre a página do player, que mostra a lista de episódios logo abaixo do vídeo.

O projeto da aula exigia o uso de frameworks e bibliotecas. Também foi uma regra minha não usar
JavaScript: toda a interação vem de HTML, CSS e rotas do Laravel. A pesquisa é um formulário GET,
a troca de episódio é um link e os efeitos de hover são feitos em CSS.

## Funcionalidades

- Vitrine com título em destaque e fileiras horizontais de filmes e séries
- Pesquisa por nome (`/?q=...`) e filtro por tipo (`/?tipo=...`)
- Player HTML5 nativo (`<video>`), com episódios em ordem e botão de voltar
- Séries organizadas em temporadas e episódios
- Classificação indicativa e sinopse em cada título
- Comando `php artisan catalogo:importar` que cadastra o catálogo a partir de arquivos JSON e gera a capa com um quadro do próprio vídeo (usa ffmpeg)

## Tecnologias

| Camada | Ferramenta |
|---|---|
| Back-end | PHP 8.2, Laravel 12 (Eloquent, Blade, Artisan) |
| Front-end | Bulma 1.0.4, CSS próprio, fontes Inter e Bebas Neue (locais) |
| Banco | SQLite |
| Mídia | ffmpeg (conversão para MP4 H.264/AAC e geração de capas) |
| Hospedagem | Docker + Render (ou XAMPP/Apache na rede local) |

## Rotas

| Rota | O que faz |
|---|---|
| `/` | Vitrine e pesquisa |
| `/assistir/{titulo}/{episodio?}` | Player do filme ou do episódio |

## Rodando localmente

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Acesse `http://localhost:8000`.

Os vídeos **não ficam no repositório**. Para cadastrar o catálogo, coloque os arquivos numa pasta
publicada (ver `config/catalogo.php`), descreva os títulos em `database/catalogo/*.json` e rode:

```bash
php artisan catalogo:importar            # tudo
php artisan catalogo:importar --apenas=filmes
```

## Publicando no Render

O repositório já tem um `Dockerfile` (PHP 8.2 + Apache). Na hora de criar o serviço no Render:

1. **New → Web Service** e escolha este repositório
2. **Language:** Docker
3. Em **Environment Variables**, defina:
   - `APP_KEY`: gere com `php artisan key:generate --show`
   - `APP_ENV` = `production`
   - `APP_DEBUG` = `false`
   - `APP_URL`: o endereço `https://...onrender.com` do serviço
   - `DB_CONNECTION` = `sqlite`

Quando o container sobe, o script `docker/iniciar.sh` cria o banco SQLite, roda as migrations e
liga o Apache na porta que o Render informa.

> No plano gratuito do Render o disco é apagado a cada novo deploy, e o banco volta vazio.

## Estrutura

```
app/Catalogo/          importação do catálogo, capas e endereço das mídias
app/Http/Controllers/  CatalogoController (vitrine) e AssistirController (player)
app/Models/            Titulo e Episodio
database/catalogo/     sinopses e dados dos títulos em JSON
resources/views/       telas em Blade
public/css/            Bulma e o tema do site
ferramentas/           script de conversão de vídeos (PowerShell + ffmpeg)
docs/                  estudo, plano do projeto e guia de estudo
```

## Autor

Feito por [SenaMoura](https://github.com/SenaMoura) como projeto do curso no SENAI.
