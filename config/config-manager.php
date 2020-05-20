<?php

return [
    'class' => 'yii2tech\config\Manager',
    'storage' => [
        'class' => 'yii2tech\config\StoragePhp',
        'fileName' => '@app/config/config-manager-values.php',
    ],
    'autoRestoreValues' => true,
    'items' => [
        'rss_company' => [
            'label' => 'Количество добавления новостей (RSS) при создании новой компаний',
            'description' => '(числовое значение)',
            'rules' => [
                ['integer'],
            ],
            'value' => '',
        ],
    ],
];