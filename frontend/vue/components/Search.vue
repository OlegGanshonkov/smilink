<template>
    <div class="searchPage">
        <layout-head></layout-head>

        <!-- -----------------MOBILE--------------------- -->
        <div v-if="$isMobile()">
            <div class="content">
                <div class="colum colum_left" style="display: none;">
                </div>

                <div class="colum colum_center">
                    <div class="cont_colum searchBlock">
                        <input v-model="search" placeholder="Поиск по сайту"/>
                        <img @click="searchMethod"  class="searchImg" src="/images/search.svg"/>
                        <hr/>
                    </div>
                    <div :data-id="item.id" class="news" v-for="(item, index) in news">
                        <a @click="showNews(item.id)" :href="item.url" target="_blank">
                            <h3>{{ item.name }}</h3>
                            <template>
                                <div>
                                    <span v-html="item.content"></span>
                                </div>
                            </template>
                        </a>
                        <div class="endItem"></div>
                    </div>
                    <p v-show="news.length===0" style="font-size: 26px; padding-bottom: 20px;">Ничего не найдено</p>
                </div>
                <div class="colum colum_right">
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
                    </div>
                    <div class="cont_colum">
                        <div class="colum_cont">
                            <smi295805></smi295805>
                        </div>
                    </div>
                </div>

                <div class="colum colum_center">
                    <div class="cont_colum searchBlock">
                        <input v-model="search" placeholder="Поиск по сайту"/>
                        <img @click="searchMethod" class="searchImg" src="/images/search.svg"/>
                        <hr/>
                    </div>
                    <div class="cont_colum">
                        <div :data-id="item.id" class="news" v-for="(item, index) in news">
                            <a @click="showNews(item.id)" :href="item.url" target="_blank">
                                <h3>{{ item.name }}</h3>
                                <template>
                                    <div>
                                        <span v-html="item.content"></span>
                                    </div>
                                </template>
                            </a>
                            <div class="endItem"></div>
                        </div>
                        <p v-show="news.length===0" style="font-size: 26px; padding-bottom: 20px;">Ничего не найдено</p>
                    </div>

                    <div class="cont_colum">
                        <smi295806></smi295806>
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
                </div>
            </div>
        </div>

        <layout-footer></layout-footer>
    </div>
</template>

<script>
    import Vue from 'vue';
    import axios from 'axios';
    import LayoutHead from "./LayoutHead";
    import LayoutFooter from './LayoutFooter';
    import VueMobileDetection from 'vue-mobile-detection';
    import Smi295618 from "./external/Smi295618";
    import Smi296145 from "./external/Smi296145";
    import Smi295807 from "./external/Smi295807";
    import Smi295806 from "./external/Smi295806";
    import Smi296083 from "./external/Smi296083";

    Vue.use(VueMobileDetection);
    Vue.component('LayoutHead', LayoutHead);
    Vue.component('LayoutFooter', LayoutFooter);
    Vue.component('Smi295618', Smi295618);
    Vue.component('Smi296145', Smi296145);
    Vue.component('Smi295807', Smi295807);
    Vue.component('Smi295806', Smi295806);
    Vue.component('Smi296083', Smi296083);

    export default {
        name: "Search",
        data() {
            return {
                news: [],
                search: ''
            }
        },
        methods: {
            showNews(newsId) {
                const vm = this;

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
            searchMethod(){
                const vm = this;
                let params = _.merge(vm.$route.query, {search: vm.search});
                let request = axios.get('/api/v1/' + 'news/search', {params: params});
                request.then(function (response) {
                    vm.news = response.data;
                });
            }
        },
        created() {
            const vm = this;
            vm.search = vm.$route.query.search && vm.$route.query.search !== '' ? vm.$route.query.search : '';
        },
        mounted() {
            const vm = this;

            let params = _.merge(vm.$route.query, {search: vm.search});
            let request = axios.get('/api/v1/' + 'news/search', {params: params});
            request.then(function (response) {
                vm.news = response.data;
            });

        }
    }
</script>

<style>
    .searchPage .news p {
        padding: 5px 0px 5px;
        display: inline-block;
    }

    .searchTag {
        background: #dedede;
    }
</style>
<style scoped>


    .searchBlock {
        padding: 30px 20px 15px 20px;
    }

    .searchBlock input {
        margin-right: 40px;
        border: 0px;
        font-size: 24px;
        outline: 0;
    }

    .searchBlock img {
        float: right;
        height: 30px;
    }

    h3 {
        cursor: pointer;
        font-size: 22px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    h3:hover {
        color: #585858;
    }

    .news {
        padding-bottom: 20px;
    }

    .news p {
        padding: 5px 0px 10px;
    }

    .content {
        -ms-flex-wrap: wrap;
        flex-wrap: wrap;
    }

    .full_center {
        width: 100%;
    }

    @media screen and (max-width: 768px) {
        .searchBlock {
            padding: 20px 20px 10px 20px;
        }

        .searchBlock input {
            width: 70%;
        }

        .searchBlock img {

        }

        h3 {
        }
    }

</style>