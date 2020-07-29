<template>
    <div>
        <layout-head></layout-head>

        <div v-if="externalTeaserReady && teasers.hideExternalTeaser">
            <!-- -----------------MOBILE--------------------- -->
            <div v-if="$isMobile()">
                <div class="content">
                    <div class="colum colum_left cont_colum disable-border">
                        <teaser-block-left v-if="teasers[1] && teasers[1].length" :teasers="teasers[1]">
                        </teaser-block-left>
                    </div>
                    <div class="colum colum_center">
                        <teaser-block-top disableBorder="true" v-if="teasers[8] && teasers[8].length" :teasers="teasers[8]">
                        </teaser-block-top>
                        <div class="center_img" @click="showNews(news.id)"
                             :style="news.fullImage ? {'background-image':'url(' + news.fullImage + ')'} : ''">
                            <div class="text_img">
                                <p class="text_img_p">{{ news.name }}</p>
                                <a class="button_img">ЧИТАТЬ ПОДРОБНЕЕ</a>
                            </div>
                            <div class="mask"></div>
                        </div>
                        <div class="cont_colum disable-border">
                            <teaser-block-center v-if="teasers[4] && teasers[4].length" :teasers="teasers[4]">
                            </teaser-block-center>
                        </div>
                    </div>
                    <div class="colum colum_right disable-border">
                        <div class="cont_colum">
                            <teaser-block-top-right v-if="teasers" :teasers="teasers[5]"></teaser-block-top-right>
                        </div>
                    </div>
                    <div class="full_center">
                        <div class="cont_colum disable-border">
                            <teaser-block-bottom-center v-if="teasers[6].length" :teasers="teasers[6]">
                            </teaser-block-bottom-center>
                        </div>
                    </div>
                </div>
            </div>
            <!-- -----------------DESKTOP--------------------- -->
            <div v-else>
                <div class="content">
                    <div class="colum colum_left">
                        <div class="cont_colum">
                            <teaser-block-left v-if="teasers[1].length" :teasers="teasers[1]"></teaser-block-left>
                        </div>
                    </div>

                    <div class="colum colum_center">
                        <div class="center_img" @click="showNews(news.id)"
                             :style="news.fullImage ? {'background-image':'url(' + news.fullImage + ')'} : ''">
                            <div class="text_img">
                                <p class="text_img_p">{{ news.name }}</p>
                                <a class="button_img">ЧИТАТЬ ПОДРОБНЕЕ</a>
                            </div>
                            <div class="mask"></div>
                        </div>

                        <div class="cont_colum">
                            <teaser-block-center v-if="teasers[4].length" :teasers="teasers[4]"></teaser-block-center>
                        </div>
                    </div>
                    <div class="colum colum_right">
                        <!-- <div v-if="teasers[1].length" class="cont_colum">
                            <div class="smn_spy" data-name="smn24_id_teaserBlockTopRight">
                                <teaser-block-top-right v-if="teasers" :teasers="teasers[1]"></teaser-block-top-right>
                            </div>
                        </div> -->
                        <div v-if="teasers[1].length" class="cont_colum">
                            <teaser-block-bottom-right v-if="teasers" :teasers="teasers[5]"></teaser-block-bottom-right>
                        </div>
                    </div>
                    <div class="full_center">
                        <div class="cont_colum">
                            <teaser-block-bottom-center v-if="teasers[6].length" :teasers="teasers[6]">
                            </teaser-block-bottom-center>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- -----------------teasers.hideExternalTeaser === false--------------------- -->
        <div v-else>
            <!-- -----------------MOBILE--------------------- -->
            <div v-if="$isMobile()">
                <div class="content">
                    <div class="colum colum_left" style="display: none;">
                        <div class="cont_colum">
                        </div>
                        <div class="cont_colum">
                            <!-- <teaser-block-left v-if="teasers" :teasers="teasers[1]"></teaser-block-left> -->
                            <div class="colum_cont">
                                <!--
                                <div class="smn_spy" data-name="lentainform_id_M584751ScriptRootC906903">
                                    <div id="M584751ScriptRootC906903"></div>
                                </div>
                                -->
                            </div>

                        </div>
                    </div>

                    <div class="colum colum_center">
                        <div class="center_img" @click="showNews(news.id)"
                             :style="news.fullImage ? {'background-image':'url(' + news.fullImage + ')'} : ''">
                            <div class="text_img">
                                <p class="text_img_p">{{ news.name }}</p>
                                <a class="button_img">ЧИТАТЬ ПОДРОБНЕЕ</a>
                            </div>
                            <div class="mask"></div>
                        </div>
                        <!-- if not hided external teasers -->
                        <!--
                        <div class="cont_colum">
                            <div class="smn_spy" data-name="lentainform_id_M584751ScriptRootC919625">
                                <div id="M584751ScriptRootC919625"></div>
                            </div>

                            <teaser-block-center v-if="teasers" :teasers="teasers[2]"></teaser-block-center>
                        </div>
                        -->
                        <!--
                        <div v-if="teasers[2] && teasers[2].length" class="cont_colum disable-border">
                            <div class="smn_spy" data-name="smn24_id_teaserBlockCenter">
                                <teaser-block-center v-if="teasers" :teasers="teasers[2]"></teaser-block-center>
                            </div>
                        </div>
                        -->
                    </div>
                    <div class="colum colum_right">
                        <!--
                        <div class="cont_colum">
                            <div class="smn_spy" data-name="mirtesen_id_unit_95621">
                                <div id="unit_95621"><a href="http://mirtesen.ru/">Новости МирТесен</a></div>
                            </div>
                        </div>
                        -->
                        <div class="cont_colum">
                            <smi295619></smi295619>
                            <smi295619></smi295619>
                            <smi295619></smi295619>
                        </div>
                    </div>
                    <div class="full_center">
                    </div>
                </div>
            </div>
            <!-- -----------------DESKTOP--------------------- -->
            <div v-else>
                <div class="content">
                    <div class="colum colum_left">
                        <div class="cont_colum number_block">
                            <smi295618></smi295618>
                        </div>
                        <div class="cont_colum">
                            <!--
                            <div class="smn_spy" data-name="smn24_id_teaserBlockLeft">
                                <teaser-block-left v-if="teasers" :teasers="teasers[1]"></teaser-block-left>
                            </div>
                            -->
                        </div>
                        <div class="cont_colum">
                            <div class="colum_cont">
                                <smi295805></smi295805>
                                <!--
                                <div class="smn_spy" data-name="lentainform_id_M584751ScriptRootC906903">
                                    <div id="M584751ScriptRootC906903"></div>
                                </div>
                                -->
                            </div>
                        </div>
                    </div>

                    <div class="colum colum_center">
                        <div class="center_img" @click="showNews(news.id)"
                             :style="news.fullImage ? {'background-image':'url(' + news.fullImage + ')'} : ''">
                            <div class="text_img">
                                <p class="text_img_p">{{ news.name }}</p>
                                <a class="button_img">ЧИТАТЬ ПОДРОБНЕЕ</a>
                            </div>
                            <div class="mask"></div>
                        </div>

                        <div class="cont_colum">
                            <smi295806></smi295806>
                            <!--
                            <div class="smn_spy" data-name="lentainform_id_M584751ScriptRootC906906">
                                 <div id="M584751ScriptRootC906906"></div>
                            </div>
                            -->
                            <!--
                            <div class="smn_spy" data-name="smn24_id_teaserBlockCenter">
                                <teaser-block-center v-if="teasers" :teasers="teasers[2]"></teaser-block-center>
                            </div>
                            -->
                            <smi296083></smi296083>
                        </div>
                    </div>
                    <div class="colum colum_right">
                        <div class="cont_colum">
                            <smi296145></smi296145>
                        </div>
                        <div class="cont_colum">
                            <smi295619></smi295619>
                        </div>
                    </div>
                    <div class="full_center">
                        <smi295807></smi295807>
                        <!--
                        <div class="smn_spy" data-name="lentainform_id_M584751ScriptRootC906908">
                             <div id="M584751ScriptRootC906908"></div>
                        </div>
                        -->
                    </div>
                </div>
            </div>
        </div>

        <layout-footer></layout-footer>
    </div>
