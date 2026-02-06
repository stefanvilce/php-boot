# mateonline
Mateonline.net versiunea 2026

## Important

Aceasta este versiunea de site din anul 2026. Pentru partea de utilizator, nu administrare continut.


## Configurarea Composer



În public_html (root):

`composer init   # dacă nu ai încă composer.json`


Adaugi PSR-4:
```
"autoload": {
    "psr-4": { "App\\": "app/" }
}
```


Rulezi:

``` cmd

composer install
# sau dacă ai deja vendor
composer dump-autoload -o
```


## Pornirea serverului PHP

``` bash

php -S localhost:8000
```
