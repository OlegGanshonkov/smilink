export const config = {
    methods: {
        urlDecode(str) {
            return decodeURIComponent((str + '').replace(/\+/g, '%20'));
        },
        myFilerQuery(newQuery){
            _.unset(newQuery, ['blockType']);
            _.unset(newQuery, ['offset']);
            _.unset(newQuery, ['limit']);
            _.unset(newQuery, ['infinityLimit']);
            _.unset(newQuery, ['infinityOffset']);

            return newQuery;
        }
    }
};