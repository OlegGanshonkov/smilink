<?php
    use yii\helpers\Html;
?>
<?php \app\modules\panel\assets\PanelAsset::register($this); ?>

<!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

<?php $this->beginPage() ?>
    <!DOCTYPE html>
    <html lang="<?= Yii::$app->language ?>">
    <head>
        <meta charset="<?= Yii::$app->charset ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title><?= Html::encode($this->title) ?></title>
        <?= Html::csrfMetaTags() ?>
        <?php $this->head() ?>
    </head>
    <body>
        <?php $this->beginBody() ?>
            <div id="container" class="mainnav-lg">
                <header id="navbar">
                    <div id="navbar-container" class="boxed">
                        <div class="navbar-header">
                            <a href="" class="navbar-brand">
                                <div class="brand-title">
                                    <span class="brand-text">PANEL</span>
                                </div>
                            </a>
                        </div>
                        <div class="navbar-content">
                            <ul class="nav navbar-top-links">
                                <li>
                                    <a href="/logout">
                                        <span class="glyphicon glyphicon-off"></span>
                                        Выйти
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </header>
                <div class="boxed">
                    <div id="content-container">
                        <div id="page-head">
                            <div id="page-title" class="pt-0">
                                <h1 class="page-header text-overflow pt-0">
                                </h1>
                            </div>
                        </div>
                        <div id="page-content">
                            <?= $content ?>
                        </div>
                    </div>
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
                                        <ul id="mainnav-menu" class="list-group">
                                            <li class="list-header first">
                                                Меню
                                            </li>
                                            <li>
                                                <a href="/panel/default/index">
                                                    <i class="demo-pli-home"></i>
                                                    <span class="menu-title">Пользователи</span></a>
                                            </li>
                                            <li>
                                                <a href="/panel/log/index">
                                                    <i class="demo-pli-home"></i>
                                                    <span class="menu-title">
                                                        Системный лог
                                                    </span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </nav>
                </div>
                <footer id="footer">
                    <p class="pad-lft"></p>
                </footer>
            </div>
            <div class="modal fade" id="simple-modal" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-body">
                        <div class="ajax-content"></div>
                    </div>
                </div>
            </div>
        <?php $this->endBody() ?>
    </body>
    </html>
<?php $this->endPage() ?>