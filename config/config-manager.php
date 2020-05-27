<?php

return [
    'class' => 'yii2tech\config\Manager',
    'storage' => [
        'class' => 'yii2tech\config\StoragePhp',
        'fileName' => '@app/config/config-manager-values.php',
    ],
    'autoRestoreValues' => true,
    'items' => [
        'news_rssCompany' => [
            'label' => 'Количество привязываемых новостей (к компании), при создании новой компаний.',
            'description' => '(числовое значение)',
            'rules' => [
                ['integer'],
            ],
            'value' => '',
        ],
        'seo_robots' => [
            'label' => 'Robots TXT',
            'description' => '(код robots.txt)',
            'rules' => [
                ['string'],
            ],
            'value' => '',
            'inputOptions' => [
                'type' => 'codeMirrorText',
            ],
        ],
        'seo_google_analytic' => [
            'label' => 'Код Google аналитик',
            'description' => '(код GoogleAnalytics)',
            'rules' => [
                ['string'],
            ],
            'value' => '',
            'inputOptions' => [
                'type' => 'codeMirrorJS',
            ],
        ],
        'seo_yandex_metrika' => [
            'label' => 'Код Яндекс метрики',
            'description' => '(код yandexMetrika)',
            'rules' => [
                ['string'],
            ],
            'value' => '',
            'inputOptions' => [
                'type' => 'codeMirrorJS',
            ],
        ]
    ],
];