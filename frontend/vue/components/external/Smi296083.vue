<template>
    <div>
        <div class="smn_spy" data-name="smi2_id_unit_96083">
            <div id="unit_96083"><a href="http://smi2.ru/">Новости СМИ2</a></div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "Smi296083",
        props: {},
        methods: {},
        mounted() {
            let vm = this;
            let smi2_96083_source = document.createElement('script');
            smi2_96083_source.type = 'text/javascript';
            smi2_96083_source.async = true;
            smi2_96083_source.src = '//smi2.ru/data/js/96083.js';
            smi2_96083_source.charset = 'utf-8';
            let smi2_95803 = document.getElementsByTagName('script')[0];
            let el = document.querySelector('#unit_96083');
            if (el !== null && vm.$store.state.externalTeaserReady === false) {
                smi2_95803.parentNode.insertBefore(smi2_96083_source, smi2_95803);
            }
        }
    }
</script>

<style></style>