<template>
    <div>
        <div class="footer">
            <div>Сетевое издание smn24.com</div>
            <div>Размещение рекламы: <a href="mailto:smn24com@gmail.com">smn24com@gmail.com</a></div>
            <div>Обратная связь: <a href="mailto:smn24com@gmail.com">smn24com@gmail.com</a></div>
            <div>© SMN24.COM 2020</div>
        </div>
    </div>
</template>

<script>

    export default {
        name: "LayoutFooter",
        data() {
            return {
                news: []
            }
        },
        methods: {},
        mounted() {
        }
    }
</script>

<style scoped>
    .footer {
        text-align: center;
    }

    .footer a {
        color: rgb(153, 153, 153) !important;
    }
</style>