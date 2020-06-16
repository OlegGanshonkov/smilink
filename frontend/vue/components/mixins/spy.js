import axios from "axios";
import _ from 'lodash';

export const spy = {
    methods: {
        getAncestor(node, tagName, className) {
            tagName = tagName.toUpperCase();
            while (node) {
                if (node.nodeType === 1 && node.nodeName === tagName && node.className === className) {
                    return node;
                }
                node = node.parentNode;
            }
            return null;
        },
        spyOnClicks(event) {
            let vm = this;

            if (event && event.target) {
                let target = this.getAncestor(event.target, "div", 'smn_spy');
                if (target !== null) {
                    console.log(target.getAttribute('data-name'));
                    // event.preventDefault();
                    // return false;
                    let targetName = target.getAttribute('data-name');

                    axios.post('/api/v1/' + 'stat/target', {
                        id: vm.$store.state.newsId,
                        params: vm.$route.query,
                        target: targetName,
                        newsType: vm.$store.state.newsType,
                    });
                }
            }
            return true;
        },
        spyIframeSetup() {
            let vm = this;

            vm.findIFramesAndBindListeners();
            //document.body.addEventListener('click', vm.onClick);

            if (typeof window.attachEvent !== 'undefined') {
                top.attachEvent('onblur', function () {
                    vm.$store.commit('setFirstBlur', {state: true});
                    vm.$store.commit('setHasFocusAcquired', {state: false});
                    vm.onIFrameClick();
                });
                top.attachEvent('onfocus', function () {
                    vm.$store.commit('setHasFocusAcquired', {state: true});
                });
            } else if (typeof window.addEventListener !== 'undefined') {
                top.addEventListener('blur', function () {
                    vm.$store.commit('setFirstBlur', {state: true});
                    vm.$store.commit('setHasFocusAcquired', {state: false});
                    vm.onIFrameClick();
                }, false);
                top.addEventListener('focus', function () {
                    vm.$store.commit('setHasFocusAcquired', {state: true});
                });
            }
            setInterval(vm.findIFramesAndBindListeners, 3000);
        },
        isFF() {
            let inBrowser = typeof window !== 'undefined';
            let UA = inBrowser && window.navigator.userAgent.toLowerCase();
            return UA && UA.match(/firefox\/(\d+)/);
        },
        onMouseOut() {
            let vm = this;

            if (!vm.$store.state.iframeFirstBlur && vm.isFF() && vm.isActiveElementChanged()) {
                vm.onClick();
            } else {
                document.activeElement.blur();
                top.focus();
            }

            vm.$store.commit('setIsOverIFrame', false);
            vm.$store.commit('setIframeEvent', {event: null});
        },
        onMouseOver(event) {
            let vm = this;

            vm.$store.commit('setIsOverIFrame', {state: true});
            vm.$store.commit('setIframeEvent', {event: event});
        },
        isActiveElementChanged() {
            let vm = this;

            const prevActiveTag = document.activeElement.tagName.toUpperCase();
            document.activeElement.blur();
            const currActiveTag = document.activeElement.tagName.toUpperCase();
            return !prevActiveTag.includes('BODY') && currActiveTag.includes('BODY');
        },
        onIFrameClick() {
            let vm = this;

            if (vm.$store.state.iframeIsOverIFrame) {
                vm.onClick();
            }
        },
        onClick(event) {
            let vm = this;

            let myEvent = vm.$store.state.iframeEvent && vm.$store.state.iframeEvent.event ?
                vm.$store.state.iframeEvent.event : event;
            vm.spyOnClicks(myEvent);
        },
        findIFramesAndBindListeners() {
            let vm = this;

            vm.findAllShadow(document.querySelectorAll('*'));

            Array.from(document.getElementsByTagName('iframe'))
                .forEach(function (element) {
                    element.onmouseover = vm.onMouseOver;
                    element.onmouseout = vm.onMouseOut;
                });
            Array.from(document.querySelectorAll('.smn_spy'))
                .forEach(function (element) {
                    element.onmouseover = vm.onMouseOver;
                    element.onmouseout = vm.onMouseOut;
                });
        },
        findAllShadow(nodes) {
            let vm = this;

            for (let i = 0, el; el = nodes[i]; ++i) {
                if (el.shadowRoot) {
                    let z = _.includes(vm.$store.state.iframeAllShadow, el.className);
                    if (!z) {
                        vm.$store.commit('setIframeAllShadow', {element: el});
                        el.onmouseover = vm.onMouseOver;
                        el.onmouseout = vm.onMouseOut;
                    }

                }
            }
        },

    }
};