$(document).ready(function () {
    $.app = {
        'request': function (url, params, method, async = false,  data = null) {
            return $.ajax({url: url, data: params, method: method, async: async}).done((result) => {
                if (data === null) {
                    $.app.notify(result.title, result.statusNotify, 'Ответ сервера: ' + result.message)
                } else {
                    setTimeout(() => {
                        data.container.find(data.ajaxContent).removeClass('loader');
                        data.container.find(data.ajaxContent).html(result);
                    }, 500)
                }
            }).fail((result) => {
                if (data === null) {
                    $.app.notify('Ошибка', 'danger', 'Ответ сервера: ' + result.statusText);
                } else {
                    if (data.container.modal('hide')) {
                        $.app.notify('Ошибка', 'danger', 'Ответ сервера: ' + result.statusText);
                    }
                }
            });
        },
        'modal': {
            'ajax': (object, method = 'get', modalContainer = '#simple-modal', params = []) => {
                let ajaxContent = '.ajax-content';
                let container = $(modalContainer);

                if (typeof object === 'string') {
                    var url = object;
                } else if (typeof object === 'object') {
                    var url = object.action;
                }

                container.find(ajaxContent).find('*').empty();
                container.find(ajaxContent).addClass('loader');
                container.modal('show');

                $.app.request(url, params, method, true, {'ajaxContent': ajaxContent, 'container': container});
            },
        },
        'notify': (title, type, message) => {
            $.niftyNoty({
                title: title,
                type: type,
                message: message,
                container : 'floating',
                timer: 5000
            });
        },
        'transliteration': (str) => {
            var ru = {
                'а': 'a', 'б': 'b', 'в': 'v', 'г': 'g', 'д': 'd',
                'е': 'e', 'ё': 'e', 'ж': 'j', 'з': 'z', 'и': 'i',
                'к': 'k', 'л': 'l', 'м': 'm', 'н': 'n', 'о': 'o',
                'п': 'p', 'р': 'r', 'с': 's', 'т': 't', 'у': 'u',
                'ф': 'f', 'х': 'h', 'ц': 'c', 'ч': 'ch', 'ш': 'sh',
                'щ': 'shch', 'ы': 'y', 'э': 'e', 'ю': 'u', 'я': 'ya'
            }, n_str = [];

            str = str.replace(/[ъь]+/g, '').replace(/й/g, 'i');
            str = str.replace(/ /g,"_");

            for ( var i = 0; i < str.length; ++i ) {
                n_str.push(
                    ru[ str[i] ]
                    || ru[ str[i].toLowerCase() ] == undefined && str[i]
                    || ru[ str[i].toLowerCase() ].replace(/^(.)/, function ( match ) { return match.toUpperCase() })
                );
            }
            return n_str.join('').toLowerCase();
        }
    }
})