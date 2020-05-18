<template>
    <div>
        <router-view />
        <ul id="main">
            <li v-for="(item, index) in news">
                <router-link :to="'/news/' + item.id">
                    <h4>{{ item.name }}</h4>
                    <div><img :src="item.image"/></div>
                </router-link>
            </li>
        </ul>
    </div>
</template>

<script>
    import Vue from 'vue';
    import axios from 'axios';

    export default {
        name: "Main",
        data() {
            return {
                news: []
            }
        },
        methods: {
        },
        mounted() {
            let vm = this;

            let request = axios.get(this.$store.state.apiUrl + 'news', {
                params: {
                    limit: 10
                }
            });
            request.then(function (response) {
                vm.news = response.data.models;
            })
        }
    }
</script>

<style scoped>

    #main {
        padding: 40px;
    }

    #main li {
        border: 1px solid #ccc;
        padding: 10px;
        margin-bottom: 5px;
    }

</style>