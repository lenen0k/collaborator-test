.PHONY: build up down test shell

build:
	docker compose build

up:
	docker compose up -d --build

down:
	docker compose down

test:
	docker compose exec app ./vendor/bin/phpunit --configuration phpunit.xml

shell:
	docker compose exec app bash
