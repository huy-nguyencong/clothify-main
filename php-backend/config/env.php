<?php


function loadEnv($path = __DIR__ . '/../env.php')
{
    if (!file_exists($path)) {
        throw new Exception('env.php file not found at: ' . $path);
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }

        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);

        $value = trim($value, '"\'');

        putenv("$key=$value");
        $_ENV[$key] = $value;

        if (!defined($key)) {
            define($key, $value);
        }
    }
}

loadEnv();
?>