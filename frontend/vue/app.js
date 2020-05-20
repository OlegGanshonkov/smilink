import "core-js/stable";
import "regenerator-runtime/runtime";
import Vue from 'vue';
import VueRouter from 'vue-router';
import BootstrapVue from 'bootstrap-vue'
import 'bootstrap/dist/css/bootstrap.css'
import 'bootstrap-vue/dist/bootstrap-vue.css'
import App from './components/App.vue';
// import store from './components/store';

Vue.use(VueRouter);
Vue.use(BootstrapVue);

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
    // store,
    el: '#app',
    render: h => h(App)
});