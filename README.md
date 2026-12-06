# Portal de Consulta Processual

Consulta de processos judiciais com filtros, painel de detalhes e lista de favoritos

## Tecnologia utilizadas

- PHP 8.2 + Symfony 7.4
- Doctrine ORM + Migrations
- MySQL 8.4 (Docker)
- Twig + Twig Components
- Bootstrap 5.3, Stimulus e AssetMapper (sem Node/Webpack)
- Ícones Lucide via Symfony UX Icons

## Como rodar

Pré-requisitos: PHP 8.2+, Composer e Docker

```bash
composer install
docker compose up -d
php bin/console doctrine:migrations:migrate -n
php bin/console doctrine:fixtures:load -n
```

Para subir o servidor:

```bash
php -S localhost:8000 -t public
```

ou se tiver o Symfony CLI

```bash
symfony serve
```

Acesse http://localhost:8000

O MySQL sobe na porta **3316** para não conflitar com outro MySQL instalado na máquina


