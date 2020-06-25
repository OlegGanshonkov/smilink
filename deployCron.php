<?php
$file = '/var/www/smilist.ru/web/deploy.txt';

$branch = @file_get_contents($file);

$branches = $branch ? explode(';', $branch) : [];

$command = '';
if (count($branches) > 0) {
    foreach ($branches as $item) {
        if (!empty($item)) {
            $and = ($command == '') ? '' : ' && ';
            if ($item == 'master'){
                $command .= $and . ' ' . 'sudo -u root /var/www/smilist.ru/deploy';
            } else {
                $command .= $and . ' ' . 'sudo -u root /var/www/' . $item . '.smilist.ru/deploy';
            }
        }
    }
}

echo $command;
die;

if (!empty($command)) {
    //$command = 'sudo -u root ' . __DIR__ . '/deploy';
    //shell_exec($command);
    //@file_put_contents($file, '');
}


