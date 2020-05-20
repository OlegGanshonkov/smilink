<template>
    <div>
        <div class="content_top">
            <router-link :to="'/'">
                <div class="head">
                    <ul class="top_ul ul_menu">
                        <li class="ittem li-1"><a href=""><span class="red_text">#</span>ПОЛИТИКА</a></li>
                        <li class="ittem li-2"><a href=""><span class="red_text">#</span>ПРОИСШЕСТВИЯ</a></li>
                        <li class="ittem li-3"><a href=""><span class="red_text">#</span>В МИРЕ</a></li>
                        <li class="ittem li-4"><a href=""><span class="red_text">#</span>НАУКА</a></li>
                    </ul>
                    <ul class="top_ul ul_currency">
                        <li class="ittem li-1"><span class="red_text bold">USD</span> <span id="usd">73,86</span></li>
                        <li class="ittem li-2"><span class="red_text bold">EUR</span> <span id="eur">79,93</span></li>
                        <li class="ittem li-3"><span class="red_text bold">НЕФТЬ</span> <span id="neft">29,91</span>
                        </li>
                    </ul>
                    <span style="display: none;" class="date date-0">7 мая 2020</span>
                </div>
            </router-link>
        </div>
    </div>
</template>

<script>

    export default {
        name: "LayoutHead",
        data() {
            return {
                news: []
            }
        },
        methods: {
        },
        mounted() {
        }
    }
</script>

<style scoped>

</style>