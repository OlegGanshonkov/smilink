<template>
    <div :class="disableBorder ? 'smn_spy disable-border': 'smn_spy'" data-name="smn24_id_teaserBlockTopRight">
        <h2>Новости партнеров</h2>
        <div id="teaserBlockRight list-container">
            <div v-inview:once="inView" :data-id="item.id" class="teaser list-container-item" v-for="(item, index) in teasers">
                <a @click="showTeaser(item.id)" :href="item.url" target="_blank">
                    <div v-if="showCtr">{{item.ctr}}</div>
                    <div class="image col-md-12 col-xs-12">
                        <img :src="item.image"/>
                    </div>
                    <p class="col-md-12 col-xs-12">{{ item.name }}</p>
                </a>
                <div class="endItem"></div>
            </div>
        </div>
    </div>
</template>

<script>
    import Vue from 'vue';
    import axios from 'axios';
    import Inview from 'vueinview';

    Vue.use(Inview);

    export default {
        name: "TeaserBlockTopRight",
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

    #TeaserBlockTopRight {
    }

    .teaser {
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

    .teaser.list-container-item .image img {
        margin-bottom: 5px;
    }

    .teaser p {
        padding-right: 5px;
        padding-left: 5px;
        margin-bottom: 0px;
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
        .teaser .image {
            padding-right: 10px;
            padding-left: 0px;
        }
    }

    @media screen and (max-width: 768px) {
        h2 {
            width: 100%;
            text-decoration: none;
            border-bottom: 1px solid red;
        }
        .teaser {
            border:2px dashed #FF4742;
            margin-bottom: 10px;
        }

        .teaser a {
            -ms-flex-wrap: inherit;
            flex-wrap: inherit;
        }

        .teaser .image  {
            height: 75px;
            width: 100px;
            overflow: hidden;
            padding: 0px;
        }
        .teaser p {
            flex: 1 0;
            padding-top: 5px;
        }
        .teaser .image img {
        }
    }


</style>