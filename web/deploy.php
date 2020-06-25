<?php
$file = __DIR__ . '/deploy.txt';

$z = @file_get_contents('php://input');
$branch = '';
if (!empty($z)) {
    $z = json_decode($z, true);
    $ref = @$z['ref'];

    if ($ref) {
        $branch = str_replace('refs/heads/', '', $ref);

        if ($branch) {
            switch ($branch) {
                case 'dev2':
                    @file_put_contents($file, 'dev2;', FILE_APPEND);
                    break;
                case 'dev3':
                    @file_put_contents($file, 'dev3;', FILE_APPEND);
                    break;
                case 'master':
                    @file_put_contents($file, 'master;', FILE_APPEND);
                    break;
                case 'abtest':
                    @file_put_contents($file, 'abtest;', FILE_APPEND);
                    break;
            }
        }
    }
}

echo ".." . $branch;