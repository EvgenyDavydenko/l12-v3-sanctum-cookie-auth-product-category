build:
	docker compose up -d --build

down:
	docker compose down

migrate:
	docker exec nginx-phpfpm php artisan migrate --seed

front:
	rm -rf ./frontend/dist
	mkdir ./frontend/dist
	docker compose up -d --build
	docker exec nodejs-trixie npm run build
	docker exec nginx-phpfpm php artisan migrate --seed
