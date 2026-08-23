# Sistema de Cadastro de Clientes

Aplicacao web para gerenciamento de clientes, desenvolvida com Laravel. O sistema possui autenticacao de usuarios e um CRUD protegido para cadastro, consulta, edicao e exclusao de clientes.

## Funcionalidades

- Cadastro e login de usuarios.
- Gerenciamento do perfil do usuario autenticado.
- Cadastro de clientes com nome, CPF, e-mail, telefone e endereco.
- Validacao de CPF e e-mail unicos.
- Visualizacao, edicao e exclusao de clientes.
- Listagem paginada com 10 clientes por pagina.
- Mensagens de confirmacao apos as operacoes.

## Tecnologias

- PHP 8.3 ou superior
- Laravel 13
- Laravel Breeze para autenticacao
- SQLite como banco de dados padrao
- Blade, Vite, Tailwind CSS e Alpine.js
- PHPUnit para testes

## Requisitos

Antes de iniciar, instale:

- PHP 8.3+
- Composer
- Node.js e npm

## Instalacao

Clone o repositorio e entre na pasta do projeto:

```bash
git clone <URL_DO_REPOSITORIO>
cd sistemacadastrouser
```

Instale as dependencias e prepare a aplicacao:

```bash
composer run setup
```

Esse comando instala as dependencias PHP e JavaScript, cria o arquivo `.env`, gera a chave da aplicacao, executa as migrations e gera os arquivos de frontend.

Por padrao, o projeto usa SQLite. Caso o arquivo ainda nao exista, crie-o antes das migrations:

```powershell
if (!(Test-Path database\database.sqlite)) { New-Item database\database.sqlite -ItemType File }
php artisan migrate
```

Se preferir outro banco, ajuste as variaveis `DB_*` no arquivo `.env` antes de executar `php artisan migrate`.

## Antes de publicar no GitHub

O arquivo `.env` nunca deve ser versionado. Ele pode conter a chave da aplicacao, senhas e credenciais de servicos. Use o `.env.example` como modelo e configure os valores reais apenas no ambiente local ou no servidor.

Antes do primeiro commit, confirme que arquivos sensiveis estao sendo ignorados:

```powershell
git check-ignore -v .env database\database.sqlite storage\logs\laravel.log
```

Em producao:

- Defina `APP_ENV=production`.
- Defina `APP_DEBUG=false`.
- Configure uma `APP_KEY` exclusiva usando `php artisan key:generate`.
- Configure `APP_URL` com a URL oficial e utilize HTTPS.
- Nunca publique credenciais, tokens, dados de clientes ou o banco SQLite.
- Se uma chave ou senha ja tiver sido enviada ao GitHub, revogue-a e gere outra imediatamente. Apenas apagar o arquivo nao remove o segredo do historico.

Para criar o repositorio publico, revise os arquivos antes de adicionar ao staging:

```bash
git init
git add .
git status
git diff --cached --name-only
```

Confirme que `.env`, `database/database.sqlite`, arquivos de log e `vendor/` nao aparecem na lista. Depois, crie o primeiro commit e associe o repositorio remoto pelo GitHub.

## Executando localmente

Para iniciar o servidor Laravel:

```bash
php artisan serve
```

Acesse [http://localhost:8000](http://localhost:8000).

Durante o desenvolvimento do frontend, execute em outro terminal:

```bash
npm run dev
```

Para gerar os assets de producao:

```bash
npm run build
```

## Rotas principais

| Rota | Acesso | Descricao |
| --- | --- | --- |
| `/` | Publico | Pagina inicial |
| `/login` | Publico | Login de usuario |
| `/register` | Publico | Cadastro de usuario |
| `/dashboard` | Autenticado | Painel principal |
| `/clientes` | Autenticado | Listagem e gerenciamento de clientes |
| `/profile` | Autenticado | Edicao do perfil |

Todas as rotas de clientes exigem que o usuario esteja autenticado.

## Testes

Execute a suite de testes com:

```bash
composer test
```

Ou diretamente pelo Artisan:

```bash
php artisan test
```

## Estrutura relevante

```text
app/Http/Controllers/ClienteController.php  # Regras do CRUD de clientes
app/Models/Cliente.php                       # Modelo Cliente
database/migrations/                         # Estrutura do banco
resources/views/clientes/                    # Telas de clientes
routes/web.php                               # Rotas web e protecao por login
tests/                                       # Testes automatizados
```

## Licenca

Este projeto utiliza a licenca MIT.
