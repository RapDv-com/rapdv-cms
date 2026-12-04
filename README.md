# RapDv - Blog CMS

The quickest way to deploy your own blog! It's an example application that uses [RapDv - Rapid Development Framework](https://rapdv.com) v2.

## Demo
[https://cms.rapdv.com](https://cms.rapdv.com)  

## Requirements
- PHP 8.4 or newer, with extensions: `curl`, `dom`, `fileinfo`, `gd` (with WebP), `mbstring`, `pdo_mysql`
- [Composer](https://getcomposer.org)
- MariaDB

## Before running it
- Install RapDv submodule: `git submodule update --init --recursive`
- Install all dependencies: `composer install`
- Start MariaDB (see below)
- Copy `.env.example` to `.env`, and set correct values in `.env` file

### To start MariaDB database locally in dev mode
`docker run -d --name mariadb -e MARIADB_DATABASE=rapdv-cms-dev -e MARIADB_ROOT_PASSWORD=password -p 3306:3306 mariadb`

In development mode, migrations run automatically when files in `migrations/` change. You can also run them yourself:
```
php rapdv migration:run
```

## Run application in development
`php rapdv start`

It starts the PHP development server on `http://localhost:3000` and recurring tasks.  
There is no build step. Change any file in `server` or `client`, refresh the page and see your changes.

## Run tests
`php rapdv test`

## Run application in production
See [Deploying to Production](submodules/rapdv/DOCS.html#DeployingToProduction) in RapDv docs. In short:
- Set `APP_ENV=production` in `.env`
- Install dependencies: `composer install --no-dev --optimize-autoloader`
- Run migrations: `php rapdv migration:run`
- Serve the `public` folder with PHP-FPM and a web server, e.g. Caddy
- Run recurring tasks with `php rapdv tasks` as a system service

## All commands
```
php rapdv start                  Starts the development server and recurring tasks
php rapdv tasks                  Runs recurring tasks all the time
php rapdv tasks:run              Runs due recurring tasks once, e.g. from cron
php rapdv migration:new <Name>   Creates a new SQL migration in migrations/
php rapdv migration:run          Runs migrations, which weren't run yet
php rapdv migration:rollback     Reverts the last migration
php rapdv test                   Runs tests with PHPUnit
```

## Application structure
- `server/App.php` - The starting point of the server, where you can see the whole app: pages, layout, models, roles and tasks
- `client/App.js` - The starting point of the client, where you can see logic of all pages
- `server` - Back-end code: pages in `server/pages`, each with its HTML in its own methods, and models in `server/entities`
- `server/pages/base` - Layout of all pages and the error page
- `client` - Front-end code: plain JavaScript modules and CSS, loaded by the browser without building
- `migrations` - SQL migrations of the database
- `public/index.php` - Handles all HTTP requests
- `submodules/rapdv` - RapDv framework

### Coding style
- Every file needs to have name in PascalCase and be a class. UI components are the exception: each one is a function with the name of its file.
- All code should be written in an object-oriented way, and all functions should be methods of a class, except UI components
- Write the HTML of a page in its own methods, next to its logic. Don't separate views from pages.
- Don't use variables with single letter names, except for loop counters. Use descriptive names for variables and functions.
- Don't use magic numbers, use constants with descriptive names instead.

---

### Creator

Crafted with care at **[Digital Jetty](https://digitaljetty.com)** - Software design and development company.  
Need a hand with your next project? [Get in touch](https://digitaljetty.com/services).
