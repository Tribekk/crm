include .env

DOCKER_APP_CONTAINER_NAME ?= "yobox-box-app"

.PHONY: init
init:
	docker exec -it ${DOCKER_APP_CONTAINER_NAME} php artisan db:seed

.PHONY: fresh
fresh:
	docker exec -it ${DOCKER_APP_CONTAINER_NAME} php artisan migrate:fresh --seed

.PHONY: fresh-dev
fresh-dev:
	docker exec -it ${DOCKER_APP_CONTAINER_NAME} php artisan migrate:fresh --seed
	docker exec -it ${DOCKER_APP_CONTAINER_NAME} php artisan db:seed --class=DummyDataSeeder

.PHONY: bash
bash:
	@docker exec -it ${DOCKER_APP_CONTAINER_NAME} /bin/bash

.PHONY: pa
pa:
	@docker exec -it ${DOCKER_APP_CONTAINER_NAME} php artisan $(args)

.PHONY: migrate
migrate:
	@docker exec -it ${DOCKER_APP_CONTAINER_NAME} php artisan migrate

.PHONY: rollback
rollback:
	@docker exec -it ${DOCKER_APP_CONTAINER_NAME} php artisan migrate:rollback

.PHONY: composer
composer:
	@docker exec -it ${DOCKER_APP_CONTAINER_NAME} composer $(args)

.PHONY: test
test:
	@docker exec -it ${DOCKER_APP_CONTAINER_NAME} php artisan test

.PHONY: deals
deals:
	@docker exec -it ${DOCKER_APP_CONTAINER_NAME} php artisan db:seed --class="App\Modules\Crm\Database\Seeds\TestDealsSeeder"

.PHONY: boards
boards:
	@docker exec -it ${DOCKER_APP_CONTAINER_NAME} php artisan db:seed --class="App\Modules\rm\Database\Seeds\BoardsSeeder"



