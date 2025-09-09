/*
* Скрипт обеспечивает работу полей редактирования и мультиредактирования объектов.
* Здесь должны располагаться инициализации сложных форм(выбор даты и времени, и т.д.)
*
* @author ReadyScript lab.
*/
(function($) {

    $.contentReady(function()
    {
        //Для группового редактирования
        checkOn = function() {
            var tr = $(this).parents('tr:first');
            if (this.checked) tr.addClass('editthis'); else tr.removeClass('editthis');
        };

        $('.multiedit .doedit', this).each(checkOn);
        $('.multiedit .doedit', this).click(checkOn);

        //Инициализируем поля "дата-время"
        $('input[datetime]', this).each(function() {
            $(this).attr('autocomplete','off').datetime();
        });

        //Инициализируем поля "дата"
        $('input[date]', this).each(function() {
            $(this).attr('autocomplete','off').dateselector();
        });

        //Инициализируем переключение вида отображения табов
        $('.tab-view-switcher', this).each(function() {
            let id = $(this).data('objectId');
            let buttons = $('.tab-view-group [data-view]', this);
            let rsTabs = $(this).closest('.rs-tabs');

            buttons.click(function() {
                buttons.removeClass('active');
                $(this).addClass('active');

                $.cookie('tab_view_' + id, $(this).data('view'), {
                    expires:5000,
                    path:'/'
                });

                $(this).closest('.rs-tabs').attr('data-tab-view', $(this).data('view'));
                let tabNav = $('.tab-nav', rsTabs);

                if ($(this).data('view') == 'list') {
                    //Сообщаем всем вкладкам, что они открыты
                    $('> li > a', tabNav).trigger('shown.bs.tab');
                }

                if ($(this).data('view') == 'tabs') {
                    //Сообщаем всем вкладкам, что они закрыты
                    $('> li:not(.active) > a', tabNav).trigger('hidden.bs.tab');
                }
            });
        });
    });

})(jQuery);