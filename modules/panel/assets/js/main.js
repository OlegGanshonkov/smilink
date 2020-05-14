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
        }
    }
})