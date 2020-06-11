import axios from "axios";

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
            let target = this.getAncestor(event.target, "div", 'smn_spy');
            if (target !== null) {
                console.log(target.getAttribute('data-name'));
                return true;
                /*
                axios.post('/api/v1/' + 'stat', {
                    target: target
                });
                event.preventDefault();
                return false;
                 */
            }
        }
    }
};