</template>

<script>
    import Vue from 'vue';
    import axios from 'axios';
    import TeaserBlockLeft from './teasers/TeaserBlockLeft';
    import TeaserBlockBottomRight from './teasers/TeaserBlockBottomRight';
    import TeaserBlockTopRight from './teasers/TeaserBlockTopRight';
    import TeaserBlockCenter from './teasers/TeaserBlockCenter';
    import TeaserBlockBottomCenter from './teasers/TeaserBlockBottomCenter';
    import TeaserBlockTop from './teasers/TeaserBlockTop';
    import LayoutHead from "./LayoutHead";
    import LayoutFooter from './LayoutFooter';
    import VueMobileDetection from 'vue-mobile-detection';
    import {spy} from './mixins/spy';
    import {config} from './mixins/config';
    import Smi295618 from './external/Smi295618';
    import Smi295619 from './external/Smi295619';
    import Smi295805 from './external/Smi295805';
    import Smi295806 from './external/Smi295806';
    import Smi295807 from './external/Smi295807';
    import Smi296083 from './external/Smi296083';
    import Smi296145 from './external/Smi296145';

    Vue.use(VueMobileDetection);
    Vue.component('LayoutHead', LayoutHead);
    Vue.component('LayoutFooter', LayoutFooter);
    Vue.component('TeaserBlockLeft', TeaserBlockLeft);
    Vue.component('TeaserBlockBottomRight', TeaserBlockBottomRight);
    Vue.component('TeaserBlockTopRight', TeaserBlockTopRight);
    Vue.component('TeaserBlockCenter', TeaserBlockCenter);
    Vue.component('TeaserBlockBottomCenter', TeaserBlockBottomCenter);
    Vue.component('TeaserBlockTop', TeaserBlockTop);
    Vue.component('Smi295618', Smi295618);
    Vue.component('Smi295619', Smi295619);
    Vue.component('Smi295805', Smi295805);
    Vue.component('Smi295806', Smi295806);
    Vue.component('Smi295807', Smi295807);
    Vue.component('Smi296083', Smi296083);
    Vue.component('Smi296145', Smi296145);

    export default {
        name: "News",
        mixins: [spy, config],
        props: ['newsId'],
        data() {
            return {
                news: [],
                teasers: [],
                offset: 0,
                externalTeaserReady: false,
            }
        },
        methods: {
            showNews(newsId) {
                let vm = this;

                axios.post('/api/v1/' + 'fullnews/stat', {
                    id: newsId,
                    params: vm.$route.query
                });

                let routeData = vm.$router.resolve({
                    path: '/fullnews/' + newsId,
                    query: vm.$route.query,
                });
                window.open(routeData.href, '_blank');
            },
            /**
             * Отправляем в стату инфу о просмотре тизеров по ids
             */
            statTeasers() {
                const vm = this;

                if (vm.$store.state.teasersInView.length > 0) {
                    axios.post('/api/v1/' + 'news/stat-teasers', {
                        id: vm.newsId,
                        ids: vm.$store.state.teasersInView,
                        params: vm.$route.query
                    });
                    vm.$store.commit('clearTeasersInView');
                }
            },
        },
        created() {
            let vm = this;
            vm.externalTeaserReady = vm.$route.query.utm_source && vm.$store.state.hideExt.indexOf(vm.$route.query.utm_source) !== -1;
            vm.$store.commit('setExternalTeaserReady', vm.externalTeaserReady);
        },
        mounted() {
            let vm = this;

            vm.$store.commit('setNewsId', {newsId: vm.newsId});
            vm.$store.commit('setParamsQuery', {paramsQuery: vm.$route.query});
            vm.$store.commit('setNewsType', {newsType: 4});

            window.setInterval(vm.statTeasers, 4000);

            let request = axios.get('/api/v1/' + 'news/' + vm.newsId, {params: vm.$route.query});
            request.then(function (response) {
                vm.news = response.data;
                document.title = 'SMN24 - ' + vm.news.name;

                if (localStorage.getItem('newsView' + vm.news.id)) {
                    localStorage.setItem(
                        'newsView' + vm.news.id, Number(localStorage.getItem('newsView' + vm.news.id)) + 1
                    );
                } else {
                    localStorage.setItem('newsView' + vm.news.id, 1)
                }
                if (Number(localStorage.getItem('newsView' + vm.news.id)) * 1 > vm.news.countsTeaser) {
                    vm.offset = 0;
                    localStorage.setItem('newsView' + vm.news.id, 0)
                } else {
                    vm.offset = Number(localStorage.getItem('newsView' + vm.news.id)) * 1;
                }

                let params = _.merge(vm.$route.query, {isMobile: vm.$isMobile()});
                let requestTeasers = axios.get('/api/v1/' + 'teaser' + '?excludeBlock=3&offset=' + vm.offset, {
                    params: params
                });
                requestTeasers.then(function (response) {
                    vm.teasers = response.data;
                    vm.$store.commit('setHideExternalTeaser', vm.teasers.hideExternalTeaser);
                });
            });

            // Подгрузка сторонних ресурсов
            /*
            let scriptFirst = document.getElementById('M584751ScriptRootC906903');
            let scriptFirstSource = document.createElement('script');
            scriptFirstSource.setAttribute('src', 'https://jsc.lentainform.com/s/m/smn24.com.906903.js');
            scriptFirstSource.async = true;
            if (scriptFirst) {
                scriptFirst.after(scriptFirstSource);
            }

            let script919625 = document.getElementById('M584751ScriptRootC919625');
            let script919625Source = document.createElement('script');
            script919625Source.setAttribute('src', 'https://jsc.lentainform.com/s/m/smn24.com.919625.js');
            script919625Source.async = true;
            if(script919625){
                script919625.after(script919625Source);
            }

            let scriptSecond = document.getElementById('M584751ScriptRootC906906');
            let scriptSecondSource = document.createElement('script');
            scriptSecondSource.setAttribute('src', 'https://jsc.lentainform.com/s/m/smn24.com.906906.js');
            scriptSecondSource.async = true;
            if (scriptSecond) {
                scriptSecond.after(scriptSecondSource);
            }

            let script6 = document.getElementById('M584751ScriptRootC906908');
            let script6Source = document.createElement('script');
            script6Source.setAttribute('src', 'https://jsc.lentainform.com/s/m/smn24.com.906908.js');
            script6Source.async = true;
            if (script6) {
                script6.after(script6Source);
            }

             */

        }
    }
</script>

<style scoped>

    .center_img a {
        text-decoration: none !important;
        color: #fff !important;
    }

    .center_img:hover {
        cursor: pointer;
    }

    .center_img a:hover, .center_img:hover a {
        background-color: #35ae35;
    }

    .content {
        -ms-flex-wrap: wrap;
        flex-wrap: wrap;
    }

    .full_center {
        width: 100%;
    }

</style>