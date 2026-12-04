# Stream CSV rows with a bounded memory footprint

This Laravel 13 example contains a focused implementation and a standalone PHPUnit suite.

~~~sh
composer install
composer test
~~~

## Add this to an existing Laravel project

1. Use Laravel 13 and PHP 8.3 or newer.
2. Copy `CsvDownload.php` to `app/Services/CsvDownload.php`. Change its namespace to `App\Services` and import `App\Services\CsvDownload` wherever you use it.
3. Inject CsvDownload into an authenticated export controller and authorize the inventory scope before constructing the row iterable.
4. Pass a lazy iterable from your database query. The example exports numeric columns only and sends a fixed attachment filename.
5. Use the example below in the application location described above. Replace model variables with records from your application.

   ~~~php
   return app(CsvDownload::class)->download([
       ['item_id' => 7, 'quantity' => 2],
   ]);
   ~~~

6. Download a test export and confirm the header and numeric data rows are present. Copy `CsvDownloadTest.php` to `tests/Unit/CsvDownloadTest.php`, adapt its namespace and implementation import, and run `php artisan test --filter=CsvDownloadTest`.

[Laravel documentation](https://laravel.com/docs/13.x/responses)
