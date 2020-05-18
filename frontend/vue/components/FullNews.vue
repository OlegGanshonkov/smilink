<template>
    <div>
        <ul id="fullNews">
            <div><img :src="news.image"/></div>
            <template>
                <div>
                    <span v-html="news.content"></span>
                </div>
            </template>
        </ul>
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
        methods: {
        },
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

    #fullNews {
        padding: 40px;
    }

    #fullNews li {
        border: 1px solid #ccc;
        padding: 10px;
        margin-bottom: 5px;
    }

</style>