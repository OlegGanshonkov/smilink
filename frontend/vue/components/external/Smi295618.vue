<template>
    <div>
        <div class="smn_spy" data-name="smi2_id_unit_95618">
            <div id="unit_95618"><a href="http://smi2.ru/">Новости СМИ2</a></div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "Smi295618",
        props: {},
        methods: {},
        mounted() {
            let vm = this;
            let sc = document.createElement('script');
            sc.type = 'text/javascript';
            sc.async = true;
            sc.src = '//smi2.ru/data/js/95618.js';
            sc.charset = 'utf-8';
            let s = document.getElementsByTagName('script')[0];
            let el = document.querySelector('#unit_95618');
            if (el !== null && vm.$store.state.externalTeaserReady === false) {
                s.parentNode.insertBefore(sc, s);
            }
        }
    }
</script>

<style></style>