<template>
    <div>
        <div class="smn_spy" data-name="smi2_id_unit_95619">
            <div id="unit_95619"><a href="http://smi2.ru/">Новости СМИ2</a></div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "Smi295619",
        props: {},
        methods: {},
        mounted() {
            let vm = this;
            let sc3 = document.createElement('script');
            sc3.type = 'text/javascript';
            sc3.async = true;
            sc3.src = '//smi2.ru/data/js/95619.js';
            sc3.charset = 'utf-8';
            let s3 = document.getElementsByTagName('script')[0];
            let el = document.querySelector('#unit_95619');
            //if (el !== null && vm.$store.state.externalTeaserReady === false) {
            if (el !== null) {
                s3.parentNode.insertBefore(sc3, s3);
            }
        }
    }
</script>

<style></style>