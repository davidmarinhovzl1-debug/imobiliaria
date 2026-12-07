# Imobiliária

Trabalho Prático 01 de Programação Web - Servidor I (CTeSP DWDM).

- **Nome:** (preencher)
- **Número:** (preencher)
- **Tema:** Imobiliária (imóveis e concelhos, relação 1:N, filtro por venda ou arrendamento)

## Como pôr a correr

Requisitos: PHP, Composer e MySQL.

1. Clonar o repositório e entrar na pasta.
2. `composer install`
3. Copiar `.env.example` para `.env` e preencher `DB_USERNAME` e `DB_PASSWORD`.
4. `php artisan key:generate`
5. Criar a base de dados: `CREATE DATABASE imobiliaria;`
6. `php artisan migrate:fresh --seed`
7. `php artisan serve` e abrir http://127.0.0.1:8000

## Declaração de uso de IA

O código inicial deste projeto (migrations, modelos, seeders, controllers, rotas, views, CSS e este README) foi gerado pelo Claude (Anthropic) a partir do enunciado.

Alterações feitas por mim: (descrever)
