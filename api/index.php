<?php

foreach (['/tmp/cache/data', '/tmp/cache/locks', '/tmp/views'] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

require __DIR__ . '/../public/index.php';
