<template>
    <div>
        <layout-head></layout-head>

        <div v-if="externalTeaserReady">
            <!-- -----------------MOBILE--------------------- -->
            <div v-if="$isMobile()">
                <div class="content">
                    <div class="colum colum_left cont_colum disable-border">
                        <teaser-block-left :teasers="teasers[4]"></teaser-block-left>
                    </div>
                    <div class="colum colum_center">
                        <teaser-block-top disableBorder="true" :teasers="teasers[1]">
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
                            <teaser-block-center :teasers="teasers[2]"></teaser-block-center>
                        </div>
                    </div>
                    <div class="colum colum_right disable-border">
                        <div class="cont_colum">
                            <teaser-block-top-right :teasers="teasers[5]"></teaser-block-top-right>
                        </div>
                    </div>
                    <div class="full_center">
                        <div class="cont_colum disable-border">
                            <teaser-block-bottom-center :teasers="teasers[3]"></teaser-block-bottom-center>
                        </div>
                    </div>
                </div>
            </div>
            <!-- -----------------DESKTOP--------------------- -->
            <div v-else>
                <div class="content">
                    <div class="colum colum_left">
                        <div class="cont_colum">
                            <teaser-block-left :teasers="teasers[1]"></teaser-block-left>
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
                            <teaser-block-center :teasers="teasers[3]"></teaser-block-center>
                        </div>
                    </div>
                    <div class="colum colum_right">
                        <div class="cont_colum">
                            <teaser-block-bottom-right :teasers="teasers[2]"></teaser-block-bottom-right>
                        </div>
                    </div>
                    <div class="full_center">
                        <div class="cont_colum">
                            <teaser-block-bottom-center :teasers="teasers[5]"></teaser-block-bottom-center>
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
                            <smi295619 v-for="item in infinityExtNumberMobile" :key="item.id"></smi295619>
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
                        <smi295807 v-for="item in infinityExtNumber" :key="item.id"></smi295807>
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
                firstPageLength: 51,
                infinityPage: 0,
                infinityLength: 20,
                infinityFirstOffset: null,
                infinityLoading: false,
                infinityExtNumber: [1],
                infinityExtNumberMobile: [1]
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
            infinityScroll() {
                const vm = this;

                let bottomOfWindow = document.documentElement.scrollTop + window.innerHeight + 100 >= document.documentElement.offsetHeight;
                if (bottomOfWindow && vm.infinityLoading === false) {

                    // Тизеры могут сдвинуты первоначально, так как они сдвигаются при показе одному и томуже пользователю
                    if (vm.infinityFirstOffset === null) {
                        vm.infinityFirstOffset = vm.offset + vm.firstPageLength;
                    }

                    vm.infinityLoading = true;
                    let params = _.merge(vm.$route.query, {
                        offset: vm.offset,
                        blockType: 1,
                        infinityOffset: vm.infinityPage * vm.infinityLength + vm.infinityFirstOffset,
                        infinityLimit: vm.infinityLength
                    });
                    let requestTeasers = axios.get('/api/v1/' + 'teaser', {
                        params: params
                    });
                    requestTeasers.then(function (response) {
                        vm.infinityPage++;
                        vm.infinityLoading = false;
                        let tmpTeasers = response.data;
                        let tmpTeasersArr = _.values(tmpTeasers);

                        // Если тизеры закончились
                        if (tmpTeasersArr.length < vm.infinityLength) {
                            let newLength = vm.infinityLength - tmpTeasersArr.length - 1;

                            vm.infinityPage = 0;
                            vm.infinityLoading = true;
                            vm.infinityFirstOffset = newLength - 1;
                            let params = _.merge(vm.$route.query, {
                                offset: vm.offset,
                                blockType: 1,
                                infinityOffset: 0,
                                infinityLimit: newLength
                            });
                            let requestTeasers = axios.get('/api/v1/' + 'teaser', {
                                params: params
                            });
                            requestTeasers.then(function (response) {
                                let tmpTeasersSub = response.data;
                                let tmpTeasersArrSub = _.values(tmpTeasersSub);
                                vm.infinityLoading = false;

                                // Если только наши тизеры
                                if (vm.$store.state.hideExternalTeaser) {
                                    let newArrTmpSub = tmpTeasersArr.concat(tmpTeasersArrSub);
                                    let newArrSub = vm.teasers[5].concat(newArrTmpSub);
                                    vm.$set(vm.teasers, '5', newArrSub);
                                }
                            });
                        } else {
                            // Если десктоп и только наши тизеры
                            if (vm.$store.state.hideExternalTeaser) {
                                let newArr = vm.teasers[5].concat(tmpTeasersArr);
                                vm.$set(vm.teasers, '5', newArr);
                            }
                        }
                    });
                }
            },
            infinityScrollExt: async function () {
                const vm = this;

                if (vm.$isMobile()) {
                    let bottomOfWindow = document.documentElement.scrollTop + window.innerHeight + 100 >= document.documentElement.offsetHeight;
                    if (bottomOfWindow && vm.infinityLoading === false) {
                        vm.infinityLoading = true;
                        vm.infinityExtNumberMobile.push(1);
                        await this.$nextTick();
                        vm.infinityLoading = false;
                    }

                } else {
                    let bottomOfWindow = document.documentElement.scrollTop + window.innerHeight + 100 >= document.documentElement.offsetHeight;
                    if (bottomOfWindow && vm.infinityLoading === false) {
                        vm.infinityLoading = true;
                        vm.infinityExtNumber.push(1);
                        await this.$nextTick();
                        vm.infinityLoading = false;
                    }
                }
            }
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

            if (vm.externalTeaserReady) {
                window.addEventListener('scroll', vm.infinityScroll);
            } else {
                window.addEventListener('scroll', vm.infinityScrollExt);
            }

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
                if (Number(localStorage.getItem('newsView' + vm.news.id)) * 1 + vm.firstPageLength > vm.news.countsTeaser) {
                    vm.offset = 0;
                    localStorage.setItem('newsView' + vm.news.id, 0)
                } else {
                    vm.offset = Number(localStorage.getItem('newsView' + vm.news.id)) * 1;
                }

                let params = _.merge(vm.$route.query, {
                    blockType: 1,
                    offset: vm.offset,
                    limit: vm.firstPageLength
                });
                let requestTeasers = axios.get('/api/v1/' + 'teaser', {
                    params: params
                });
                requestTeasers.then(function (response) {
                    vm.$store.commit('setHideExternalTeaser', response.data.hideExternalTeaser);
                    let tmpTeasers = response.data;
                    let tmpTeasersArr = _.values(tmpTeasers);

                    if (!vm.$isMobile() && response.data.hideExternalTeaser) {
                        vm.$set(vm.teasers, '1', tmpTeasersArr.splice(0, 10));
                        vm.$set(vm.teasers, '2', tmpTeasersArr.splice(0, 10));
                        vm.$set(vm.teasers, '3', tmpTeasersArr.splice(0, 9));
                        vm.$set(vm.teasers, '5', tmpTeasersArr.splice(0, 20));
                        vm.firstPageLength = 49;
                    } else if (vm.$isMobile() && response.data.hideExternalTeaser) {
                        vm.$set(vm.teasers, '1', tmpTeasersArr.splice(0, 2));
                        vm.$set(vm.teasers, '2', tmpTeasersArr.splice(0, 9));
                        vm.$set(vm.teasers, '3', tmpTeasersArr.splice(0, 20));
                        vm.$set(vm.teasers, '4', tmpTeasersArr.splice(0, 10));
                        vm.$set(vm.teasers, '5', tmpTeasersArr.splice(0, 10));
                        vm.firstPageLength = 51;
                    }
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