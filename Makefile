USER_ID := $(shell id -u)
GROUP_ID := $(shell id -g)

export USER_ID
export GROUP_ID

install:
	@echo "Installing dependencies..."
	docker compose build
	docker compose down -v
	docker compose up -d

build:
	@echo "Building containers..."
	docker compose build

start:
	@echo "Starting containers..."
	docker compose up -d

stop:
	@echo "Stopping containers..."
	docker compose down

restart: stop start

console:
	@echo "Running console command..."
	docker compose exec php bin/console $(c)

composer:
	@echo "Running composer..."
	docker compose exec php composer $(c)

bash:
	@echo "Entering container..."
	docker compose exec php bash

logs:
	@echo "Showing logs..."
	docker compose logs -f

tests:
	@echo "Running tests..."
	docker compose exec php bin/phpunit
