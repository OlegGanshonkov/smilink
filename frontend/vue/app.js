import "core-js/stable";
import "regenerator-runtime/runtime";
import Vue from 'vue';
import VueRouter from 'vue-router';
import App from './components/App.vue';
import Main from './components/Main.vue';
import News from './components/News.vue';
import FullNews from './components/FullNews.vue';
import Category from './components/Category.vue';
import store from './components/store';
import Search from "./components/Search";
import infiniteScroll from 'vue-infinite-scroll'

Vue.use(infiniteScroll);
Vue.use(VueRouter);

const routes = [
    {
        path: '/',
        component: Main
    },
    {
        path: '/news/:newsId',
        component: News,
        props: true
    },
    {
        path: '/fullnews/:newsId',
        component: FullNews,
        props: true
    },
    {
        path: '/category/:categoryId',
        component: Category,
        props: true
    },
    {
        path: '/search/',
        component: Search,
        props: true
    },
];
/*
const routes = [
    {
        path: '/',
        component: view('Main')
    },
    {
        path: '/news/:newsId',
        component: view('News'),
        props: true
    },
    {
        path: '/fullnews/:newsId',
        component: view('FullNews'),
        props: true
    },
    {
        path: '/category/:categoryId',
        component: view('Category'),
        props: true
    }
];
*/
/**
 * Asynchronously load view (Webpack Lazy loading compatible)
 * @param {string} name the filename (basename) of the view to load.
 */
function view(name) {
    return function(resolve) {
        require(['./components/' + name + '.vue'], resolve);
    }
};

const router = new VueRouter({
    mode: 'history',
    routes
});

new Vue({
    router,
    store,
    el: '#app',
    data: {
        yandexRtb01: null,
        exchange: null,
        currentDate: null
    },
    beforeMount: function() {
        this.currentDate = this.$el.getAttribute('data-currentDate');
        this.exchange = this.$el.getAttribute('data-exchange');
        this.yandexRtb01 = this.$el.getAttribute('data-yandexRtb01');
    },
    render: h => h(App)
});