<template>
    <div>
        <layout-head></layout-head>

        <div v-if="$isMobile()">
            <div class="content">
                <div v-if="!teasers.hideExternalTeaser" class="colum colum_left">
                    <div class="cont_colum number_block">
                        <div class="smn_spy" data-name="smi2_id_unit_95618">
                            <div id="unit_95618"><a href="http://smi2.ru/">Новости СМИ2</a></div>
                        </div>
                    </div>

                    <div class="cont_colum">
                        <!-- <teaser-block-left v-if="teasers" :teasers="teasers[1]"></teaser-block-left> -->

                        <div class="colum_cont">
                            <div class="smn_spy" data-name="lentainform_id_M584751ScriptRootC906903">
                                <!-- Composite Start -->
                                <div id="M584751ScriptRootC906903"></div>
                                <!-- Composite End -->
                            </div>
                        </div>

                    </div>
                </div>
                <div v-if="teasers.hideExternalTeaser" class="colum colum_left disable-border">
                    <div class="smn_spy" data-name="smn24_id_teaserBlockLeft">
                        <teaser-block-left v-if="teasers[5].length" :teasers="teasers[5]"></teaser-block-left>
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
                    <div v-if="!teasers.hideExternalTeaser" class="cont_colum">
                        <div style="margin-bottom: 15px;">
                            <div class="smn_spy" data-name="yandexRtb_id_yandex_rtb_R-A-584591-12">
                                <!-- Yandex.RTB R-A-584591-12 -->
                                <div id="yandex_rtb_R-A-584591-12"></div>
                            </div>
                        </div>

                        <div class="smn_spy" data-name="lentainform_id_M584751ScriptRootC919625">
                            <!-- Composite Start -->
                            <div id="M584751ScriptRootC919625"></div>
                            <!-- Composite End -->
                        </div>

                        <!-- <teaser-block-center v-if="teasers" :teasers="teasers[2]"></teaser-block-center> -->
                    </div>
                    <!-- if hided external teasers -->
                    <div v-if="!teasers.hideExternalTeaser && teasers[2].length" class="cont_colum disable-border">
                        <div class="smn_spy" data-name="smn24_id_teaserBlockCenter">
                            <teaser-block-center v-if="teasers" :teasers="teasers[2]"></teaser-block-center>
                        </div>
                    </div>
                    <div v-else class="cont_colum disable-border">
                        <div class="smn_spy" data-name="smn24_id_teaserBlockCenter">
                            <teaser-block-center v-if="teasers[4].length" :teasers="teasers[4]"></teaser-block-center>
                        </div>
                    </div>
                </div>
                <!-- if not hided external teasers -->
                <div v-if="!teasers.hideExternalTeaser"  class="colum colum_right">
                    <div class="cont_colum">
                        <div class="smn_spy" data-name="mirtesen_id_unit_95621">
                            <div id="unit_95621"><a href="http://mirtesen.ru/">Новости МирТесен</a></div>
                        </div>
                    </div>
                    <div class="cont_colum">
                        <div class="smn_spy" data-name="smi2_id_unit_95619">
                            <div id="unit_95619"><a href="http://smi2.ru/">Новости СМИ2</a></div>
                        </div>
                    </div>
                </div>
                <!-- if hided external teasers -->
                <div v-if="teasers.hideExternalTeaser" class="colum colum_right disable-border">
                    <div class="cont_colum">
                        <div class="smn_spy" data-name="smn24_id_teaserBlockTopRight">
                            <teaser-block-top-right v-if="teasers" :teasers="teasers[1]"></teaser-block-top-right>
                        </div>
                    </div>
                </div>
                <!-- if hided external teasers -->
                <div class="full_center">
                    <div v-if="teasers.hideExternalTeaser" class="cont_colum disable-border">
                        <div class="smn_spy" data-name="smn24_id_teaserBlockBottomCenter">
                            <teaser-block-bottom-center v-if="teasers[6].length" :teasers="teasers[6]"></teaser-block-bottom-center>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="content">
                <div class="colum colum_left">
                    <div v-if="!teasers.hideExternalTeaser" class="cont_colum number_block">
                        <div class="smn_spy" data-name="smi2_id_unit_95618">
                            <div id="unit_95618"><a href="http://smi2.ru/">Новости СМИ2</a></div>
                        </div>
                    </div>
                    <div class="cont_colum">
                        <div v-if="teasers.hideExternalTeaser" class="smn_spy" data-name="smn24_id_teaserBlockLeft">
                            <teaser-block-left v-if="teasers[5].length" :teasers="teasers[5]"></teaser-block-left>
                        </div>
                        <div v-else class="smn_spy" data-name="smn24_id_teaserBlockLeft">
                            <teaser-block-left v-if="teasers" :teasers="teasers[1]"></teaser-block-left>
                        </div>
                    </div>
                    <div v-if="!teasers.hideExternalTeaser" class="cont_colum">
                        <!-- <iframe width="560" height="315" src="https://www.youtube.com/embed/owsfdh4gxyc" frameborder="0" allowfullscreen></iframe> -->

                        <div class="colum_cont">
                            <div class="smn_spy" data-name="smi2_id_unit_95805">
                                <div id="unit_95805"><a href="http://smi2.ru/">Новости СМИ2</a></div>
                            </div>
                            <div class="smn_spy" style="display: none;"
                                 data-name="lentainform_id_M584751ScriptRootC906903">
                                <!-- Composite Start -->
                                <!-- <div id="M584751ScriptRootC906903"></div> -->
                                <!-- Composite End -->
                            </div>
                        </div>
                        <div class="smn_spy"
                             data-name="yandexRtb_id_yandex_rtb_R-A-584591-7">
                            <!-- Yandex.RTB R-A-584591-7 -->
                            <div id="yandex_rtb_R-A-584591-7"></div>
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

                    <div v-if="!teasers.hideExternalTeaser" class="cont_colum">
                        <div class="smn_spy" data-name="yandexRtb_id_yandex_rtb_R-A-584591-2">
                            <div style="margin-bottom: 15px;">
                                <!-- Yandex.RTB R-A-584591-2 -->
                                <div id="yandex_rtb_R-A-584591-2"></div>
                            </div>
                        </div>

                        <div class="smn_spy" data-name="smi2_id_unit_95806">
                            <div id="unit_95806"><a href="http://smi2.ru/" >Новости СМИ2</a></div>
                        </div>

                        <div class="smn_spy" data-name="lentainform_id_M584751ScriptRootC906906">
                            <!-- Composite Start -->
                            <!-- <div id="M584751ScriptRootC906906"></div> -->
                            <!-- Composite End -->
                        </div>

                        <div class="smn_spy" data-name="smn24_id_teaserBlockCenter">
                            <teaser-block-center v-if="teasers" :teasers="teasers[2]"></teaser-block-center>
                        </div>

                        <div class="smn_spy" data-name="lentainform_id_M584751ScriptRootC906911">
                            <!-- Composite Start -->
                            <div id="M584751ScriptRootC906911"></div>
                            <!-- Composite End -->
                        </div>

                    </div>
                    <div v-else class="cont_colum">
                        <div class="smn_spy" data-name="smn24_id_teaserBlockCenter">
                            <teaser-block-center v-if="teasers[4].length" :teasers="teasers[4]"></teaser-block-center>
                        </div>
                    </div>
                </div>
                <div class="colum colum_right">

                    <div class="cont_colum">
                        <div v-if="!teasers.hideExternalTeaser" class="smn_spy" data-name="mirtesen_id_unit_95621">
                            <div id="unit_95621"><a href="http://mirtesen.ru/">Новости МирТесен</a></div>
                        </div>
                    </div>

                    <!-- <div v-if="teasers.hideExternalTeaser && teasers[1].length" class="cont_colum">
                        <div class="smn_spy" data-name="smn24_id_teaserBlockTopRight">
                            <teaser-block-top-right v-if="teasers" :teasers="teasers[1]"></teaser-block-top-right>
                        </div>
                    </div> -->

                    <div class="cont_colum">
                        <div v-if="!teasers.hideExternalTeaser" class="smn_spy" data-name="smi2_id_unit_95619">
                            <div id="unit_95619"><a href="http://smi2.ru/">Новости СМИ2</a></div>
                        </div>
                    </div>

                    <div v-if="teasers.hideExternalTeaser && teasers[1].length" class="cont_colum">
                        <div class="smn_spy" data-name="smn24_id_teaserBlockBottomRight">
                            <teaser-block-bottom-right v-if="teasers" :teasers="teasers[1]"></teaser-block-bottom-right>
                        </div>
                    </div>

                    <div v-if="!teasers.hideExternalTeaser" class="smn_spy" data-name="yandexRtb_id_yandex_rtb_R-A-584591-6">
                        <!-- Yandex.RTB R-A-584591-6 -->
                        <div id="yandex_rtb_R-A-584591-6"></div>
                    </div>
                </div>
                <div class="full_center">
                    <div v-if="!teasers.hideExternalTeaser" class="smn_spy" data-name="yandexRtb_id_yandex_rtb_R-A-584591-5">
                        <!-- Yandex.RTB R-A-584591-5 -->
                        <div id="yandex_rtb_R-A-584591-5"></div>
                    </div>

                    <div v-if="!teasers.hideExternalTeaser" class="smn_spy" data-name="smi2_id_unit_95807">
                        <div id="unit_95807"><a href="http://smi2.ru/" >Новости СМИ2</a></div>
                    </div>

                    <div v-if="!teasers.hideExternalTeaser" class="smn_spy" data-name="lentainform_id_M584751ScriptRootC906908">
                        <!-- Composite Start -->
                        <!-- <div id="M584751ScriptRootC906908"></div> -->
                        <!-- Composite End -->
                    </div>

                    <div v-if="teasers.hideExternalTeaser" class="cont_colum">
                        <div class="smn_spy" data-name="smn24_id_teaserBlockBottomCenter">
                            <teaser-block-bottom-center v-if="teasers[6].length" :teasers="teasers[6]"></teaser-block-bottom-center>
                        </div>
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
    import LayoutHead from "./LayoutHead";
    import LayoutFooter from './LayoutFooter';
    import VueMobileDetection from 'vue-mobile-detection';
    import {spy} from './mixins/spy';
    import {config} from './mixins/config';

    Vue.use(VueMobileDetection);
    Vue.component('LayoutHead', LayoutHead);
    Vue.component('LayoutFooter', LayoutFooter);
    Vue.component('TeaserBlockLeft', TeaserBlockLeft);
    Vue.component('TeaserBlockBottomRight', TeaserBlockBottomRight);
    Vue.component('TeaserBlockTopRight', TeaserBlockTopRight);
    Vue.component('TeaserBlockCenter', TeaserBlockCenter);
    Vue.component('TeaserBlockBottomCenter', TeaserBlockBottomCenter);

    export default {
        name: "News",
        mixins: [spy, config],
        props: ['newsId'],
        data() {
            return {
                news: [],
                teasers: [],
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

        },
        mounted() {
            let vm = this;

            vm.$store.commit('setNewsId', {newsId: vm.newsId});
            vm.$store.commit('setParamsQuery', {paramsQuery: vm.$route.query});
            vm.$store.commit('setNewsType', {newsType: 4});

            let request = axios.get('/api/v1/' + 'news/' + vm.newsId, {params: vm.$route.query});
            request.then(function (response) {
                vm.news = response.data;
            });

            let requestTeasers = axios.get('/api/v1/' + 'teaser' + '?excludeBlock=3', {
                params: vm.$route.query
            });
            requestTeasers.then(function (response) {
                vm.teasers = response.data;
                vm.$store.commit('setHideExternalTeaser', vm.teasers.hideExternalTeaser);
            });

            // Подгрузка сторонних ресурсов
            let scriptFirst = document.getElementById('M584751ScriptRootC906903');
            let scriptFirstSource = document.createElement('script');
            scriptFirstSource.setAttribute('src', 'https://jsc.lentainform.com/s/m/smn24.com.906903.js');
            scriptFirstSource.async = true;
            if (scriptFirst) {
                scriptFirst.after(scriptFirstSource);
            }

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


            if (vm.$isMobile()) {
                let script919625 = document.getElementById('M584751ScriptRootC919625');
                let script919625Source = document.createElement('script');
                script919625Source.setAttribute('src', 'https://jsc.lentainform.com/s/m/smn24.com.919625.js');
                script919625Source.async = true;
                script919625.after(script919625Source);

                let scriptYandex12 = document.getElementById('yandex_rtb_R-A-584591-12');
                let scriptYandex12Source = document.createElement('script');
                scriptYandex12Source.innerHTML = '(function(w, d, n, s, t) {\n' +
                    '                    w[n] = w[n] || [];\n' +
                    '                    w[n].push(function() {\n' +
                    '                        Ya.Context.AdvManager.render({\n' +
                    '                            blockId: "R-A-584591-12",\n' +
                    '                            renderTo: "yandex_rtb_R-A-584591-12",\n' +
                    '                            async: true\n' +
                    '                        });\n' +
                    '                    });\n' +
                    '                    t = d.getElementsByTagName("script")[0];\n' +
                    '                    s = d.createElement("script");\n' +
                    '                    s.type = "text/javascript";\n' +
                    '                    s.src = "//an.yandex.ru/system/context.js";\n' +
                    '                    s.async = true;\n' +
                    '                    t.parentNode.insertBefore(s, t);\n' +
                    '                })(this, this.document, "yandexContextAsyncCallbacks");';
                scriptYandex12.after(scriptYandex12Source);

            } else {
                var smi2_95805_source = document.createElement('script');
                smi2_95805_source.type = 'text/javascript';
                smi2_95805_source.async = true;
                smi2_95805_source.src = '//smi2.ru/data/js/95805.js';
                smi2_95805_source.charset = 'utf-8';
                var smi2_95805 = document.getElementsByTagName('script')[0];
                smi2_95805.parentNode.insertBefore(smi2_95805_source, smi2_95805);

                var smi2_95806_source = document.createElement('script');
                smi2_95806_source.type = 'text/javascript';
                smi2_95806_source.async = true;
                smi2_95806_source.src = '//smi2.ru/data/js/95806.js';
                smi2_95806_source.charset = 'utf-8';
                var smi2_95806 = document.getElementsByTagName('script')[0];
                smi2_95806.parentNode.insertBefore(smi2_95806_source, smi2_95806);

                var smi2_05807_source = document.createElement('script');
                smi2_05807_source.type = 'text/javascript';
                smi2_05807_source.async = true;
                smi2_05807_source.src = '//smi2.ru/data/js/95807.js';
                smi2_05807_source.charset = 'utf-8';
                var smi2_05807 = document.getElementsByTagName('script')[0];
                smi2_05807.parentNode.insertBefore(smi2_05807_source, smi2_05807);

                let scriptSecond = document.getElementById('M584751ScriptRootC906906');
                let scriptSecondSource = document.createElement('script');
                scriptSecondSource.setAttribute('src', 'https://jsc.lentainform.com/s/m/smn24.com.906906.js');
                scriptSecondSource.async = true;
                if (scriptSecond){
                    scriptSecond.after(scriptSecondSource);
                }

                let script5 = document.getElementById('M584751ScriptRootC906911');
                let script5Source = document.createElement('script');
                script5Source.setAttribute('src', 'https://jsc.lentainform.com/s/m/smn24.com.906911.js');
                script5Source.async = true;
                script5.after(script5Source);

                let script6 = document.getElementById('M584751ScriptRootC906908');
                let script6Source = document.createElement('script');
                script6Source.setAttribute('src', 'https://jsc.lentainform.com/s/m/smn24.com.906908.js');
                script6Source.async = true;
                if (script6) {
                    script6.after(script6Source);
                }

                let scriptYandex2 = document.getElementById('yandex_rtb_R-A-584591-2');
                let scriptYandex2Source = document.createElement('script');
                scriptYandex2Source.innerHTML = '(function(w, d, n, s, t) {\n' +
                    '                                w[n] = w[n] || [];\n' +
                    '                                w[n].push(function() {\n' +
                    '                                    Ya.Context.AdvManager.render({\n' +
                    '                                        blockId: "R-A-584591-2",\n' +
                    '                                        renderTo: "yandex_rtb_R-A-584591-2",\n' +
                    '                                        async: true\n' +
                    '                                    });\n' +
                    '                                });\n' +
                    '                                t = d.getElementsByTagName("script")[0];\n' +
                    '                                s = d.createElement("script");\n' +
                    '                                s.type = "text/javascript";\n' +
                    '                                s.src = "//an.yandex.ru/system/context.js";\n' +
                    '                                s.async = true;\n' +
                    '                                t.parentNode.insertBefore(s, t);\n' +
                    '                            })(this, this.document, "yandexContextAsyncCallbacks");';
                scriptYandex2.after(scriptYandex2Source);

                let scriptYandex5 = document.getElementById('yandex_rtb_R-A-584591-5');
                let scriptYandex5Source = document.createElement('script');
                scriptYandex5Source.innerHTML = '(function(w, d, n, s, t) {\n' +
                    '                            w[n] = w[n] || [];\n' +
                    '                            w[n].push(function() {\n' +
                    '                                Ya.Context.AdvManager.render({\n' +
                    '                                    blockId: "R-A-584591-5",\n' +
                    '                                    renderTo: "yandex_rtb_R-A-584591-5",\n' +
                    '                                    async: true\n' +
                    '                                });\n' +
                    '                            });\n' +
                    '                            t = d.getElementsByTagName("script")[0];\n' +
                    '                            s = d.createElement("script");\n' +
                    '                            s.type = "text/javascript";\n' +
                    '                            s.src = "//an.yandex.ru/system/context.js";\n' +
                    '                            s.async = true;\n' +
                    '                            t.parentNode.insertBefore(s, t);\n' +
                    '                        })(this, this.document, "yandexContextAsyncCallbacks");';
                scriptYandex5.after(scriptYandex5Source);

                let scriptYandex6 = document.getElementById('yandex_rtb_R-A-584591-6');
                let scriptYandex6Source = document.createElement('script');
                scriptYandex6Source.innerHTML = '(function(w, d, n, s, t) {\n' +
                    '                            w[n] = w[n] || [];\n' +
                    '                            w[n].push(function() {\n' +
                    '                                Ya.Context.AdvManager.render({\n' +
                    '                                    blockId: "R-A-584591-6",\n' +
                    '                                    renderTo: "yandex_rtb_R-A-584591-6",\n' +
                    '                                    async: true\n' +
                    '                                });\n' +
                    '                            });\n' +
                    '                            t = d.getElementsByTagName("script")[0];\n' +
                    '                            s = d.createElement("script");\n' +
                    '                            s.type = "text/javascript";\n' +
                    '                            s.src = "//an.yandex.ru/system/context.js";\n' +
                    '                            s.async = true;\n' +
                    '                            t.parentNode.insertBefore(s, t);\n' +
                    '                        })(this, this.document, "yandexContextAsyncCallbacks");';
                scriptYandex6.after(scriptYandex6Source);

                let scriptYandex7 = document.getElementById('yandex_rtb_R-A-584591-7');
                let scriptYandex7Source = document.createElement('script');
                scriptYandex7Source.innerHTML = '(function(w, d, n, s, t) {\n' +
                    '                                w[n] = w[n] || [];\n' +
                    '                                w[n].push(function() {\n' +
                    '                                    Ya.Context.AdvManager.render({\n' +
                    '                                        blockId: "R-A-584591-7",\n' +
                    '                                        renderTo: "yandex_rtb_R-A-584591-7",\n' +
                    '                                        async: true\n' +
                    '                                    });\n' +
                    '                                });\n' +
                    '                                t = d.getElementsByTagName("script")[0];\n' +
                    '                                s = d.createElement("script");\n' +
                    '                                s.type = "text/javascript";\n' +
                    '                                s.src = "//an.yandex.ru/system/context.js";\n' +
                    '                                s.async = true;\n' +
                    '                                t.parentNode.insertBefore(s, t);\n' +
                    '                            })(this, this.document, "yandexContextAsyncCallbacks");';
                scriptYandex7.after(scriptYandex7Source);

            }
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