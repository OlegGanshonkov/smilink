<?php
use yii\helpers\Html;
use yii\widgets\Menu;
?>
<?php
    list($controller, $action) = [
        Yii::$app->controller->id,
        Yii::$app->controller->action->id
    ];
?>
<?php $this->registerJs(<<<JS
    $(document).ready(function() {
        if ($('.active-sub').hasClass('active')) {
            $('.active-sub .collapse').collapse('show');
        }
    })
    $(document).on('click','[href="#settings"]',function(e) {
        if ($('.settings.collapse').hasClass('in')) {
            $('.settings.collapse').collapse('hide');
        } else {
            $('.settings.collapse').collapse('show');
        }
    });
JS
) ?>
<nav id="mainnav-container">
    <div id="mainnav">
        <div id="mainnav-menu-wrap">
            <div class="nano">
                <div class="nano-content">
                    <div id="mainnav-profile" class="mainnav-profile">
                        <div class="profile-wrap text-center">
                            <a href="#profile-nav" class="box-block" data-toggle="collapse" aria-expanded="false">
                                <p class="mnp-name">Админ</p>
                            </a>
                        </div>
                    </div>
                    <?php
                        $items = [
                            [
                                'label' => 'Меню',
                                'options' => [
                                    'class' => 'list-header',
                                ],
                            ],
                            [
                                'label' => Html::tag('span', 'Новости', ['class' => 'menu-title']) .
                                    Html::tag('i', '', ['class' => 'arrow']),
                                'url' => '',
                                'items' => [
                                    [
                                        'label' => 'Обзор',
                                        'url' => ['news/index'],
                                    ],
                                    [
                                        'label' => 'Категории новостей',
                                        'url' => ['news-category/index'],
                                    ],
                                    [
                                        'label' => 'Компании',
                                        'url' => ['news-company/index'],
                                    ]
                                ],
                            ],
                            [
                                'label' =>
                                    Html::tag('span', 'Компании', ['class' => 'menu-title']),
                                'url' => ['company/index'],
                            ],
                            [
                                'label' =>
                                    Html::tag('span', 'Статистика', ['class' => 'menu-title']),
                                'url' => ['stats/index'],
                            ],
                        ];
                        echo Menu::widget([
                            'items' => $items,
                            'options' => [
                                'id' => 'mainnav-menu',
                                'class' => 'list-group',
                            ],
                            'submenuTemplate' => "\n<ul class=\"collapse\">\n{items}\n</ul>\n",
                            'activateParents' => true,
                            'activeCssClass' => 'active-sub active',
                            'encodeLabels' => false,
                        ])
                    ?>
                    <?php
                        $items = [
                            [
                                'label' => 'Система',
                                'options' => [
                                    'class' => 'list-header',
                                ],
                            ],
                            [
                                'label' =>
                                    Html::tag('span', 'Пользователи', ['class' => 'menu-title']),
                                'url' => ['default/index'],
                            ],
                            [
                                'label' => Html::tag('span', 'Настройки', ['class' => 'menu-title']) .
                                    Html::tag('i', '', ['class' => 'arrow']),
                                'url' => '#settings',
                                'items' => [
                                    [
                                        'label' => 'Новости',
                                        'url' => ['config/news'],
                                    ],
                                    [
                                        'label' => 'SEO',
                                        'url' => ['config/seo'],
                                    ],
                                    [
                                        'label' => 'Статистика',
                                        'url' => ['config/stat'],
                                    ],
                                    [
                                        'label' => 'Тизеры',
                                        'url' => ['config/teaser'],
                                    ]
                                ],
                            ]
                        ];
                        echo Menu::widget([
                            'items' => $items,
                            'options' => [
                                'id' => 'mainnav-menu',
                                'class' => 'list-group settings',
                            ],
                            'submenuTemplate' => "<ul class=\"settings collapse\">{items}</ul>",
                            'activateParents' => true,
                            'activeCssClass' => 'active-sub active',
                            'encodeLabels' => false,
                        ])
                    ?>
                    <?php if (YII_ENV === 'dev'): ?>
                        <?php
                            $items = [
                                [
                                    'label' => 'DEBUG',
                                    'options' => [
                                        'class' => 'list-header',
                                    ],
                                ],
                                [
                                    'label' =>
                                        Html::tag('span', 'Системный лог', ['class' => 'menu-title']),
                                    'url' => ['log/index'],
                                ]
                            ];

                            echo Menu::widget([
                                'items' => $items,
                                'options' => [
                                    'id' => 'mainnav-menu',
                                    'class' => 'list-group',
                                ],
                                'submenuTemplate' => "\n<ul class=\"collapse\">\n{items}\n</ul>\n",
                                'activateParents' => true,
                                'activeCssClass' => 'active-sub active',
                                'encodeLabels' => false,
                            ])
                        ?>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>
</nav>