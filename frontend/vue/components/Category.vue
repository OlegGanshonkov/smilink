<template>
    <div id="page-4">
        <layout-head></layout-head>

        <div class="content">
            <div :class="'item item_' + (index+1)" v-for="(item, index) in news[1]" @click="showNews(item.id)">
                <div class="center_img"
                     :style="item.fullImage && item.middleImage ? ( index === 0 ?
                        {'background-image':'url(' + item.fullImage + ')'} :
                        {'background-image':'url(' + item.middleImage + ')'}
                        ) : ''">
                    <div class="text_img">
                        <span class="titl_cat">{{ item.category }}</span>
                        <p v-if="index === 0" class="text_img_p">
                            <span>{{ item.name }}</span>
                            <span class="data">{{ item.date }}</span>
                        </p>
                    </div>
                </div>
                <div v-if="index !== 0" class="title_item">
                    <h4>{{ item.name }}</h4>
                    <span class="data">{{ item.date }}</span>
                </div>
            </div>
        </div>
        <div class="content">
            <div class="colum colum_center">
                <h2 class="title_colum_center">последние новости</h2>
                <div class="item" v-for="(item, index) in news[5]" @click="showNews(item.id)">
                    <div class="center_img"
                         :style="item.middleImage ? {'background-image':'url(' + item.middleImage + ')'} : ''">
                        <div class="text_img">
                            <span class="titl_cat">{{ item.category }}</span>
                        </div>
                    </div>
                    <div class="title_item">
                        <h4>{{ item.name }}</h4>
                        <span class="data">{{ item.date }}</span>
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
    import LayoutHead from "./LayoutHead";
    import LayoutFooter from './LayoutFooter';

    Vue.component('LayoutHead', LayoutHead);
    Vue.component('LayoutFooter', LayoutFooter);

    export default {
        name: "Category",
        props: ['categoryId'],
        data() {
            return {
                news: [],
            }
        },
        methods: {
            showNews(newsId) {
                let vm = this;

                let newQuery = vm.$route.query;
                _.unset(newQuery, ['blockType']);
                _.unset(newQuery, ['offset']);
                _.unset(newQuery, ['limit']);

                let routeData = this.$router.resolve({
                    path: '/news/' + newsId,
                    query: newQuery,
                });
                window.open(routeData.href, '_blank');
            },
        },
        mounted() {
            let vm = this;

            let request = axios.get('/api/v1/' + 'categories/' + vm.categoryId);
            request.then(function (response) {
                vm.news = response.data.news;
            })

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

</style>