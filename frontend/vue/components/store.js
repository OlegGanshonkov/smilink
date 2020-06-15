import Vue from 'vue';
import Vuex from 'vuex';

Vue.use(Vuex);

export default new Vuex.Store({
    state: {
        iframeIsOverIFrame: false,
        iframeFirstBlur: false,
        iframeHasFocusAcquired: false,
        iframeEvent: null,
        iframeAllShadow: [],
    },
    mutations: {
        setIsOverIFrame(state, value) {
            state.iframeIsOverIFrame = !!value;
        },
        setFirstBlur(state, value) {
            state.iframeFirstBlur = !!value;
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