# MiniShop

Malý e-shop s administrací a REST API postavený na Symfony.
Vzniká jako studijní a portfolio projekt, postupně po lekcích.

## Technologie

- PHP 8.4, Symfony 8.2
- Twig
- Doctrine ORM (připravuje se)

## Spuštění

    git clone https://github.com/kamilaglumbikova/minishop.git
    cd minishop
    composer install
    symfony serve

Aplikace pak běží na https://127.0.0.1:8000/products

## Co projekt umí

- [x] Seznam a detail produktů (routing, controller, Twig)
- [x] Produkty v databázi (Doctrine)
- [ ] Formuláře a administrace
- [ ] REST API
- [ ] Testy
