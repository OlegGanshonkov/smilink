import Vue from 'vue';
import Vuex from 'vuex';

Vue.use(Vuex);

export default new Vuex.Store({
    state: {
        newsId: null,
        paramsQuery: null,
        newsType: 4, // 1 - news, 2 - full, 4 - news_out, 5 - full_news_out
        // spy
        iframeIsOverIFrame: false,
        iframeFirstBlur: false,
        iframeHasFocusAcquired: false,
        iframeEvent: null,
        iframeAllShadow: [],
        hideExternalTeaser: false,
        externalTeaserReady: false,
        teasersInView: [],
        hideExt: ['smi2', 'mirtesen', 'main'],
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
        setExternalTeaserReady(state, value) {
            state.externalTeaserReady = !!value;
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
        setTeasersInView(state, value) {
            let arr = state.teasersInView;
            arr.push(value.value);
            state.teasersInView = arr;
        },
        clearTeasersInView(state){
            state.teasersInView = [];
        }
    },

})