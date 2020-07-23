<template>
    <div>
        <div class="smn_spy" data-name="smi2_id_unit_95806">
            <div id="unit_95806"><a href="http://smi2.ru/" >Новости СМИ2</a></div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "Smi295806",
        props: {},
        methods: {},
        mounted() {
            let vm = this;
            let smi2_95806_source = document.createElement('script');
            smi2_95806_source.type = 'text/javascript';
            smi2_95806_source.async = true;
            smi2_95806_source.src = '//smi2.ru/data/js/95806.js';
            smi2_95806_source.charset = 'utf-8';
            let smi2_95806 = document.getElementsByTagName('script')[0];
            let el = document.querySelector('#unit_95806');
            if (el !== null && vm.$store.state.externalTeaserReady === false) {
                smi2_95806.parentNode.insertBefore(smi2_95806_source, smi2_95806);
            }
        }
    }
</script>

<style></style>