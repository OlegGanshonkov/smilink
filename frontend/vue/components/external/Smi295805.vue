<template>
    <div>
        <div class="smn_spy" data-name="smi2_id_unit_95805">
            <div id="unit_95805"><a href="http://smi2.ru/">Новости СМИ2</a></div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "Smi295805",
        props: {},
        methods: {},
        mounted() {
            let vm = this;
            let smi2_95805_source = document.createElement('script');
            smi2_95805_source.type = 'text/javascript';
            smi2_95805_source.async = true;
            smi2_95805_source.src = '//smi2.ru/data/js/95805.js';
            smi2_95805_source.charset = 'utf-8';
            let smi2_95805 = document.getElementsByTagName('script')[0];
            let el = document.querySelector('#unit_95805');
            if (el !== null && vm.$store.state.externalTeaserReady === false) {
                smi2_95805.parentNode.insertBefore(smi2_95805_source, smi2_95805);
            }
        }
    }
</script>

<style></style>