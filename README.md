# 1) 依存インストール
composer install

# 2) .env 作成＆DB設定（DB名・ユーザー・パス）
cp .env.example .env
php artisan key:generate

# 3) DBを初期化してダミーデータ投入
php artisan migrate:fresh --seed

# 4) 起動
php artisan serve
# http://127.0.0.1:8000
# book-review-api
