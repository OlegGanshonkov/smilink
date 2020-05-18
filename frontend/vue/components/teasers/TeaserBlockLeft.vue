<template>
    <div>
        <h2>Последние новости</h2>
        <div id="teaserBlockLeft" >
            <div class="teaser" v-for="(item, index) in teasers">
                <router-link :to="item.url" class="">
                    <div class="image col-md-4"><img :src="item.image"/></div>
                    <p class="col-md-8">{{ item.name }}</p>
                </router-link>
                <div class="endItem"></div>
            </div>
        </div>
    </div>
</template>

<script>
    import Vue from 'vue';
    import axios from 'axios';

    export default {
        name: "TeaserBlockLeft",
        props: ['newsId'],
        data() {
            return {
                teasers: []
            }
        },
        methods: {},
        mounted() {
            let vm = this;

            let request = axios.get(this.$store.state.apiUrl + 'teaser', {
                params: {
                    blockType: 1
                },
            });
            request.then(function (response) {
                vm.teasers = response.data;
            });

        }
    }
</script>

<style scoped>

    .endItem {
        clear: both;
        height: 0px;
    }

    #teaserBlockLeft {
    }

    #teaserBlockLeft .teaser {
        margin-bottom: 15px;
        overflow: visible;
    }

    .teaser a {
        color: black;
        line-height: 16px;
        overflow: visible;
        display: flex;
        -ms-flex-wrap: wrap;
        flex-wrap: wrap;
    }

    .teaser a:hover {
        color: rgb(0, 123, 255);
    }

    .teaser .image {
        padding-right: 5px;
        padding-left: 5px;
    }

    .teaser .image img {
    }

    .teaser p {
        padding-right: 5px;
        padding-left: 5px;
        margin-bottom: 0px;
    }


</style>