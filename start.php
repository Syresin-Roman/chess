<?php
// Запуск сайта на локальном компьютере. Вызывается из start.bat.
if (PHP_VERSION_ID < 80200) {
    exit('Нужен PHP 8.2 или новее, а установлен '.PHP_VERSION.PHP_EOL);
}

// Включаем недостающие расширения, не изменяя php.ini
$flags = [];
$extDir = dirname(PHP_BINARY).DIRECTORY_SEPARATOR.'ext';
foreach (['mbstring', 'openssl', 'pdo_sqlite', 'fileinfo'] as $ext) {
    if (! extension_loaded($ext)) {
        if (! $flags) {
            array_push($flags, '-d', 'extension_dir='.$extDir);
        }
        array_push($flags, '-d', 'extension='.$ext);
    }
}

$address = '127.0.0.1:8000';
$server = __DIR__.'/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php';
$command = array_merge([PHP_BINARY], $flags, ['-S', $address, $server]);

$process = proc_open($command, [STDIN, STDOUT, STDERR], $pipes, __DIR__.'/public');
sleep(1);
if (! proc_get_status($process)['running']) {
    exit('Сервер не запустился. Возможно, порт 8000 занят: закройте другое окно с сайтом.'.PHP_EOL);
}
echo PHP_EOL."Сайт работает: http://$address".PHP_EOL.'Не закрывайте это окно.'.PHP_EOL;
if (PHP_OS_FAMILY === 'Windows') {
    pclose(popen("start \"\" http://$address", 'r'));
}
proc_close($process);
