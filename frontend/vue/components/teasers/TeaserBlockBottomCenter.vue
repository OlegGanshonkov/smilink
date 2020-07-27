<template>
    <div :class="disableBorder ? 'smn_spy disable-border': 'smn_spy'" data-name="smn24_id_teaserBlockBottomCenter">
        <h2>Новости партнеров</h2>
        <div id="teaserBlockBottomCenter" class="row">
            <div v-inview:once="inView" :data-id="item.id" class="teaser col-md-3" v-for="(item, index) in teasers">
                <a @click="showTeaser(item.id)" :href="item.url" target="_blank">
                    <div v-if="showCtr">{{item.ctr}}</div>
                    <div class="image"><img :src="item.image"/></div>
                    <p>{{ item.name }}</p>
                </a>
            </div>
            <div class="endItem"></div>
        </div>
        <div class="bottomBlockCenter"></div>
    </div>
</template>

<script>
    import Vue from 'vue';
    import axios from 'axios';
    import Inview from 'vueinview';

    Vue.use(Inview);

    export default {
        name: "TeaserBlockCenter",
        props: {
            teasers: Array,
            disableBorder: false
        },
        data() {
            return {
                showCtr: false
            }
        },
        methods: {
            inView($v){
                const vm = this;

                $v.enter = (el) => {
                    vm.$store.commit('setTeasersInView', {value: el.getAttribute('data-id')});
                }
            },
            showTeaser(teaserId) {
                let vm = this;

                axios.post('/api/v1/' + 'teaser/stat', {
                    id: teaserId,
                    params: vm.$route.query
                });

                return true;
            },
        },
        mounted() {
            const vm = this;

            vm.showCtr = vm.$route.query.showCtr && vm.$route.query.showCtr === 'show';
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

    .bottomBlockCenter {
        height: 30px;
    }

    .disable-border .teaser {
        border: 0px !important;
    }

    h2 {
        font-weight: bold;
        font-size: 20px;
        line-height: 23px;
        -webkit-text-decoration-line: underline;
        text-decoration-line: underline;
        text-transform: uppercase;
        color: #FF0101;
        margin-bottom: 20px;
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
        .bottomBlockCenter {
            height: 0px;
        }
        #teaserBlockCenter{
            margin:0px !important;
        }

        h2 {
            width: 100%;
            text-decoration: none;
            border-bottom: 1px solid red;
        }
        .teaser {
            border:2px dashed #FF4742;
            margin-bottom: 10px;
            padding: 0px;
        }

        .teaser a {
            display: flex;
            -ms-flex-wrap: inherit;
            flex-wrap: inherit;
        }

        .teaser .image  {
            height: 75px;
            width: 100px;
            overflow: hidden;
            margin: 0px;
        }
        .teaser p {
            flex: 1 0;
            padding-top: 5px;
            padding-right: 5px;
            padding-left: 5px;
        }
        .teaser .image img {
        }
    }



</style>