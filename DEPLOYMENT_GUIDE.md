# Руководство по развертыванию (деплою) KADIS Beauty на сервер / хостинг

Данное руководство описывает полный процесс переноса интернет-магазина **KADIS Beauty (Laravel 13)** на боевой сервер или хостинг.

---

## 📁 Подготовленные файлы и скрипты в проекте

В корне проекта подготовлен полный набор для быстрого и безопасного деплоя:

1. [`.env.production.example`](file:///Users/jmaxess/Desktop/kadiss/.env.production.example) — образец файла окружения с боевыми настройками безопасности, сессий, почты и базы данных.
2. [`nginx.kadis.conf`](file:///Users/jmaxess/Desktop/kadiss/nginx.kadis.conf) — готовый конфигурационный файл Nginx с поддержкой SSL (Let's Encrypt), HTTP/2, сжатия Gzip, кэширования статики и заголовков безопасности.
3. [`deploy.sh`](file:///Users/jmaxess/Desktop/kadiss/deploy.sh) — скрипт автоматического обновления сайта на VPS (zero-downtime, миграции, кэш, права).
4. [`create_deploy_archive.sh`](file:///Users/jmaxess/Desktop/kadiss/create_deploy_archive.sh) — скрипт для автоматической сборки чистого ZIP-архива (без `node_modules` и тестов, но с готовыми `vendor` и `public/build`) для загрузки на виртуальный хостинг.
5. [`database/kadis_production_init.sql`](file:///Users/jmaxess/Desktop/kadiss/database/kadis_production_init.sql) — полный дамп базы данных со всеми товарами, категориями, связями и настройками (54 МБ).
6. [`.htaccess`](file:///Users/jmaxess/Desktop/kadiss/.htaccess) — корневой файл перенаправления запросов в папку `public/` с защитой от скачивания `.env`, `.git` и других системных файлов.

---

## Вариант 1: Развертывание на VPS / VDS сервере (Ubuntu / Debian + Nginx)

Этот вариант рекомендуется для максимальной скорости и полного контроля.

### 1. Подготовка сервера
Убедитесь, что на сервере установлены:
- PHP 8.2 или 8.3 (с расширениями: `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `json`, `mbstring`, `openssl`, `pcre`, `pdo_mysql`, `tokenizer`, `xml`)
- MySQL 8.0+ или MariaDB 10.5+
- Nginx
- Composer 2+

```bash
sudo apt update && sudo apt install -y nginx mysql-server php8.3-fpm php8.3-mysql php8.3-mbstring php8.3-xml php8.3-bcmath php8.3-curl php8.3-zip php8.3-gd unzip
```

### 2. Клонирование / загрузка проекта
Перенесите проект в `/var/www/kadis`:
```bash
cd /var/www
git clone <ваш_репозиторий> kadis # Либо распакуйте архив
cd kadis
```

### 3. Настройка окружения `.env`
```bash
cp .env.production.example .env
nano .env
```
Заполните реквизиты вашей базы данных:
- `DB_DATABASE=...`
- `DB_USERNAME=...`
- `DB_PASSWORD=...`
- `APP_URL=https://kadis.by`
- `APP_KEY=base64:pReh2gvuQbeh5Kd3bWs3ZTRTFdxO8iYXcgVAgrllYLA=` (или сгенерируйте новый `php artisan key:generate`)

### 4. Импорт базы данных
```bash
mysql -u kadis_user -p kadis_db < database/kadis_production_init.sql
```
Либо через стандартные миграции Laravel:
```bash
php artisan migrate --force
```

### 5. Права доступа и символическая ссылка
```bash
sudo chown -R www-data:www-data /var/www/kadis
sudo chmod -R 775 /var/www/kadis/storage /var/www/kadis/bootstrap/cache
php artisan storage:link
```

### 6. Настройка Nginx и SSL
Скопируйте подготовленный файл:
```bash
sudo cp nginx.kadis.conf /etc/nginx/sites-available/kadis.by.conf
sudo ln -s /etc/nginx/sites-available/kadis.by.conf /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```
Получение бесплатного SSL-сертификата Let's Encrypt:
```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d kadis.by -d www.kadis.by
```

### 7. Запуск деплой-скрипта
```bash
./deploy.sh
```

---

## Вариант 2: Развертывание на виртуальном (Shared) хостинге (cPanel, Beget, HostFly, Timeweb)

Если у вас обычный хостинг без терминала root:

1. **Создайте архив на локальном компьютере:**
   Запустите скрипт:
   ```bash
   ./create_deploy_archive.sh
   ```
   В корне проекта появится файл вида `kadis_production_20260928_xxxxxx.zip`.

2. **Загрузка на хостинг:**
   - Зайдите в панель управления хостингом (Файловый менеджер или FTP).
   - Загрузите созданный ZIP-архив в корневую папку сайта (`public_html` или `kadis.by/public_html`).
   - Распакуйте архив.

3. **База данных:**
   - В панели хостинга создайте базу данных MySQL и пользователя.
   - Откройте **phpMyAdmin**, выберите созданную базу и нажмите **«Импорт»**.
   - Выберите файл [`database/kadis_production_init.sql`](file:///Users/jmaxess/Desktop/kadiss/database/kadis_production_init.sql) и нажмите «Вперед».

4. **Файл конфигурации `.env`:**
   - Переименуйте `.env.production.example` в `.env`.
   - Отредактируйте параметры БД: `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
   - Убедитесь, что `APP_DEBUG=false`, а `APP_URL=https://kadis.by`.

5. **Точка входа сайта (Document Root):**
   - **Вариант А (рекомендуемый):** В настройках сайта на хостинге укажите корень сайта: `public_html/public` (или `kadis.by/public`).
   - **Вариант Б:** Если хостинг не позволяет изменить корневую папку, встроенный файл [`.htaccess`](file:///Users/jmaxess/Desktop/kadiss/.htaccess) в корне проекта автоматически безопасно перенаправит все запросы в папку `public/` и заблокирует прямой доступ к `.env` и коду.

---

## ⏱️ Настройка Cron (Планировщик задач)

Чтобы в магазине автоматически очищались устаревшие корзины, формировались отчеты и отрабатывали фоновые задачи, добавьте в Cron (вкладка «Планировщик задач / Cron» на хостинге или `crontab -e` на VPS):

```bash
* * * * * cd /var/www/kadis && php artisan schedule:run >> /dev/null 2>&1
```

---

## ✉️ Проверка отправки писем (SMTP)

Для того чтобы уведомления о заказах доходили до клиентов и администраторов, в файле `.env` укажите реальные реквизиты почты:
```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.yandex.ru       # или ваш почтовый сервер
MAIL_PORT=465
MAIL_USERNAME=info@kadis.by    # ваш почтовый ящик
MAIL_PASSWORD="ваш_пароль_приложения"
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="info@kadis.by"
MAIL_FROM_NAME="KADIS Beauty"
```
