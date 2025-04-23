owner != whoami

run:
	docker compose --profile dev up -d

start:
	docker compose --profile dev up

stop:
	docker compose --profile dev stop

migrate:
	docker exec -it development-processes-web-1 php bin/console --no-interaction d:m:m

db:
	docker exec -it development-processes-db-1 mysql -udevelopment-processes-user -p

db-root:
	docker exec -it development-processes-db-1 mysql -uroot -p




wsh:
	docker exec -it development-processes-web-1 bash

vsh:
	docker exec -it development-processes-vue-1 sh

dsh:
	docker exec -it development-processes-db-1 bash

owner:
	sudo chown -R $(owner):$(owner) ./development-processes-*



tests: tests-front tests-back

tests-front:
	docker exec -it development-processes-vue-1 npm run test

tests-back:
	docker exec -it development-processes-web-1 php bin/phpunit --testdox




# PRODUCTION COMMANDS
stop-prod:
	docker compose --profile prod stop

build:
	docker compose build --no-cache

run-prod: build
	docker compose --profile prod up --build -d

migrate-prod:
	docker exec -it development-processes-back-1 php bin/console --no-interaction d:m:m
