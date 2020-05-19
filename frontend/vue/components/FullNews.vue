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
                    <div class="text_img">
                        <p class="text_img_p">{{ news.name }}</p>
                    </div>
                    <div class="mask"></div>
                </div>

                <div class="cont_colum">
                    <div class="colum_cont">
                        <ul class="ul_center_colum">
                            <li>
                                <template>
                                    <div>
                                        <span v-html="news.content"></span>
                                    </div>
                                </template>
                            </li>
                        </ul>
                    </div>

                    <!-- Composite Start -->
                    <div id="M581767ScriptRootC899317"></div>
                    <!-- Composite End -->

                    <teaser-block-center></teaser-block-center>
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
                    <div id="unit_95619"><a href="http://smi2.ru/">Новости СМИ2</a></div>
                    <!--
                    <h2>самое читаемое</h2>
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

    export default {
        name: "FullNews",
        props: ['newsId'],
        data() {
            return {
                news: []
            }
        },
        methods: {},
        mounted() {
            let vm = this;

            let request = axios.get(this.$store.state.apiUrl + 'fullnews/' + vm.newsId);
            request.then(function (response) {
                vm.news = response.data;
            })
        }
    }
</script>

<style scoped>


</style>