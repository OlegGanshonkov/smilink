<template>
    <div>
        <div class="smn_spy" data-name="smi2_id_unit_96145">
            <div id="unit_96145"><a href="http://smi2.ru/">Новости СМИ2</a></div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "Smi296145",
        props: {},
        methods: {},
        mounted() {
            let vm = this;
            let sc_96145_source = document.createElement('script');
            sc_96145_source.type = 'text/javascript';
            sc_96145_source.async = true;
            sc_96145_source.src = '//smi2.ru/data/js/96145.js';
            sc_96145_source.charset = 'utf-8';
            let s2_96145 = document.getElementsByTagName('script')[0];
            let el = document.querySelector('#unit_96145');

            //if (el !== null && vm.$store.state.externalTeaserReady === false) {
            if (el !== null) {
                s2_96145.parentNode.insertBefore(sc_96145_source, s2_96145);
            }
        }
    }
</script>

<style></style>