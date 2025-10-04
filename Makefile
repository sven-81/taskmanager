PROJECT_NAME=laravel-app
SAIL=./vendor/bin/sail


init:
	@docker compose run --rm laravel bash -c "composer create-project laravel/laravel src && cd src && php artisan sail:install --with=mariadb"
	@docker compose down
	@echo "Laravel Projekt erfolgreich initialisiert. Starte mit 'make up'."

up:
	cd src && $(SAIL) up -d

down:
	cd src && $(SAIL) down

bash:
	cd src && $(SAIL) bash

migrate:
	cd src && $(SAIL) artisan migrate

fresh:
	cd src && $(SAIL) artisan migrate:fresh --seed

logs:
	cd src && $(SAIL) logs -f


coverage:
	cd src && $(SAIL) exec laravel.test php -d xdebug.mode=coverage ./vendor/bin/phpunit --coverage-text

#=================== Composer ================================

ci:
	cd src && ./vendor/bin/sail composer install

cu:
	cd src && ./vendor/bin/sail composer update

ca:
	cd src && ./vendor/bin/sail composer dump-autoload

