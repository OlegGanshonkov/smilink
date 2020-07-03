<?php
$file = '/var/www/smilist.ru/web/deploy.txt';

$branch = @file_get_contents($file);

$branches = $branch ? explode(';', $branch) : [];

$command = '';
if (count($branches) > 0) {
    foreach ($branches as $item) {
        if (!empty(trim($item))) {
            $and = ($command == '') ? '' : ' && ';
            if ($item == 'master'){
                $command .= $and . '' . 'sudo -u root /var/www/smilist.ru/deploy';
            } else {
                $command .= $and . '' . 'sudo -u root /var/www/' . $item . '.smilist.ru/deploy';
            }
        }
    }
}

if (!empty($command)) {
    shell_exec($command);
    @file_put_contents($file, '');
}


