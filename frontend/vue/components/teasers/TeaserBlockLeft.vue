<template>
    <div>
        <h2>Последние новости</h2>
        <div id="teaserBlockLeft">
            <div class="teaser" v-for="(item, index) in teasers">
                <a :href="item.url" target="_blank">
                    <div class="image col-md-4"><img :src="item.image"/></div>
                    <p class="col-md-8">{{ item.name }}</p>
                </a>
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
        props: {
            teasers: Array
        },
        data() {
            return {
            }
        },
        methods: {},
        mounted() {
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

    .teaser .image img {
    }

    .teaser p {
        padding-right: 5px;
        padding-left: 5px;
        margin-bottom: 0px;
    }

    @media screen and (min-width: 768px) {
        .teaser .image {
            padding-right: 10px;
            padding-left: 0px;
        }

        .teaserBlockCenter {
            margin-right: 0px;
            margin-left: 0px;
        }

        .teaser.col-md-4 {
            padding-right: 21px;
            padding-left: 0px;
        }
    }


</style>