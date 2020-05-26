<template>
    <div>
        <h2>ЧИТАЮТ СЕЙЧАС</h2>
        <div id="teaserBlockCenter" class="row">
            <div class="teaser col-md-4" v-for="(item, index) in teasers">
                <a :href="item.url" target="_blank">
                    <div class="image"><img :src="item.image"/></div>
                    <p>{{ item.name }}</p>
                </a>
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

    #teaserBlockCenter {
        text-align: center;
        vertical-align: top;
    }

    #teaserBlockCenter .teaser {
        overflow: visible;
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

    @media screen and (min-width: 768px) {
        #teaserBlockCenter {
            margin-right: 0px;
            margin-left: 0px;
        }

        .teaser.col-md-4 {
            padding-right: 21px;
            padding-left: 0px;
        }
    }

    @media screen and (max-width: 768px) {

        #teaserBlockCenter .teaser {
            overflow: visible;
            text-align: left;
            margin-bottom: 15px;
        }
    }



</style>