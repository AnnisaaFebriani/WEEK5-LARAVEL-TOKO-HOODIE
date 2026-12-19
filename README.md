Download semua file simpan di www laragon 
Buka phpMyadmin, import file sql dengan nama database sama dengan yang ada di file .env
Buka terminal projek
Jalankan :
-Composer install
-cp .env.example .env
-php artisan key:generate
-php artisan storage:link
-php artisan serve
