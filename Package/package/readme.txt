1. Copykan + rewrite file platform_check.php ke folder vendor/composer
2. Copykan 2 file dll ke folder laragon\bin\php\{versiphp}\ext
3. Tambahkan baris berikut ke file php.ini di folder laragon\bin\php\{versiphp}
extension=sqlsrv
extension=pdo_sqlsrv
4. Ubah parameter di php.ini untuk short_open_tags dari off menjadi on.
