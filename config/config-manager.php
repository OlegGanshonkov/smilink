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
        'news_yandex_rtb' => [
            'label' => 'Код Yandex RTB',
            'description' => '(код)',
            'rules' => [
                ['string'],
            ],
            'value' => '',
            'inputOptions' => [
                'type' => 'codeMirrorJS'
            ],
        ],
        'seo_robots' => [
            'label' => 'Robots TXT',
            'description' => '(код)',
            'rules' => [
                ['string'],
            ],
            'value' => '',
            'inputOptions' => [
                'type' => 'codeMirrorText'
            ],
        ],
        'seo_meta_tags' => [
            'label' => 'Дополнительные метаданные',
            'description' => '(код)',
            'rules' => [
                ['string'],
            ],
            'value' => '',
            'inputOptions' => [
                'type' => 'codeMirrorText'
            ],
        ],
        'seo_google_analytic' => [
            'label' => 'Код Google аналитик',
            'description' => '(код)',
            'rules' => [
                ['string'],
            ],
            'value' => '',
            'inputOptions' => [
                'type' => 'codeMirrorJS',
                'options' => [
                    'class' => 'col-sm-6'
                ]
            ],
        ],
        'seo_google_tm_head' => [
            'label' => 'Код GTM (GoogleTagManager) в Head',
            'description' => '(код)',
            'rules' => [
                ['string'],
            ],
            'value' => '',
            'inputOptions' => [
                'type' => 'codeMirrorJS',
                'options' => [
                    'class' => 'col-sm-6'
                ]
            ],
        ],
        'seo_google_tm_body' => [
            'label' => 'Код GTM (GoogleTagManager) в Body',
            'description' => '(код)',
            'rules' => [
                ['string'],
            ],
            'value' => '',
            'inputOptions' => [
                'type' => 'codeMirrorJS',
                'options' => [
                    'class' => 'col-sm-6'
                ]
            ],
        ],
        'seo_yandex_metrika' => [
            'label' => 'Код Яндекс метрики',
            'description' => '(код)',
            'rules' => [
                ['string'],
            ],
            'value' => '',
            'inputOptions' => [
                'type' => 'codeMirrorJS',
                'options' => [
                    'class' => 'col-sm-6'
                ]
            ]
        ],
        'seo_yandex_rtb' => [
            'label' => 'Код Яндекс RTB',
            'description' => '(код)',
            'rules' => [
                ['string'],
            ],
            'value' => '',
            'inputOptions' => [
                'type' => 'codeMirrorJS',
                'options' => [
                    'class' => 'col-sm-6'
                ]
            ],
        ],
        'seo_yandex_rtb_before_content' => [
            'label' => 'Код Яндекс RTB (перед контентом)',
            'description' => '(код)',
            'rules' => [
                ['string'],
            ],
            'value' => '',
            'inputOptions' => [
                'type' => 'codeMirrorJS',
                'options' => [
                    'class' => 'col-sm-6'
                ]
            ],
        ],
        'seo_simple_js_code' => [
            'label' => 'Код JS',
            'description' => '(код)',
            'rules' => [
                ['string'],
            ],
            'value' => '',
            'inputOptions' => [
                'type' => 'codeMirrorJS'
            ],
        ],
        'stat_cache_dependency_time' => [
            'label' => 'Время жизни кеша (в секундах)',
            'description' => '(числовое значение)',
            'rules' => [
                ['integer'],
            ],
            'value' => '0',
        ],
        'teaser_match_to_source' => [
            'label' => 'Вывод тизеров по совпадению источника. {Источник: ID кат.тизера}',
            'description' => '(строка JSON)',
            'rules' => [
                ['string'],
            ],
            'value' => '{"smi2": "1"}',
        ]
    ],
];