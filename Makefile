PROJECT_NAME=laravel-app

init:
	@docker compose run --rm laravel bash -c "composer create-project laravel/laravel src && cd src && php artisan sail:install --with=mariadb"
	@docker compose down
	@echo "Laravel Projekt erfolgreich initialisiert. Starte mit 'make up'."

up:
	cd src && ./vendor/bin/sail up -d

down:
	cd src && ./vendor/bin/sail down

bash:
	cd src && ./vendor/bin/sail bash

migrate:
	cd src && ./vendor/bin/sail artisan migrate

fresh:
	cd src && ./vendor/bin/sail artisan migrate:fresh --seed

logs:
	cd src && ./vendor/bin/sail logs -f


#=================== Composer ================================

ci:
	cd src && ./vendor/bin/sail composer install

cu:
	cd src && ./vendor/bin/sail composer update

ca:
	cd src && ./vendor/bin/sail composer dump-autoload

