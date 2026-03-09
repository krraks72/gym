build:
	docker-compose build

up:
	docker-compose up -d

ps:
	docker-compose ps

stop:
	docker-compose stop

rm:
	docker-compose rm -fv

connect:
	docker-compose exec base_falcon sh

rebuild:
	make stop
	make rm
	make build
	make up

db.migrate:
	docker exec ${container} sh -c "import"

cake.model:
	docker exec ${container} sh -c "bin/cake bake model ${model} --no-test --no-fixture --force"

cake.controller:
	docker exec ${container} sh -c "bin/cake bake controller ${controller} --no-test"

cake.template:
	docker exec ${container} sh -c "bin/cake bake template ${template}"

cake.all:
	docker exec ${container} sh -c "bin/cake bake all ${entity}"

cake.policy:
	docker exec ${container} sh -c "bin/cake bake policy --type ${type} ${entity}"
