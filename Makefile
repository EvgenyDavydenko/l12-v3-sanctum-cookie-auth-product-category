build:
	docker compose up -d --build

down:
	docker compose down

migrate:
	docker exec nginx-phpfpm php artisan migrate --seed

prod:
	rm -rf ./frontend/dist
	mkdir ./frontend/dist
	docker compose up -d --build
	docker exec nodejs-trixie npm run build
	docker exec nginx-phpfpm php artisan migrate --seed

install:
	docker compose up -d --build
	docker exec --user www-data nginx-phpfpm composer install
	docker exec nodejs-trixie npm i
	docker exec nginx-phpfpm sh -c "if [ ! -f .env ]; then cp .env.example .env; fi"
	docker exec nginx-phpfpm php artisan key:generate
	docker exec nginx-phpfpm php artisan migrate --seed
	docker exec -u root nodejs-trixie chmod 777 /home/node/app/dist
	docker exec nodejs-trixie npm run build
