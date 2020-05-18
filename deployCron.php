<?php
$file = __DIR__ . '/web/deploy.txt';

$branch = @file_get_contents($file);

if ($branch === 'master') {
    $command = 'sudo -u root ' . __DIR__ . '/deploy';
    shell_exec($command);
    @file_put_contents($file, '');
}

