# Estudo — Frameworks e bibliotecas (AssistaAqui)

Regra do projeto: **sem JavaScript**. Tudo que interage (busca, trocar episódio, voltar) é feito com
formulário HTML + links + PHP no servidor. O player é a tag `<video controls>`, que funciona sem JS.

---

## 1. HTML/CSS

| Opção | O que é | Precisa de JS? | Prós | Contras |
|---|---|---|---|---|
| **CSS puro** (variáveis, Flexbox, Grid) | Escrever o próprio `style.css` | Não | Controle total da paleta, nada para instalar, é o que se aprende na sala | Mais CSS para escrever |
| **Pico CSS** | Framework "sem classes": estiliza as tags direto | Não | Fica bonito em minutos, leve (~10 KB) | Visual "padrão", dá trabalho deixar com cara própria |
| **Bulma** | Framework só de CSS, com classes (`columns`, `card`, `navbar`) | Não | Grid e cards prontos; v1 usa variáveis CSS, dá para trocar as cores sem compilar | Classes demais no HTML; o menu mobile pede JS |
| **Bootstrap 5** | O mais famoso | Os componentes sim (menu, modal, carrossel) | Muita documentação | Metade dele depende de JS — vai contra a regra |
| **Tailwind CSS** | Classes utilitárias (`bg-black p-4`) | Não, mas precisa de build | Muito usado no mercado | Exige um processo de compilação; HTML fica poluído |

**Escolha: Bulma 1.x** (o projeto precisa usar frameworks). É 100% CSS, sem nenhum JS, e a versão 1
usa variáveis CSS, então a paleta entra sem compilar nada. Vem pronto: navbar, grid (`columns`),
botões, tags, formulário da busca. O que é específico do estilo Netflix (fileiras roláveis, zoom no
card, banner de destaque) vai num `app.css` próprio por cima do Bulma. O arquivo `bulma.min.css`
fica salvo dentro do projeto (sem CDN), para funcionar mesmo se a rede do SENAI bloquear.

Paleta (sobrescrita nas variáveis do Bulma + no `app.css`):

```css
:root {
  --preto: #0b0b10;
  --preto-2: #16161f;   /* cards e rodapé */
  --azul: #1e5bff;
  --amarelo: #ffc72c;
  --laranja: #ff7a00;   /* a esfera da logo */
  --texto: #f2f2f2;
}
```

Recursos de CSS que substituem o JS neste projeto:
- `display: grid` + `repeat(auto-fill, minmax(160px, 1fr))` → vitrine que se ajusta sozinha ao tamanho da tela
- `:hover` / `:focus-visible` + `transform` / `transition` → efeito ao passar o mouse na capa
- `aspect-ratio: 2/3` + `object-fit: cover` → capas todas do mesmo tamanho
- `overflow-x: auto` + `scroll-snap` → fileira de episódios no rodapé, rolando para o lado
- `<details>/<summary>` → abrir/fechar temporadas sem JS
- `position: sticky` → barra de pesquisa presa no topo
- Logo (esfera de 1 estrela) em **SVG** escrito à mão: um círculo com gradiente laranja e uma estrela vermelha

---

## 2. PHP

| Opção | O que é | Prós | Contras |
|---|---|---|---|
| **PHP puro + PDO** | `include` para pedaços repetidos, PDO para o banco | Roda direto no XAMPP, nada para instalar, é o que se cobra no SENAI | Organização depende da gente |
| **Laravel** | O framework mais completo (rotas, Blade, Eloquent, login) | Padrão de mercado | Precisa de Composer, muitos arquivos — exagero para 2 telas |
| **CodeIgniter 4** | Framework MVC leve | Simples, roda bem no XAMPP | Mais uma estrutura para aprender |
| **Slim** | Micro-framework (só rotas) | Pequeno | Precisa de Composer e de juntar outras peças |
| **Symfony** | Framework grande e modular | Robusto | Curva de aprendizado alta |

Bibliotecas úteis (via Composer), se quiserem mais tarde:
- **Twig** ou **Plates** — templates (separar HTML do PHP)
- **vlucas/phpdotenv** — senha do banco num arquivo `.env`
- **Intervention Image** — gerar miniaturas das capas

**Escolha: Laravel 12** (roda no PHP 8.2 do XAMPP) **+ MySQL do XAMPP.** O que cada parte do Laravel faz aqui:
- **Rotas** (`routes/web.php`): `/` = vitrine/busca, `/assistir/{titulo}/{episodio?}` = player
- **Blade** (templates): o card, a fileira e o banner são escritos uma vez como componente e repetidos
- **Eloquent** (banco): `Titulo` tem muitos `Episodio`; busca com `where('nome', 'like', ...)`, que já usa *prepared statements* → seguro contra SQL Injection
- **Migrations + Seeders**: as tabelas e os títulos de exemplo são criados com `php artisan migrate --seed`, todo colega monta o banco igual
- `{{ }}` do Blade já escapa o HTML → protege contra XSS
- O Laravel vem com Vite/JS para os assets; **não vamos usar**: o CSS fica em `public/css/` e é ligado direto no layout

Precisa instalar: **Composer** (gerenciador de pacotes do PHP; ainda não está no PC).

---

## 3. Como cada tela funciona sem JS

| Tela | Como |
|---|---|
| Vitrine | O controller busca os títulos e a view monta as fileiras de cards |
| Pesquisa | `<form method="get" action="/">` com `<input name="q">` → o controller filtra e a mesma página mostra o resultado |
| Abrir vídeo | Cada card é um link `/assistir/5` |
| Trocar episódio | Cada episódio do rodapé é um link `/assistir/5/12` |
| Voltar | Link para `/` na logo e no botão "← Início" |
| Player | `<video controls src="midia/videos/...">` (ou `<iframe>` para vídeo hospedado fora) |

## 4. Sobre o conteúdo

Colocar filmes, séries e animes comerciais num site, mesmo só para a sala, é distribuição sem
direito autoral. Para a apresentação no SENAI, o mais seguro é usar trailers oficiais (iframe do
YouTube), filmes de domínio público (Internet Archive) ou vídeos feitos pela turma.
