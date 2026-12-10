# Sistema de Controle de Devoluções

Fiz este sistema para acompanhar devoluções desde o recebimento até a conclusão. A ideia era sair do controle manual e reunir cadastro, itens, anexos, histórico e relatórios no mesmo lugar.

O projeto foi feito por iniciativa própria e não entrou em produção. Não há dados reais de empresa neste repositório.

## O que o sistema faz

- Cadastro e acompanhamento das devoluções
- Dashboard com indicadores e gráficos
- Usuários com permissões por setor
- Histórico das alterações e auditoria
- Upload de anexos
- Relatórios em Excel e PDF

## Tecnologias

PHP 8.3, Laravel 13, MySQL, Bootstrap 5, JavaScript e Chart.js.

## Rodando o projeto

Você precisa ter PHP 8.3 ou mais recente, Composer, Node.js e MySQL instalados.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Depois de configurar o banco no `.env`:

```bash
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

O seeder cria um usuário para teste local:

- E-mail: `admin@example.com`
- Senha: a que estiver em `DEMO_USER_PASSWORD` no `.env`. No exemplo, é `demo12345`.

Também escrevi sobre o projeto no [LinkedIn](https://lnkd.in/p/d8qqdesG).
