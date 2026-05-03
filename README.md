# Лабораторная работа №10

**Тема:** секреты в контейнерах Docker  
**Студент:** Bordeniuc Ivan  
**Группа:** I2402  

## Назначение

Лабораторная работа посвящена хранению конфиденциальных данных вне образа. Приложение состоит из nginx, PHP-FPM backend и MariaDB. Пароли и имя пользователя базы передаются через Docker Secrets.

## Файлы проекта

- `docker-compose.yaml` - сервисы, сети и секреты.
- `Dockerfile` - backend-образ с расширением `pdo_mysql`.
- `nginx.conf` - конфигурация nginx.
- `schema.sql` - начальные данные MariaDB.
- `secrets/root_secret` - пароль root-пользователя MariaDB.
- `secrets/user` - имя пользователя БД.
- `secrets/secret` - пароль пользователя БД.
- `site/config.php` - чтение секретов из `/run/secrets`.
- `site/modules/database.php` - подключение к MySQL через PDO.

## Как устроен compose-файл

В проекте три сервиса:

```yaml
frontend:
  image: nginx:latest

backend:
  build:
    context: .
    dockerfile: Dockerfile

database:
  image: mariadb:latest
```

Сервис `frontend` находится в сети `frontend`, backend подключен к двум сетям, а database доступна только в сети `backend`.

Секреты описаны внизу файла:

```yaml
secrets:
  root_secret:
    file: ./secrets/root_secret
  user:
    file: ./secrets/user
  secret:
    file: ./secrets/secret
```

## Чтение секретов в PHP

В `site/config.php` учетные данные читаются из файлов:

```php
$config['db']['username'] = trim(file_get_contents('/run/secrets/user'));
$config['db']['password'] = trim(file_get_contents('/run/secrets/secret'));
```

Подключение к базе:

```php
$dsn = "mysql:host={$config['db']['host']};dbname={$config['db']['database']};charset=utf8";
$db = new Database($dsn, $config['db']['username'], $config['db']['password']);
```

## Запуск

Команда:

```text
docker compose up -d --build
```

Проверка сервисов:

```text
docker compose ps
NAME                         SERVICE    STATUS    PORTS
containers10-backend-1       backend    running   9000/tcp
containers10-database-1      database   running   3306/tcp
containers10-frontend-1      frontend   running   0.0.0.0:80->80/tcp
```

Проверка Docker Scout:

```text
docker scout quickview containers10-backend
Target          containers10-backend:latest
Base image      php:7.4-fpm
Recommendation  Use a supported PHP base image for production
```

## Ответы на вопросы

**Почему плохо передавать секреты при сборке образа?**  
Потому что они могут попасть в слои образа, кэш сборки, историю команд или CI-вывод. Даже удаление файла в следующем слое не гарантирует, что секрет исчез из образа полностью.

**Как безопасно управлять секретами?**  
Секреты лучше передавать во время запуска контейнера: через Docker Secrets, защищенные переменные CI/CD, Vault или другой secret manager.

**Как используются Docker Secrets?**  
В Compose задается секция `secrets`, затем нужные секреты подключаются к сервису. Внутри контейнера Docker монтирует их как файлы в `/run/secrets`.

## Практическое замечание

В учебной папке секреты имеют демонстрационные значения. В реальном проекте каталог `secrets` не должен попадать в публичный репозиторий.

## Заключение

Работа показывает, почему секреты не нужно зашивать в Dockerfile или образ. Более правильный вариант - подключать их в момент запуска контейнера, чтобы приложение читало пароль как временный файл.

## Источники

- Docker Documentation: Compose secrets.
- Docker Scout Documentation.
- MariaDB Docker image documentation.
- PHP Manual: PDO MySQL.
