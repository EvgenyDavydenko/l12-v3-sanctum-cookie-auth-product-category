## Laravel12 Vue3 - каталог товаров\категорий с административной панелью для их управления

### Развернуть проект:

* склонируйте репозиторий
* зайти в корень проекта
* выполнить ```make install```
* в браузере зайти на http://localhost:8080

---
### Процесс создания проекта:
* Поднять контейнеры
```
mkdir frontend backend
docker compose up -d --build
```

* Creating a Laravel Project and Install Laravel Sanctum
```
docker exec -it --user www-data nginx-phpfpm bash
composer create-project "laravel/laravel:^12.0" ./

php artisan install:api
rm database/migrations/***_create_personal_access_tokens_table.php
php artisan config:publish cors
```

* Creating a Vue Application with Vue-Router, Axios and BootstrapCSS
```
docker exec -it nodejs-trixie bash
npm create vue@latest
npm install
npm i axios bootstrap@5.3.8
```

* Simple Auth
---
1.  Настроить подключение к БД в .env
2.  Реализация аутентификации на сервере
3.  Запрос на получение токена и приватный эндпоинт
4.  Перезапустить контейнер со стартом фронтенда и миграциями
---

* Реализация аутентификации на клиенте

* Вывод списка товаров с пагинацией
```
php artisan make:model Product -mf
php artisan make:controller ProductIndexController
php artisan make:resource ProductResource
```

* Фильтрация товаров по категории
```
php artisan make:model Category -mf
php artisan make:controller CategoryIndexController
php artisan make:resource CategoryResource
php artisan make:migration add_category_id_to_products_table
```

* Показать и удалить товар
```
php artisan make:controller ProductShowController
php artisan make:controller ProductDeleteController
```

* Создание и обновление товара
```
php artisan make:controller ProductStoreController
php artisan make:controller ProductUpdateController
php artisan make:request ProductStoreRequest
php artisan make:request ProductUpdateRequest
```

* Добавить поля для фильтрации и возможность сортировки

Фильтры (через query-параметры):
- q — поиск по подстроке в name
- price_from, price_to
- category_id
- in_stock (true/false)
- rating_from

Сортировка:
параметр sort с допустимыми значениями: price_asc, price_desc, rating_desc, newest.

```
php artisan make:migration add_in_stock_and_rating_to_products_table
php artisan make:request ProductIndexRequest
```
