<template>
    <div>
        <div class="smn_spy" data-name="smi2_id_unit_95807">
            <div id="unit_95807"><a href="http://smi2.ru/">Новости СМИ2</a></div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "Smi295807",
        props: {},
        methods: {},
        mounted() {
            let vm = this;
            let smi2_95807_source = document.createElement('script');
            smi2_95807_source.type = 'text/javascript';
            smi2_95807_source.async = true;
            smi2_95807_source.src = '//smi2.ru/data/js/95807.js';
            smi2_95807_source.charset = 'utf-8';
            let smi2_95807 = document.getElementsByTagName('script')[0];
            let el = document.querySelector('#unit_95807');
            if (el !== null && vm.$store.state.externalTeaserReady === false) {
                smi2_95807.parentNode.insertBefore(smi2_95807_source, smi2_95807);
            }
        }
    }
</script>

<style></style>