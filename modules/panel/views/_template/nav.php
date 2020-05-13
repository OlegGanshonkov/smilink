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
                            <a href="/panel/news/index">
                                <i class="demo-pli-home"></i>
                                <span class="menu-title">Новости</span>
                            </a>
                        </li>
                        <li>
                            <a href="/panel/company/index">
                                <i class="demo-pli-home"></i>
                                <span class="menu-title">Компании</span>
                            </a>
                        </li>
                        <li>
                            <a href="/panel/stats/index">
                                <i class="demo-pli-home"></i>
                                <span class="menu-title">Статистика</span>
                            </a>
                        </li>
                    </ul>
                    <ul id="mainnav-menu" class="list-group">
                        <li class="list-header first">
                            Система
                        </li>
                        <li>
                            <a href="/panel/default/index">
                                <i class="demo-pli-home"></i>
                                <span class="menu-title">Пользователи</span></a>
                        </li>
                    </ul>
                    <?php if (YII_ENV === 'dev'): ?>
                        <ul id="mainnav-menu" class="list-group">
                            <li class="list-header first">
                                DEBUG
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
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>
</nav>