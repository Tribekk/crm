include .env

DOCKER_APP_CONTAINER_NAME ?= "yobox-box-app"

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
