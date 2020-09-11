<template>
    <div>
        <layout-head></layout-head>

        <div v-if="externalTeaserReady">
            <!-- -----------------MOBILE--------------------- -->
            <div v-if="$isMobile()">
                <div class="content">
                    <div class="colum colum_left">
                        <div class="cont_colum">
                            <teaser-block-left disableBorder="true" :teasers="teasers[4]"></teaser-block-left>
                        </div>
                    </div>
                    <div class="colum colum_center">
                        <teaser-block-top disableBorder="true" :teasers="teasers[1]"></teaser-block-top>
                        <div class="center_img"
                             :style="news.fullImage ? {'background-image':'url(' + news.fullImage + ')'} : ''">
                            <div class="text_img">
                                <p class="text_img_p">{{ news.name }}</p>
                            </div>
                            <div class="mask"></div>
                        </div>

                        <div class="cont_colum">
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
                            <teaser-block-center disableBorder="true" :teasers="teasers[2]"></teaser-block-center>
                        </div>
                    </div>
                    <div class="colum colum_right">
                        <div class="cont_colum">
                            <teaser-block-top-right disableBorder="true" :teasers="teasers[5]"></teaser-block-top-right>
                        </div>
                    </div>
                    <div class="full_center">
                        <teaser-block-bottom-center disableBorder="true" :teasers="teasers[3]">
                        </teaser-block-bottom-center>
                    </div>
                </div>
            </div>
            <!-- -----------------DESKTOP--------------------- -->
            <div v-else>
                <div class="content">
                    <div class="colum colum_left">
                        <div :class="positionLeftFixed ? 'column_left_in position_fixed': 'column_left_in'"
                             :style="{ top: leftTop + 'px' }">
                            <div class="cont_colum">
                                <h2 class="teaserBlockLeft">Последние новости</h2>
                                <smi295805></smi295805>
                                <!-- <teaser-block-left :teasers="teasers[1]"></teaser-block-left> -->
                            </div>
                        </div>
                    </div>

                    <div class="colum colum_center">
                        <h1>{{ news.name }}</h1>
                        <div class="center_img"
                             :style="news.fullImage ? {'background-image':'url(' + news.fullImage + ')'} : ''">
                            <div class="text_img">
                                <p>&nbsp;</p>
                                <p>&nbsp;</p>
                                <p>&nbsp;</p>
                                <p>&nbsp;</p>
                            </div>
                        </div>

                        <div class="cont_colum">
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
                            <teaser-block-center :teasers="teasers[3]"></teaser-block-center>
                        </div>
                    </div>
                    <div class="colum colum_right">
                        <div :class="positionRightFixed ? 'column_right_in position_fixed': 'column_right_in'"
                             :style="{ top: rightTop + 'px' }">

                            <!--<div class="smn_spy" data-name="smn24_id_teaserBlockTopRight">
                                <teaser-block-top-right v-if="teasers" :teasers="teasers[5]"></teaser-block-top-right>
                            </div>-->
                            <smi295619></smi295619>
                            <!-- <teaser-block-bottom-right :teasers="teasers[2]"></teaser-block-bottom-right> -->
                        </div>
                    </div>
                    <div class="full_center">
                        <div style="height:40px;">&nbsp;</div>
                        <teaser-block-bottom-center :teasers="teasers[5]"></teaser-block-bottom-center>
                    </div>
                </div>
            </div>
        </div>
        <!-- -----------------teasers.hideExternalTeaser === false--------------------- -->
        <div v-else>
            <!-- -----------------MOBILE--------------------- -->
            <div v-if="$isMobile()">
                <div class="content">
                    <div class="colum colum_left">
                        <!--
                        <div class="smn_spy" data-name="smn24_id_teaserBlockLeft">
                            <teaser-block-left v-if="teasers" :teasers="teasers[1]"></teaser-block-left>
                        </div>
                        -->
                        <div class="colum_cont">
                            <!--
                            <div class="smn_spy" data-name="lentainform_id_M584751ScriptRootC906903">
                                <div id="M584751ScriptRootC906903"></div>
                            </div>
                            -->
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
                            <!--
                            <div class="smn_spy" data-name="lentainform_id_M584751ScriptRootC919625">
                                <div id="M584751ScriptRootC919625"></div>
                            </div>
                            -->
                            <!--
                            <div class="smn_spy" data-name="smn24_id_teaserBlockCenter">
                                <teaser-block-center v-if="teasers" :teasers="teasers[2]"></teaser-block-center>
                            </div>
                            -->
                        </div>
                    </div>
                    <div class="colum colum_right">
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
                        <div :class="positionLeftFixed ? 'column_left_in position_fixed': 'column_left_in'"
                             :style="{ top: leftTop + 'px' }">
                            <div class="cont_colum">
                                <!--
                                <div class="smn_spy" data-name="smn24_id_teaserBlockLeft">
                                    <teaser-block-left v-if="teasers" :teasers="teasers[1]"></teaser-block-left>
                                </div>
                                -->
                                <div class="colum_cont ">
                                    <h2 class="teaserBlockLeft">Последние новости</h2>
                                    <smi295805></smi295805>
                                    <!--
                                    <div class="smn_spy" data-name="lentainform_id_M584751ScriptRootC906903">
                                        <div id="M584751ScriptRootC906903"></div>
                                    </div>
                                    -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="colum colum_center">
                        <h1>{{ news.name }}</h1>
                        <div class="center_img"
                             :style="news.fullImage ? {'background-image':'url(' + news.fullImage + ')'} : ''">
                            <div class="text_img">
                                <p>&nbsp;</p>
                                <p>&nbsp;</p>
                                <p>&nbsp;</p>
                                <p>&nbsp;</p>
                            </div>
                        </div>

                        <div class="cont_colum">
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
                            <smi295806></smi295806>
                            <!--
                            <div class="smn_spy" data-name="lentainform_id_M584751ScriptRootC906906">
                                 <div id="M584751ScriptRootC906906"></div>
                            </div>
                            -->
                        </div>
                    </div>
                    <div class="colum colum_right">
                        <div :class="positionRightFixed ? 'column_right_in position_fixed': 'column_right_in'"
                             :style="{ top: rightTop + 'px' }">
                            <div class="cont_colum">
                                <smi295619></smi295619>
                            </div>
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
import TeaserBlockCenter from './teasers/TeaserBlockCenter';
import TeaserBlockBottomRight from './teasers/TeaserBlockBottomRight';
import TeaserBlockTopRight from './teasers/TeaserBlockTopRight';
import TeaserBlockBottomCenter from './teasers/TeaserBlockBottomCenter';
import TeaserBlockTop from './teasers/TeaserBlockTop';
import LayoutHead from "./LayoutHead";
import LayoutFooter from './LayoutFooter';
import VueMobileDetection from 'vue-mobile-detection';
import {spy} from './mixins/spy';
import {config} from './mixins/config';
import Smi295619 from './external/Smi295619';
import Smi295805 from './external/Smi295805';
import Smi295806 from './external/Smi295806';
import Smi295807 from './external/Smi295807';

