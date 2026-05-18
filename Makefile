build:
	docker compose up -d --build

down:
	docker compose down

migrate:
	docker exec nginx-phpfpm php artisan migrate --seed
