## Стандартная установка


```shell
cp .env.example .env
```

```shell
cp docker-compose.yml.example docker-compose.yml
```

```shell
docker-compose build
```

```shell
docker-compose up -d
```

```shell
docker-compose exec app composer install
```

```shell
docker-compose exec app php artisan migrate --seed
```

Для заполнения таблиц тестовыми данными
```shell
docker-compose exec app php artisan db:seed --class=DummyDataSeeder
```

## Для Windows

```shell
cp docker-compose.yml.example-win docker-compose.yml
```

```shell
docker volume create --name=pgdata
```

## Настройка

* необходимо указать KONTUR_API_KEY в .env
* необходимо указать DADATA_TOKEN и DADATA_SECRET в .env

## FRONTEND

```shell
yarn install
yarn dev
```
