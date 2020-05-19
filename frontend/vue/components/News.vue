<template>
    <div>
        <div class="content_top">
            <router-link :to="'/'">
                <div class="head">
                    <ul class="top_ul ul_menu">
                        <li class="ittem li-1"><a href=""><span class="red_text">#</span>ПОЛИТИКА</a></li>
                        <li class="ittem li-2"><a href=""><span class="red_text">#</span>ПРОИСШЕСТВИЯ</a></li>
                        <li class="ittem li-3"><a href=""><span class="red_text">#</span>В МИРЕ</a></li>
                        <li class="ittem li-4"><a href=""><span class="red_text">#</span>НАУКА</a></li>
                    </ul>
                    <ul class="top_ul ul_currency">
                        <li class="ittem li-1"><span class="red_text bold">USD</span> <span id="usd">73,86</span></li>
                        <li class="ittem li-2"><span class="red_text bold">EUR</span> <span id="eur">79,93</span></li>
                        <li class="ittem li-3"><span class="red_text bold">НЕФТЬ</span> <span id="neft">29,91</span>
                        </li>
                    </ul>
                    <span style="display: none;" class="date date-0">7 мая 2020</span>
                </div>
            </router-link>
        </div>

        <div class="content">
            <div class="colum colum_left">
                <div class="cont_colum number_block">

                    <!--<h2>Последние новости</h2>

                    <ul class="ul_left_colum number">
                        <li><a href="">Чем занялся в Москве изгнанный с российского ТВ Ковтун</a></li>
                        <li><a href="">Чем занялся в Москве изгнанный с российского ТВ Ковтун</a></li>
                        <li><a href="">Чем занялся в Москве изгнанный с российского ТВ Ковтун</a></li>
                        <li><a href="">Чем занялся в Москве изгнанный с российского ТВ Ковтун</a></li>
                        <li><a href="">Чем занялся в Москве изгнанный с российского ТВ Ковтун</a></li>
                    </ul>-->
                    <div id="unit_95618"><a href="http://smi2.ru/">Новости СМИ2</a></div>
                </div>

                <div class="cont_colum">
                    <teaser-block-left></teaser-block-left>

                    <div class="colum_cont">
                        <!-- Composite Start -->
                        <div id="M581767ScriptRootC899352"></div>
                        <!-- Composite End -->
                        <!--<ul class="ul_left_colum">
                            <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                                labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo viverra
                                maecenas accumsan lacus vel facilisis.
                            </li>
                        </ul>-->
                    </div>
                </div>
            </div>

            <div class="colum colum_center">
                <div class="center_img"
                     :style="news.image ? {'background-image':'url(' + news.image + ')'} : ''">
                    <router-link :to="'/fullnews/' + news.id">
                        <div class="text_img">
                            <p class="text_img_p">Путин: Государство возьмет на себя выплаты зарплат струдникам малого и
                                среднего
                                бизнеса</p>
                            <a href="" class="button_img">ЧИТАТЬ ПОДРОБНЕЕ</a>
                        </div>
                        <div class="mask"></div>
                    </router-link>
                </div>
                <!-- Composite Start -->
                <div id="M581767ScriptRootC899317"></div>
                <!-- Composite End -->

                <div class="cont_colum">
                    <teaser-block-center></teaser-block-center>
                    <h2>Читают сейчас</h2>

                    <div class="colum_cont">

                        <ul class="ul_center_colum">
                            <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                                incididunt ut
                                labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo
                                viverra
                                maecenas accumsan lacus vel facilisis.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="colum colum_right">

                <div class="cont_colum">
                    <!--<h2>самое читаемое</h2>

                    <div class="colum_cont">
                        <ul class="ul_right_colum">
                            <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                                labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo viverra
                                maecenas accumsan lacus vel facilisis.
                            </li>
                        </ul>
                    </div>-->
                    <div id="unit_95621"><a href="http://mirtesen.ru/">Новости МирТесен</a></div>
                </div>

                <div class="cont_colum">
                    <h2>самое читаемое</h2>
                    <div id="unit_95619"><a href="http://smi2.ru/">Новости СМИ2</a></div>

                    <!--
                    <div class="colum_cont">
                        <ul class="ul_right_colum">
                            <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                                incididunt ut
                                labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo
                                viverra
                                maecenas accumsan lacus vel facilisis.
                            </li>
                        </ul>
                    </div>
                    -->
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import Vue from 'vue';
    import axios from 'axios';
    import TeaserBlockLeft from './teasers/TeaserBlockLeft';
    import TeaserBlockCenter from './teasers/TeaserBlockCenter';

    Vue.component('TeaserBlockLeft', TeaserBlockLeft);
    Vue.component('TeaserBlockCenter', TeaserBlockCenter);

    export default {
        name: "News",
        props: ['newsId'],
        data() {
            return {
                news: [],
            }
        },
        methods: {},
        mounted() {
            let vm = this;

            let request = axios.get(this.$store.state.apiUrl + 'news/' + vm.newsId);
            request.then(function (response) {
                vm.news = response.data;
            });

            // Подгрузка сторонних ресурсов
            if (document.domain !== 'smilist.local') {
                let scriptFirst = document.getElementById('M581767ScriptRootC899352');
                let scriptFirstSource = document.createElement('script');
                scriptFirstSource.setAttribute('src', 'https://jsc.lentainform.com/s/m/smilist.ru.899352.js');
                scriptFirstSource.async = true;
                scriptFirst.after(scriptFirstSource);

                let scriptSecond = document.getElementById('M581767ScriptRootC899352');
                let scriptSecondSource = document.createElement('script');
                scriptSecondSource.setAttribute('src', 'https://jsc.lentainform.com/s/m/smilist.ru.899317.js');
                scriptSecondSource.async = true;
                scriptSecond.after(scriptSecondSource);

                var sc = document.createElement('script');
                sc.type = 'text/javascript';
                sc.async = true;
                sc.src = '//smi2.ru/data/js/95618.js';
                sc.charset = 'utf-8';
                var s = document.getElementsByTagName('script')[0];
                s.parentNode.insertBefore(sc, s);

                var sc2 = document.createElement('script');
                sc2.type = 'text/javascript';
                sc2.async = true;
                sc2.src = '//news.mirtesen.ru/data/js/95621.js';
                sc2.charset = 'utf-8';
                var s2 = document.getElementsByTagName('script')[0];
                s2.parentNode.insertBefore(sc2, s2);


                var sc3 = document.createElement('script');
                sc3.type = 'text/javascript';
                sc3.async = true;
                sc3.src = '//smi2.ru/data/js/95619.js';
                sc3.charset = 'utf-8';
                var s3 = document.getElementsByTagName('script')[0];
                s3.parentNode.insertBefore(sc3, s3);
            }
        }
    }
</script>

<style scoped>

    #news {
        padding: 40px;
    }

    #news li {
        border: 1px solid #ccc;
        padding: 10px;
        margin-bottom: 5px;
    }

</style>