import "core-js/stable";
import "regenerator-runtime/runtime";
import Vue from 'vue';
import VueRouter from 'vue-router';
import App from './components/App.vue';
import VueMobileDetection from 'vue-mobile-detection'

Vue.use(VueMobileDetection)
Vue.use(VueRouter);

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
    el: '#app',
    data: {
        yandexRtb01: null
    },
    beforeMount: function() {
        this.yandexRtb01 = this.$el.getAttribute('data-yandexRtb01');
    },
    render: h => h(App)
});