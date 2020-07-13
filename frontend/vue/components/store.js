import Vue from 'vue';
import Vuex from 'vuex';

Vue.use(Vuex);

export default new Vuex.Store({
    state: {
        newsId: null,
        paramsQuery: null,
        newsType: 1, // 1 - news, 2 - full
        // spy
        iframeIsOverIFrame: false,
        iframeFirstBlur: false,
        iframeHasFocusAcquired: false,
        iframeEvent: null,
        iframeAllShadow: [],
        hideExternalTeaser: false,
    },
    mutations: {
        setNewsId(state, value) {
            state.newsId = parseInt(value.newsId);
        },
        setParamsQuery(state, value) {
            state.paramsQuery = value.paramsQuery;
        },
        setNewsType(state, value) {
            state.newsType = value.newsType;
        },
        setIsOverIFrame(state, value) {
            state.iframeIsOverIFrame = !!value;
        },
        setFirstBlur(state, value) {
            state.iframeFirstBlur = !!value;
        },
        setHideExternalTeaser(state, value) {
            state.hideExternalTeaser = value;
        },
        setHasFocusAcquired(state, value) {
            state.iframeHasFocusAcquired = !!value;
        },
        setIframeEvent(state, value) {
            state.iframeEvent = value;
        },
        setIframeAllShadow(state, element) {
            state.iframeAllShadow.push(element.element);
        },
    },

})