<template>
    <div>
        <h2>Последние новости</h2>
        <div id="teaserBlockCenter" class="row">
            <div class="teaser col-md-4" v-for="(item, index) in teasers">
                <router-link :to="item.url">
                    <div class="image"><img :src="item.image"/></div>
                    <p>{{ item.name }}</p>
                </router-link>
            </div>
            <div class="endItem"></div>
        </div>
        <div style="height: 30px;"></div>
    </div>
</template>

<script>
    import Vue from 'vue';
    import axios from 'axios';

    export default {
        name: "TeaserBlockCenter",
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
                    blockType: 2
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

    #teaserBlockCenter {
        text-align: center;
        vertical-align: top;
    }

    #teaserBlockCenter .teaser {
        overflow: visible;
        margin-bottom: 15px;
        text-align: left;
    }

    .teaser a {
        color: black;
        line-height: 16px;
        overflow: visible;
    }

    .teaser a:hover {
        color: rgb(0, 123, 255);
    }

    .teaser .image {
        margin-bottom: 8px;
    }

    .teaser .image img {

    }

    .teaser p {
        margin-bottom: 0px;
    }


</style>