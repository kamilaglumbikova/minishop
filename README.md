# MiniShop

Malý e-shop s administrací a REST API postavený na Symfony.
Vzniká jako studijní a portfolio projekt, postupně po lekcích.

## Technologie

- PHP 8.4, Symfony 8.2
- Twig
- Doctrine ORM

## Spuštění

    git clone https://github.com/kamilaglumbikova/minishop.git
    cd minishop
    composer install

Vytvoř soubor `.env.local` s připojením k databázi (SQLite):

    DATABASE_URL="sqlite:///%kernel.project_dir%/var/data.db"

Vytvoř tabulky a nahraj ukázková data:

    php bin/console doctrine:migrations:migrate
    php bin/console doctrine:fixtures:load

Spusť server:

    symfony serve

Aplikace pak běží na https://127.0.0.1:8000/products

## REST API

| Metoda | Endpoint           | Popis              | Odpověď                  |
| ------ | ------------------ | ------------------ | ------------------------ |
| GET    | /api/products      | Seznam produktů    | 200                      |
| GET    | /api/products/{id} | Detail produktu    | 200, 404                 |
| POST   | /api/products      | Vytvoření produktu | 201, 422 (neplatná data) |
| DELETE | /api/products/{id} | Smazání produktu   | 204, 404                 |

Příklad vytvoření produktu:

    curl -X POST http://127.0.0.1:8000/api/products \
      -H "Content-Type: application/json" \
      -d '{"name":"Čepice","sku":"CAP-01","price":399}'

## Co projekt umí

- [x] Seznam a detail produktů (routing, controller, Twig)
- [x] Produkty v databázi (Doctrine)
- [x] Formuláře a administrace
- [x] REST API
- [x] Testy
