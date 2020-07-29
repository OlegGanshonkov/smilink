<template>
    <div class="searchModal">
        <input v-model="search" placeholder="Поиск по новостям"/>
        <button @click="searchNews">Найти</button>
        <hr />
    </div>
</template>

<script>

    export default {
        name: "SearchModal",
        data() {
            return {
                search: ''
            }
        },
        methods: {
            searchNews () {
                const vm = this;
                if (vm.search !== '') {
                    let routeData = vm.$router.resolve({
                        path: '/search?search=' + vm.search,
                        query: vm.$route.query,
                    });
                    window.open(routeData.href);
                    //this.modalHide();
                }
            },
        },
        mounted() {
        }
    }
</script>

<style scoped>
    .searchModal{
        padding: 30px 20px 15px 20px;
    }
    .searchModal input {
        margin-right: 40px;
        border: 0px;
        font-size: 24px;
        outline: 0;
    }
    .searchModal button{
        position: relative;
        margin-top: -3px;
        float: right;
        padding: 10px;
        border: none;
        border-radius: 0;
        background: 0 0;
        outline: 0;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        cursor: pointer;
        z-index: 2;
        height: 100%;
        width: 130px;
        margin-left: 20px;
        background: #FF0000;
        font-size: 14px;
        border-radius: 3px;
        color: #fff;
    }
</style>