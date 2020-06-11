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

    export default {
        name: "LayoutFooter",
        data() {
            return {
                news: []
            }
        },
        methods: {
            iframeTracker() {
                const state = {};

                (function (setup) {
                    if (typeof window.addEventListener !== 'undefined') {
                        window.addEventListener('load', setup, false);
                    } else if (typeof document.addEventListener !== 'undefined') {
                        document.addEventListener('load', setup, false);
                    } else if (typeof window.attachEvent !== 'undefined') {
                        window.attachEvent('onload', setup);
                    } else {
                        if (typeof window.onload === 'function') {
                            const oldonload = onload;
                            window.onload = function () {
                                oldonload();
                                setup();
                            };
                        } else {
                            window.onload = setup;
                        }
                    }
                })(function () {
                    state.isOverIFrame = false;
                    state.firstBlur = false;
                    state.hasFocusAcquired = false;

                    findIFramesAndBindListeners();

                    document.body.addEventListener('click', onClick);

                    if (typeof window.attachEvent !== 'undefined') {
                        top.attachEvent('onblur', function () {
                            state.firstBlur = true;
                            state.hasFocusAcquired = false;
                            onIFrameClick()
                        });
                        top.attachEvent('onfocus', function () {
                            state.hasFocusAcquired = true;
                            console.log('attachEvent.focus');
                        });
                    } else if (typeof window.addEventListener !== 'undefined') {
                        top.addEventListener('blur', function () {
                            state.firstBlur = true;
                            state.hasFocusAcquired = false;
                            onIFrameClick();
                        }, false);
                        top.addEventListener('focus', function () {
                            state.hasFocusAcquired = true;
                            console.log('addEventListener.focus');
                        });
                    }

                    setInterval(findIFramesAndBindListeners, 500);
                });

                function isFF() {
                    return navigator.userAgent.search(/firefox/i) !== -1;
                }

                function isActiveElementChanged() {
                    const prevActiveTag = document.activeElement.tagName.toUpperCase();
                    document.activeElement.blur();
                    const currActiveTag = document.activeElement.tagName.toUpperCase();
                    return !prevActiveTag.includes('BODY') && currActiveTag.includes('BODY');
                }

                function onMouseOut(event) {
                    if (!state.firstBlur && isFF() && isActiveElementChanged()) {
                        console.log('firefox first click');
                        onClick();
                    } else {
                        document.activeElement.blur();
                        top.focus();
                    }
                    state.isOverIFrame = false;
                    console.log(`onMouseOut`);
                }

                function onMouseOver(event) {
                    console.log(event);
                    console.log(event.target);
                    console.log(event.parent);
                    state.isOverIFrame = true;
                    console.log(`onMouseOver`);
                }

                function onIFrameClick() {
                    console.log(`onIFrameClick`);
                    if (state.isOverIFrame) {
                        onClick();
                    }
                }

                function onClick() {
                    console.log(`onClick`);
                }

                function findIFramesAndBindListeners() {
                    return Array.from(document.getElementsByTagName('iframe'))
                        .forEach(function (element) {
                            element.onmouseover = onMouseOver;
                            element.onmouseout = onMouseOut;
                        });
                }
            }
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

            // this.iframeTracker();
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