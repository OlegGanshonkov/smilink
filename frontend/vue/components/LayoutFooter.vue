<template>
    <div>
        <div class="footer">
            <div>Сетевое издание smn24.com</div>
            <div>Размещение рекламы: <a href="mailto:smn24com@gmail.com">smn24com@gmail.com</a></div>
            <div>Обратная связь: <a href="mailto:smn24com@gmail.com">smn24com@gmail.com</a></div>
            <div>© SMN24.COM 2020</div>
            <div style="padding-top:10px;">
                <a href="//www.liveinternet.ru/click"
                   target="_blank"><img id="licnt6D44" width="88" height="31" style="border:0"
                                        title="LiveInternet: показано число просмотров за 24 часа, посетителей за 24 часа и за сегодня"
                                        src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAEALAAAAAABAAEAAAIBTAA7"
                                        alt=""/></a>
            </div>
        </div>
    </div>
</template>

<script>
    import {spy} from './mixins/spy';
    import {config} from './mixins/config';

    export default {
        name: "LayoutFooter",
        mixins: [spy, config],
        data() {
            return {
                news: []
            }
        },
        methods: {
        },
        mounted() {
            let licnt6D44 = document.getElementById('licnt6D44');
            let licnt6D44Source = document.createElement('script');
            licnt6D44Source.innerHTML = '(function (d, s) {\n' +
                '                d.getElementById("licnt6D44").src =\n' +
                '                    "//counter.yadro.ru/hit?t12.6;r" + escape(d.referrer) +\n' +
                '                    ((typeof (s) == "undefined") ? "" : ";s" + s.width + "*" + s.height + "*" +\n' +
                '                        (s.colorDepth ? s.colorDepth : s.pixelDepth)) + ";u" + escape(d.URL) +\n' +
                '                    ";h" + escape(d.title.substring(0, 150)) + ";" + Math.random()\n' +
                '            })\n' +
                '            (document, screen)';
            licnt6D44.after(licnt6D44Source);

            this.spyIframeSetup();
        }
    }
</script>

<style scoped>
    .footer {
        text-align: center;
    }

    .footer a {
        color: rgb(153, 153, 153) !important;
    }
</style>