<?php
$file = __DIR__ . '/deploy.txt';
@file_put_contents($file, 'master');
echo ".";