Vue.use(VueMobileDetection);
Vue.component('LayoutHead', LayoutHead);
Vue.component('LayoutFooter', LayoutFooter);
Vue.component('TeaserBlockLeft', TeaserBlockLeft);
Vue.component('TeaserBlockCenter', TeaserBlockCenter);
Vue.component('TeaserBlockBottomRight', TeaserBlockBottomRight);
Vue.component('TeaserBlockTopRight', TeaserBlockTopRight);
Vue.component('TeaserBlockBottomCenter', TeaserBlockBottomCenter);
Vue.component('TeaserBlockTop', TeaserBlockTop);
Vue.component('Smi295619', Smi295619);
Vue.component('Smi295805', Smi295805);
Vue.component('Smi295806', Smi295806);
Vue.component('Smi295807', Smi295807);

export default {
    name: "FullNews",
    mixins: [spy, config],
    props: ['newsId'],
    data() {
        return {
            news: [],
            teasers: [],
            teasersHardCode: [],
            teasersHardCodeNum: 0,
            offset: 0,
            positionRightFixed: false,
            positionLeftFixed: false,
            rightTop: 0,
            rightTopInit: 0,
            leftTop: 0,
            leftTopInit: 0,
            externalTeaserReady: false,
            teaserInTextViewed: [],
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
        urlDecode(str) {
            return decodeURIComponent((str + '').replace(/\+/g, '%20'));
        },
        replaceTeaserInText(clear = false) {
            // let vm = this;
            // let teasersInText = vm.news.content.match(/\[teaser\]/g);
            // if (teasersInText !== null && teasersInText.length > 0) {
            //     for (let i = 0; i < teasersInText.length; i++) {
            //         let ell = clear ? "" : vm.createTeaserInText(i);
            //         vm.news.content = vm.news.content.replace("[teaser]", ell);
            //     }
            // }
            // vm.$nextTick(function () {
            //     vm.teaserInTextInview();
            // });


            let vm = this;
            let teasersInText = vm.news.content.match(/\[teaser\]/g);
            if (teasersInText !== null && teasersInText.length > 0) {
                for (let i = 0; i < teasersInText.length; i++) {
                    let ell = "";
                    vm.news.content = vm.news.content.replace("[teaser]", ell);
                }
            }

            teasersInText = vm.news.content.match(/\<p\>/g);
            if (teasersInText !== null && teasersInText.length > 0) {
                for (let i = 0; i < teasersInText.length; i++) {
                    let ell = clear ? "" : vm.createTeaserInText(i);
                    if (ell) {
                        let num = 0;
                        let tmp = null;
                        vm.news.content = vm.news.content.replace(/\<p\>/g, function (match) {
                            num++;
                            if (i === 0) {
                                tmp = Math.round(teasersInText.length / 2 - teasersInText.length / 2 / 2);
                                if (tmp === num) {
                                    return ell;
                                }
                            } else if (i === 1) {
                                tmp = Math.round(teasersInText.length / 2 + teasersInText.length / 2 / 2);
                                if (tmp === num) {
                                    return ell;
                                }
                            }
                            return "<p>";
                        });
                    }
                }
            }
            vm.$nextTick(function () {
                vm.teaserInTextInview();
            });
        },
        createTeaserInText(key) {
            let vm = this;
            let teaser = null;

            if (key === 0) {
                teaser = vm.teasersHardCode[0];
            } else if (key === 1) {
                teaser = vm.teasersHardCode[1];
            } else {
                return null;
            }
            let teaserStr = '';
            if (typeof teaser != "undefined") {
                teaserStr = '<p><div class="teaserInText" data-id="' + teaser.id + '">';
                teaserStr += '<a href="' + teaser.url + '" target="_blank">';
                teaserStr += '<div class="image"><img src="' + teaser.image + '"/></div>';
                teaserStr += '<p style="font-weight: bold;">' + teaser.name + '</p>';
                teaserStr += '</a></div>';
            }
            return teaserStr;

            // let teaser = vm.teasers[3][key];
            // let teaserStr = '';
            // if (typeof teaser != "undefined") {
            //     teaserStr = '<div class="teaserInText" data-id="' + teaser.id + '">';
            //     teaserStr += '<a href="' + teaser.url + '" target="_blank">';
            //     teaserStr += '<div class="image"><img src="' + teaser.image + '"/></div>';
            //     teaserStr += '<p>' + teaser.name + '</p>';
            //     teaserStr += '</a></div>';
            // }
            // return teaserStr;
        },
        hasQueryParams(param) {
            location.search.substr(1)
                .split("&")
                .some(function (item) {
                    return item.split("=")[0] == param
                })
            return false;
        },
        handleScroll(event) {
            const vm = this;

            let fullTop = document.querySelector('.full_center').offsetTop;
            let leftHeight = document.querySelector('.column_left_in').offsetHeight;
            let rightHeight = document.querySelector('.column_right_in').offsetHeight;
            let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

            // right
            if (scrollTop + 20 > vm.rightTopInit) {
                if ((scrollTop + rightHeight) < fullTop) {
                    vm.positionRightFixed = true;
                    vm.rightTop = 20;
                } else {
                    vm.positionRightFixed = false;
                    vm.rightTop = fullTop - rightHeight - vm.rightTopInit - 20;
                }
            } else {
                vm.positionRightFixed = false;
                vm.rightTop = 0;
            }
            // left
            if (scrollTop + 20 > vm.leftTopInit) {
                if ((scrollTop + leftHeight) < fullTop) {
                    vm.positionLeftFixed = true;
                    vm.leftTop = 20;
                } else {
                    vm.positionLeftFixed = false;
                    vm.leftTop = fullTop - leftHeight - vm.leftTopInit - 20;
                }
            } else {
                vm.positionLeftFixed = false;
                vm.leftTop = 0;
            }
        },
        /**
         * Отправляем в стату инфу о просмотре тизеров по ids
         */
        statTeasers() {
            const vm = this;

            if (vm.$store.state.teasersInView.length > 0) {
                axios.post('/api/v1/' + 'fullnews/stat-teasers', {
                    id: vm.newsId,
                    ids: vm.$store.state.teasersInView,
                    params: vm.$route.query
                });
                vm.$store.commit('clearTeasersInView');
            }
        },
        /**
         * Отправляем в стату инфу о просмотре тизеров по ids
         */
        teaserInTextInview() {
            const vm = this;

            let teasersInTextArr = document.querySelectorAll('.teaserInText');
            _.forEach(teasersInTextArr, function (el, key) {
                let isset = vm.teaserInTextViewed.indexOf(el.getAttribute('data-id'));

                if (isset === -1 && vm.isVisible(el)) {
                    axios.post('/api/v1/' + 'fullnews/stat-teasers', {
                        id: vm.newsId,
                        ids: [el.getAttribute('data-id')],
                        params: vm.$route.query
                    });
                    vm.teaserInTextViewed.push(el.getAttribute('data-id'));
                }
            });
        },
        isVisible(el) {
            let elTop = el.offsetTop;

            return (elTop > (window.pageYOffset) && elTop < (window.pageYOffset + window.innerHeight));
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
                    blockType: 2,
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
                            blockType: 2,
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
        // vm.externalTeaserReady = vm.$route.query.utm_source && vm.$store.state.hideExt.indexOf(vm.$route.query.utm_source) !== -1;
        vm.externalTeaserReady = 1;
        vm.$store.commit('setExternalTeaserReady', vm.externalTeaserReady);
    },
    mounted() {
        let vm = this;

        if (!vm.$isMobile()) {
            if (window.innerWidth > 1050) {
                vm.rightTopInit = document.querySelector('.column_right_in').offsetTop;
                vm.leftTopInit = document.querySelector('.column_left_in').offsetTop;
                window.addEventListener('scroll', vm.handleScroll);
            }
        }

        window.addEventListener('scroll', vm.teaserInTextInview);
        window.setInterval(vm.statTeasers, 4000);
        if (vm.externalTeaserReady) {
            window.addEventListener('scroll', vm.infinityScroll);
        } else {
            window.addEventListener('scroll', vm.infinityScrollExt);
        }

        vm.$store.commit('setNewsId', {newsId: vm.newsId});
        vm.$store.commit('setParamsQuery', {paramsQuery: vm.$route.query});
        vm.$store.commit('setNewsType', {newsType: 5});

        let request = axios.get('/api/v1/' + 'fullnews/' + vm.newsId, {params: vm.$route.query});
        request.then(function (response) {
            vm.news = response.data;
            document.title = 'SMN24 - ' + vm.news.name;

            if (localStorage.getItem('fullNewsView' + vm.news.id)) {
                localStorage.setItem(
                    'fullNewsView' + vm.news.id, Number(localStorage.getItem('fullNewsView' + vm.news.id)) + 1
                );
            } else {
                localStorage.setItem('fullNewsView' + vm.news.id, 1)
            }
            if (Number(localStorage.getItem('fullNewsView' + vm.news.id)) * 1 + vm.firstPageLength > vm.news.countsTeaser) {
                vm.offset = 0;
                localStorage.setItem('fullNewsView' + vm.news.id, 0);
            } else {
                vm.offset = Number(localStorage.getItem('fullNewsView' + vm.news.id)) * 1;
            }

            let params = _.merge(vm.$route.query, {
                blockType: 2,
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

                vm.$set(vm.teasersHardCode, '0', _.find(tmpTeasersArr, function (obj) {
                    return obj.id === 732;
                }));
                vm.$set(vm.teasersHardCode, '1', _.find(tmpTeasersArr, function (obj) {
                    return obj.id === 733;
                }));

                if (!vm.$isMobile() && response.data.hideExternalTeaser) {
                    // vm.$set(vm.teasers, '1', tmpTeasersArr.splice(0, 10));
                    // vm.$set(vm.teasers, '2', tmpTeasersArr.splice(0, 10));
                    vm.$set(vm.teasers, '3', tmpTeasersArr.splice(0, 24));
                    vm.$set(vm.teasers, '5', tmpTeasersArr.splice(0, 8));
                    vm.firstPageLength = 32;
                } else if (vm.$isMobile() && response.data.hideExternalTeaser) {
                    vm.$set(vm.teasers, '1', tmpTeasersArr.splice(0, 2));
                    vm.$set(vm.teasers, '2', tmpTeasersArr.splice(0, 9));
                    vm.$set(vm.teasers, '3', tmpTeasersArr.splice(0, 20));
                    vm.$set(vm.teasers, '4', tmpTeasersArr.splice(0, 10));
                    vm.$set(vm.teasers, '5', tmpTeasersArr.splice(0, 10));
                    vm.firstPageLength = 51;
                }

                if (vm.externalTeaserReady) {
                    vm.replaceTeaserInText();
                } else {
                    vm.replaceTeaserInText(true);
                }

                // Внешний блок в тексте
                if (vm.news.hasExtCode === true) {
                    let script95814 = document.getElementById('content_container');
                    let script95814Source = document.createElement('script');
                    script95814Source.setAttribute('src', '//smi2.ru/data/js/95814.js');
                    script95814Source.async = true;
                    script95814Source.type = 'text/javascript';
                    script95814Source.charset = 'utf-8';
                    script95814.after(script95814Source);
                }
            });
        })

        // Подгрузка сторонних ресурсов
        /*
        let scriptFirst = document.getElementById('M584751ScriptRootC906903');
        let scriptFirstSource = document.createElement('script');
        scriptFirstSource.setAttribute('src', 'https://jsc.lentainform.com/s/m/smn24.com.906903.js');
        scriptFirstSource.async = true;
        if (scriptFirst) {
            scriptFirst.after(scriptFirstSource);
        }

        var sc2 = document.createElement('script');
        sc2.type = 'text/javascript';
        sc2.async = true;
        sc2.src = '//news.mirtesen.ru/data/js/95621.js';
        sc2.charset = 'utf-8';
        var s2 = document.getElementsByTagName('script')[0];
        s2.parentNode.insertBefore(sc2, s2);

        let script919625 = document.getElementById('M584751ScriptRootC919625');
        let script919625Source = document.createElement('script');
        script919625Source.setAttribute('src', 'https://jsc.lentainform.com/s/m/smn24.com.919625.js');
        script919625Source.async = true;
        script919625.after(script919625Source);

        let yandexRtb01Id = document.getElementById('yandex_rtb_R-A-582462-3');
        let yandexRtb01 = vm.urlDecode(vm.$root.yandexRtb01);
        if (yandexRtb01) {
            let yandexRtb01Source = document.createElement('script');
            yandexRtb01Source.innerHTML = yandexRtb01;
            yandexRtb01Id.after(yandexRtb01Source);
        }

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
        if (scriptSecond) {
            scriptSecond.after(scriptSecondSource);
        }

        */
    }
}
</script>

<style scoped>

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