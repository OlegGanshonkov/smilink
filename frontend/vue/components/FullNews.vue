<template>
    <div>
        <layout-head></layout-head>

        <div v-if="$isMobile()">
            <div class="content">
                <div class="colum colum_left">
                    <div class="cont_colum">
                        <div v-if="!teasers.hideExternalTeaser" class="smn_spy" data-name="smn24_id_teaserBlockLeft">
                            <teaser-block-left v-if="teasers" :teasers="teasers[1]"></teaser-block-left>
                        </div>
                        <div v-else class="smn_spy disable-border" data-name="smn24_id_teaserBlockLeft">
                            <teaser-block-left v-if="teasers[5].length" :teasers="teasers[5]"></teaser-block-left>
                        </div>
                        <div v-if="!teasers.hideExternalTeaser" class="colum_cont">
                            <div class="smn_spy" data-name="lentainform_id_M584751ScriptRootC906903">
                                <!-- Composite Start -->
                                <div id="M584751ScriptRootC906903"></div>
                                <!-- Composite End -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="colum colum_center">
                    <div class="center_img"
                         :style="news.fullImage ? {'background-image':'url(' + news.fullImage + ')'} : ''">
                        <div class="text_img">
                            <p class="text_img_p">{{ news.name }}</p>
                        </div>
                        <div class="mask"></div>
                    </div>

                    <div class="cont_colum">
                        <div style="margin-bottom: 15px;">
                            <div v-if="!teasers.hideExternalTeaser" class="smn_spy" data-name="yandexRtb_id_yandex_rtb_R-A-584591-12">
                                <!-- Yandex.RTB R-A-584591-12 -->
                                <div id="yandex_rtb_R-A-584591-12"></div>
                            </div>
                        </div>

                        <div class="colum_cont">
                            <ul id="content_container" class="ul_center_colum">
                                <li>
                                    <template>
                                        <div>
                                            <span v-html="news.content"></span>
                                        </div>
                                    </template>
                                </li>
                            </ul>
                            <div>&nbsp;</div>
                        </div>
                        <div v-if="!teasers.hideExternalTeaser" class="smn_spy" data-name="lentainform_id_M584751ScriptRootC919625">
                            <!-- Composite Start -->
                            <div id="M584751ScriptRootC919625"></div>
                            <!-- Composite End -->
                        </div>
                        <div v-if="!teasers.hideExternalTeaser" class="smn_spy" data-name="smn24_id_teaserBlockCenter">
                            <teaser-block-center v-if="teasers" :teasers="teasers[2]"></teaser-block-center>
                        </div>
                        <div v-else class="smn_spy disable-border" data-name="smn24_id_teaserBlockCenter">
                            <teaser-block-center v-if="teasers[4].length" :teasers="teasers[4]"></teaser-block-center>
                        </div>
                    </div>
                </div>
                <div class="colum colum_right">
                    <div v-if="!teasers.hideExternalTeaser" class="cont_colum">
                        <div class="smn_spy" data-name="smi2_id_unit_95619">
                            <div id="unit_95619"><a href="http://smi2.ru/">Новости СМИ2</a></div>
                        </div>
                    </div>
                    <div v-else class="cont_colum">
                        <div class="smn_spy disable-border" data-name="smn24_id_teaserBlockRight">
                            <teaser-block-top-right v-if="teasers[5].length" :teasers="teasers[5]"></teaser-block-top-right>
                        </div>
                    </div>
                </div>
                <div class="full_center">
                    <div v-if="teasers.hideExternalTeaser" class="smn_spy disable-border" data-name="smn24_id_teaserBlockBottomCenter">
                        <teaser-block-bottom-center v-if="teasers[6].length" :teasers="teasers[6]"></teaser-block-bottom-center>
                    </div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="content">
                <div class="colum colum_left">
                    <div class="cont_colum">
                        <div v-if="!teasers.hideExternalTeaser" class="smn_spy" data-name="yandexRtb_id_yandex_rtb_R-A-584591-3">
                            <!-- Yandex.RTB R-A-584591-3 -->
                            <div id="yandex_rtb_R-A-584591-3"></div>
                        </div>

                        <div v-if="!teasers.hideExternalTeaser" class="smn_spy" data-name="smn24_id_teaserBlockLeft">
                            <teaser-block-left v-if="teasers" :teasers="teasers[1]"></teaser-block-left>
                        </div>
                        <div v-else class="smn_spy teaser-left" data-name="smn24_id_teaserBlockLeft">
                            <teaser-block-left v-if="teasers" :teasers="teasers[5]"></teaser-block-left>
                        </div>

                        <div v-if="!teasers.hideExternalTeaser" class="colum_cont">
                            <div class="smn_spy" data-name="smi2_id_unit_95805">
                                <div id="unit_95805"><a href="http://smi2.ru/" >Новости СМИ2</a></div>
                            </div>
                            <div class="smn_spy" style="display:none;" data-name="lentainform_id_M584751ScriptRootC906903">
                                <!-- Composite Start -->
                                <!--<div id="M584751ScriptRootC906903"></div>-->
                                <!-- Composite End -->
                            </div>
                        </div>

                        <div v-if="!teasers.hideExternalTeaser" class="smn_spy" data-name="yandexRtb_id_yandex_rtb_R-A-584591-7">
                            <!-- Yandex.RTB R-A-584591-7 -->
                            <div id="yandex_rtb_R-A-584591-7"></div>
                        </div>
                    </div>
                </div>

                <div class="colum colum_center">
                    <h1>{{ news.name }}</h1>
                    <div class="center_img"
                         :style="news.fullImage ? {'background-image':'url(' + news.fullImage + ')'} : ''">
                        <div v-if="!teasers.hideExternalTeaser" class="img_top_right">
                            <div class="smn_spy" data-name="yandexRtb_id_yandex_rtb_R-A-584591-8">
                                <!-- Yandex.RTB R-A-584591-8 -->
                                <div id="yandex_rtb_R-A-584591-8"></div>
                            </div>
                        </div>
                        <div class="text_img">
                            <p>&nbsp;</p>
                            <p>&nbsp;</p>
                            <p>&nbsp;</p>
                            <p>&nbsp;</p>
                        </div>
                    </div>

                    <div class="cont_colum">
                        <div style="margin-bottom: 15px;">
                            <div v-if="!teasers.hideExternalTeaser" class="smn_spy" data-name="yandexRtb_id_yandex_rtb_R-A-584591-2">
                                <!-- Yandex.RTB R-A-584591-2 -->
                                <div id="yandex_rtb_R-A-584591-2"></div>
                            </div>
                        </div>

                        <div class="colum_cont">
                            <ul id="content_container" class="ul_center_colum">
                                <li>
                                    <template>
                                        <div>
                                            <span v-html="news.content"></span>
                                        </div>
                                    </template>
                                </li>
                            </ul>
                            <div>&nbsp;</div>
                        </div>

                        <div v-if="!teasers.hideExternalTeaser" class="smn_spy" data-name="smi2_id_unit_95806">
                            <div id="unit_95806"><a href="http://smi2.ru/" >Новости СМИ2</a></div>
                        </div>

                        <div v-if="!teasers.hideExternalTeaser" class="smn_spy" data-name="lentainform_id_M584751ScriptRootC906906">
                            <!-- Composite Start -->
                            <!-- <div id="M584751ScriptRootC906906"></div> -->
                            <!-- Composite End -->
                        </div>

                        <div class="smn_spy" data-name="smn24_id_teaserBlockCenter">
                            <teaser-block-center v-if="teasers" :teasers="teasers[2]"></teaser-block-center>
                        </div>
                    </div>
                </div>
                <div v-if="!teasers.hideExternalTeaser" class="colum colum_right">
                    <div class="smn_spy" data-name="yandexRtb_id_yandex_rtb_R-A-584591-4">
                        <!-- Yandex.RTB R-A-584591-4 -->
                        <div id="yandex_rtb_R-A-584591-4"></div>
                    </div>

                    <div class="cont_colum">
                        <div class="smn_spy" data-name="smi2_id_unit_95619">
                            <div id="unit_95619"><a href="http://smi2.ru/">Новости СМИ2</a></div>
                        </div>
                    </div>

                    <div class="smn_spy" data-name="yandexRtb_id_yandex_rtb_R-A-584591-6">
                        <!-- Yandex.RTB R-A-584591-6 -->
                        <div id="yandex_rtb_R-A-584591-6"></div>
                    </div>
                </div>
                <div v-else class="colum colum_right">
                    <!--<div class="smn_spy" data-name="smn24_id_teaserBlockTopRight">
                        <teaser-block-top-right v-if="teasers" :teasers="teasers[5]"></teaser-block-top-right>
                    </div>-->
                    <div class="smn_spy teaser-right" data-name="smn24_id_teaserBlockBottomRight">
                        <teaser-block-bottom-right v-if="teasers" :teasers="teasers[1]"></teaser-block-bottom-right>
                    </div>
                </div>
                <div v-if="!teasers.hideExternalTeaser" class="full_center">
                    <div class="smn_spy" data-name="yandexRtb_id_yandex_rtb_R-A-584591-5">
                        <!-- Yandex.RTB R-A-584591-5 -->
                        <div id="yandex_rtb_R-A-584591-5"></div>
                    </div>

                    <div class="smn_spy" data-name="smi2_id_unit_95807">
                        <div id="unit_95807"><a href="http://smi2.ru/" >Новости СМИ2</a></div>
                    </div>

                    <div class="smn_spy" data-name="lentainform_id_M584751ScriptRootC906908">
                        <!-- Composite Start -->
                        <!-- <div id="M584751ScriptRootC906908"></div> -->
                        <!-- Composite End -->
                    </div>
                </div>
                <div v-else class="full_center">
                    <div class="smn_spy" data-name="smn24_id_teaserBlockBottomCenter">
                        <teaser-block-bottom-center v-if="teasers[6].length" :teasers="teasers[6]"></teaser-block-bottom-center>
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
    import TeaserBlockCenter from './teasers/TeaserBlockCenter';
    import TeaserBlockBottomRight from './teasers/TeaserBlockBottomRight';
    import TeaserBlockTopRight from './teasers/TeaserBlockTopRight';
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
    Vue.component('TeaserBlockCenter', TeaserBlockCenter);
    Vue.component('TeaserBlockBottomRight', TeaserBlockBottomRight);
    Vue.component('TeaserBlockTopRight', TeaserBlockTopRight);
    Vue.component('TeaserBlockBottomCenter', TeaserBlockBottomCenter);

    export default {
        name: "FullNews",
        mixins: [spy, config],
        props: ['newsId'],
        data() {
            return {
                news: [],
                teasers: [],
            }
        },
        methods: {
            urlDecode(str) {
                return decodeURIComponent((str + '').replace(/\+/g, '%20'));
            },
            replaceTeaserInText() {
                let vm = this;
                let teasersInText = vm.news.content.match(/\[teaser\]/g);
                if (teasersInText !== null && teasersInText.length > 0) {
                    for (let i = 0; i < teasersInText.length; i++) {
                        vm.news.content = vm.news.content.replace("[teaser]", vm.createTeaserInText(i));
                    }
                }
            },
            createTeaserInText(key) {
                let vm = this;
                let teaser = vm.teasers[3][key];
                let teaserStr = '';
                if (typeof teaser != "undefined") {
                    teaserStr = '<div class="teaserInText">';
                    teaserStr += '<a href="' + teaser.url + '" target="_blank">';
                    teaserStr += '<div class="image"><img src="' + teaser.image + '"/></div>';
                    teaserStr += '<p>' + teaser.name + '</p>';
                    teaserStr += '</a></div>';
                }
                return teaserStr;
            },
            hasQueryParams(param) {
                location.search.substr(1)
                    .split("&")
                    .some(function(item) {
                        return item.split("=")[0] == param
                    })
                return false;
            }
        },
        mounted() {
            let vm = this;

            $(document).scroll(function() {
                if ($(this).scrollTop() > $(".header").height()) {
                    $('.teaser-left').css('position',  'relative');
                    $('.teaser-right').css('position', 'relative');
                    if (
                        $("#content_container").height() > $(this).scrollTop() - $(".header").height()
                    ) {
                        $('.teaser-left').css('top',   $(this).scrollTop() - $(".header").height());
                        $('.teaser-right').css('top',  $(this).scrollTop() - $(".header").height());
                    }
                }
            });

            vm.$store.commit('setNewsId', {newsId: vm.newsId});
            vm.$store.commit('setParamsQuery', {paramsQuery: vm.$route.query});
            vm.$store.commit('setNewsType', {newsType: 5});

            let request = axios.get('/api/v1/' + 'fullnews/' + vm.newsId, {params: vm.$route.query});
            request.then(function (response) {
                vm.news = response.data;

                let requestTeasers = axios.get('/api/v1/' + 'teaser', {params: vm.$route.query});
                requestTeasers.then(function (response) {
                    vm.teasers = response.data;
                    vm.replaceTeaserInText();
                    vm.$store.commit('setHideExternalTeaser', vm.teasers.hideExternalTeaser);
                });
            })

            // Подгрузка сторонних ресурсов
            let scriptFirst = document.getElementById('M584751ScriptRootC906903');
            let scriptFirstSource = document.createElement('script');
            scriptFirstSource.setAttribute('src', 'https://jsc.lentainform.com/s/m/smn24.com.906903.js');
            scriptFirstSource.async = true;
            if (scriptFirst){
                scriptFirst.after(scriptFirstSource);
            }

            /*
            <div id="unit_95621"><a href="http://mirtesen.ru/">Новости МирТесен</a></div>
            var sc2 = document.createElement('script');
            sc2.type = 'text/javascript';
            sc2.async = true;
            sc2.src = '//news.mirtesen.ru/data/js/95621.js';
            sc2.charset = 'utf-8';
            var s2 = document.getElementsByTagName('script')[0];
            s2.parentNode.insertBefore(sc2, s2);
            */

            var sc3 = document.createElement('script');
            sc3.type = 'text/javascript';
            sc3.async = true;
            sc3.src = '//smi2.ru/data/js/95619.js';
            sc3.charset = 'utf-8';
            var s3 = document.getElementsByTagName('script')[0];
            s3.parentNode.insertBefore(sc3, s3);


            let script906908 = document.getElementById('content_container');
            let script906908Source = document.createElement('script');
            script906908Source.setAttribute('src', 'https://jsc.lentainform.com/s/m/smn24.com.918257.js');
            script906908Source.async = true;
            script906908.after(script906908Source);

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

                let script5 = document.getElementById('M584751ScriptRootC906908');
                let script5Source = document.createElement('script');
                script5Source.setAttribute('src', 'https://jsc.lentainform.com/s/m/smn24.com.906908.js');
                script5Source.async = true;
                if (script5) {
                    script5.after(script5Source);
                }

                let scriptSecond = document.getElementById('M584751ScriptRootC906906');
                let scriptSecondSource = document.createElement('script');
                scriptSecondSource.setAttribute('src', 'https://jsc.lentainform.com/s/m/smn24.com.906906.js');
                scriptSecondSource.async = true;
                if (scriptSecond){
                    scriptSecond.after(scriptSecondSource);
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

                /*
                let yandexRtb01Id = document.getElementById('yandex_rtb_R-A-582462-3');
                let yandexRtb01 = vm.urlDecode(vm.$root.yandexRtb01);
                if (yandexRtb01) {
                    let yandexRtb01Source = document.createElement('script');
                    yandexRtb01Source.innerHTML = yandexRtb01;
                    yandexRtb01Id.after(yandexRtb01Source);
                }
                 */

                let scriptYandex3 = document.getElementById('yandex_rtb_R-A-584591-3');
                let scriptYandex3Source = document.createElement('script');
                scriptYandex3Source.innerHTML = '(function(w, d, n, s, t) {\n' +
                    '                    w[n] = w[n] || [];\n' +
                    '                    w[n].push(function() {\n' +
                    '                        Ya.Context.AdvManager.render({\n' +
                    '                            blockId: "R-A-584591-3",\n' +
                    '                            renderTo: "yandex_rtb_R-A-584591-3",\n' +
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
                scriptYandex3.after(scriptYandex3Source);

                let scriptYandex4 = document.getElementById('yandex_rtb_R-A-584591-4');
                let scriptYandex4Source = document.createElement('script');
                scriptYandex4Source.innerHTML = '(function(w, d, n, s, t) {\n' +
                    '                        w[n] = w[n] || [];\n' +
                    '                        w[n].push(function() {\n' +
                    '                            Ya.Context.AdvManager.render({\n' +
                    '                                blockId: "R-A-584591-4",\n' +
                    '                                renderTo: "yandex_rtb_R-A-584591-4",\n' +
                    '                                async: true\n' +
                    '                            });\n' +
                    '                        });\n' +
                    '                        t = d.getElementsByTagName("script")[0];\n' +
                    '                        s = d.createElement("script");\n' +
                    '                        s.type = "text/javascript";\n' +
                    '                        s.src = "//an.yandex.ru/system/context.js";\n' +
                    '                        s.async = true;\n' +
                    '                        t.parentNode.insertBefore(s, t);\n' +
                    '                    })(this, this.document, "yandexContextAsyncCallbacks");';
                scriptYandex4.after(scriptYandex4Source);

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

                let scriptYandex8 = document.getElementById('yandex_rtb_R-A-584591-8');
                let scriptYandex8Source = document.createElement('script');
                scriptYandex8Source.innerHTML = '(function(w, d, n, s, t) {\n' +
                    '                                    w[n] = w[n] || [];\n' +
                    '                                    w[n].push(function() {\n' +
                    '                                        Ya.Context.AdvManager.render({\n' +
                    '                                            blockId: "R-A-584591-8",\n' +
                    '                                            renderTo: "yandex_rtb_R-A-584591-8",\n' +
                    '                                            async: true\n' +
                    '                                        });\n' +
                    '                                    });\n' +
                    '                                    t = d.getElementsByTagName("script")[0];\n' +
                    '                                    s = d.createElement("script");\n' +
                    '                                    s.type = "text/javascript";\n' +
                    '                                    s.src = "//an.yandex.ru/system/context.js";\n' +
                    '                                    s.async = true;\n' +
                    '                                    t.parentNode.insertBefore(s, t);\n' +
                    '                                })(this, this.document, "yandexContextAsyncCallbacks");';
                scriptYandex8.after(scriptYandex8Source);
            }
        }
    }
</script>

<style scoped>

    .teaser-left, .teaser-right {
        transition: .5s
    }

    .content {
        -ms-flex-wrap: wrap;
        flex-wrap: wrap;
    }

    .full_center {
        width: 100%;
    }

    .colum.colum_center h1 {
        font-weight: bold;
        font-size: 20px;
        margin-bottom: 15px;
    }

    .center_img {
        min-height: 250px;
    }

    .img_top_right {
        float: right;
        overflow: visible;
        margin-right: 25px;
        position: relative;
        z-index: 6;
    }

</style>