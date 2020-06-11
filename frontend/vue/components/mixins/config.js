
export const config = {
    methods: {
        urlDecode(str) {
            return decodeURIComponent((str + '').replace(/\+/g, '%20'));
        },
    }
};