/**
 * Плагин инициализирует в административной панели работу Kanban доски
 *
 * @author ReadyScript lab.
 */
(function( $ ){

    $.fn.board = function( method ) {
        let defaults = {
                columns:'.crm-status-columns',
                columnItems: '.crm-column-items',
                columnItem: '.crm-column-item',
                columnClassPrefix: '.crm-column-items.status-id-',
                ajaxPaginator: '.ajaxPaginator',

                searchLine: '.search-line',
                searchLineField: '.search-line__field',
                searchLineButtonSearch: '.search-line__button-search',
                searchLineButtonClear: '.search-line__button-clear'
            },
            args = arguments;

        return this.each(function() {
            let $this = $(this),
                data = $this.data('board');
            let lastDragRect = null;

            let methods = {
                init: function(initoptions) {
                    if (data) return;
                    data = {}; $this.data('board', data);
                    data.opt = $.extend({}, defaults, initoptions);
                    data.opt.searchUrl = $(data.opt.searchLine).data('urlSearch');
                    data.opt.canClear = !!$(data.opt.searchLine).data('term');
                    data.opt.sortType = $this.data('sortType');

                    init();
                    $(data.opt.searchLineField).on('keydown', function (e) {
                        if (e.keyCode === 13 && e.target.nodeName === 'INPUT') {
                            e.preventDefault();
                            search();
                        }

                    });
                    $(data.opt.searchLineField).on('input', function (e) {
                        if (e.target.value.length || data.opt.canClear) {
                            $(data.opt.searchLineButtonClear).removeClass('hidden');
                        }else {
                            $(data.opt.searchLineButtonClear).addClass('hidden');
                        }
                    });
                    $(data.opt.searchLineButtonSearch).on('click', function (e) {
                        search();
                    });
                    $(data.opt.searchLineButtonClear).on('click', function (e) {
                        $(data.opt.searchLineField).val('');
                        search(true);
                    });
                    $this.on('click', '.crm-column-item-title .crud-edit.u-link', function() {
                        $(this).closest('.crm-column-item').find('.view-element').removeClass('is-new');
                    });
                    $this.on('click', '.crm-status-head__button-read-all', event => {
                        markAllViewed(event);
                    });

                    $("#switch-archive").on("change", function() {
                        $updatable = $('.updatable');
                        $.rs.updatable.updateTarget($updatable, $updatable.attr('data-url'), {show_archived: this.checked ? 1 : 0});
                    });
                    $("#switch-finish-all").on("change", function() {
                        $updatable = $('.updatable');
                        $.rs.updatable.updateTarget($updatable, $updatable.attr('data-url'), {show_completing: this.checked ? 1 : 0});
                    });

                    $(document).on('click', '.dropdown-menu .filter-option', function(e) {
                        e.stopPropagation();
                    });
                }
            };

            let init = function() {

                let allColumns = $(data.opt.columnItems);
                let columns = $(data.opt.columns);
                $(data.opt.columnItems).each(function(i) {

                    let columnClasses = [];
                    allColumns.not(this).each(function() {
                        columnClasses.push(data.opt.columnClassPrefix + $(this).data('statusId'));
                    });

                    let dragStartStatusId = null;

                    $(this).sortable({
                        tolerance: 'pointer',
                        connectWith: columnClasses,
                        cursor: 'move',
                        placeholder: "sortable-placeholder",
                        items : data.opt.columnItem,
                        forcePlaceholderSize: true,
                        receive: function(e, ui) {
                            //Переносим пагинатор в конец списка
                            let paginator = ui.item.prev(data.opt.ajaxPaginator);
                            if (paginator.length) {
                                paginator.insertAfter(ui.item);
                            }
                        },
                        start: function(e, ui) {
                            if (data.opt.sortType === 'date_of_update DESC') {
                                dragStartStatusId = ui.item.closest('[data-status-id]').data('statusId');
                            }

                            const $archiveZone = $("#crm-archive-dropzone .crm-dropzone__item[data-drop-action='archive']");

                            $archiveZone.show().text(ui.item.attr('data-is-hidden') == 1 ? "Удалить из скрытых" : "Скрыть");
                            $("#crm-archive-dropzone").removeClass("hidden");
                            updateLastDragRect(ui);
                        },

                        sort: function(e, ui) {
                            updateLastDragRect(ui);
                            const zones = getDropZones();

                            let bestZone = null;
                            let bestArea = 0;

                            zones.each(function () {
                                const $zone = $(this);
                                const area = getIntersectionArea(lastDragRect, $zone);
                                if (area > bestArea) {
                                    bestArea = area;
                                    bestZone = $zone;
                                }
                            });

                            if (bestZone) {
                                zones.removeClass('drag-over');
                                bestZone.addClass('drag-over');
                                ui.placeholder.css('display', 'none');
                            } else {
                                zones.removeClass('drag-over');
                                ui.placeholder.css('display', '');
                            }
                        },

                        update: function(e, ui) {
                            if (data.opt.sortType === 'date_of_update DESC') {
                                let newStatusId = ui.item.closest('[data-status-id]').data('statusId');
                                if (dragStartStatusId === newStatusId) {
                                    $(this).sortable('cancel');
                                }
                            }
                        },
                        stop: function(e, ui) {
                            const zones = getDropZones();

                            let targetZone = null;
                            let bestArea = 0;

                            zones.each(function () {
                                const $zone = $(this);
                                const area = getIntersectionArea(lastDragRect, $zone);
                                if (area > bestArea) {
                                    bestArea = area;
                                    targetZone = $zone;
                                }
                            });

                            if (targetZone) {
                                $(this).sortable('cancel');

                                const requestUrl = targetZone.data('requestUrl');
                                const action = targetZone.data('dropAction');
                                const entityId = ui.item.data('id');
                                const statusId = targetZone.data('statusId');

                                const showArchived = columns.data('show-archived');
                                const showFinished = columns.data('show-finished');

                                const requestData = {
                                    entity_id: entityId,
                                    type: 'crm-task'
                                };

                                if (action === 'archive') {
                                    const isHidden = ui.item.attr('data-is-hidden') == 1;
                                    requestData.is_hidden = isHidden ? 0 : 1;
                                }else if (action  === 'change_status') {
                                    requestData.new_status_id = statusId;
                                }else if (action === 'delete') {
                                    if (!confirm('Вы действительно хотите удалить задачу?')) {
                                        $("#crm-archive-dropzone").addClass("hidden");
                                        return;
                                    }
                                }

                                $.ajaxQuery({
                                    url: requestUrl,
                                    data: requestData,
                                    success: function(response) {
                                        if (response.success) {
                                            if (action === 'archive') {
                                                const newArchived = requestData.is_hidden;
                                                ui.item.attr('data-is-hidden', newArchived);
                                                const $icons = ui.item.find('.crm-column-item-icons');

                                                if (newArchived === 1) {
                                                    let $iconBlock = $icons;
                                                    if ($iconBlock.length === 0) {
                                                        $iconBlock = $('<div class="crm-column-item-icons m-t-10"></div>');
                                                        ui.item.find('.crm-column-item-title').after($iconBlock);
                                                    }
                                                    if ($iconBlock.find('.zmdi-archive').length === 0) {
                                                        $iconBlock.append(
                                                            '<i class="zmdi zmdi-hc-lg zmdi-archive" title="Задача скрыта"></i>'
                                                        );
                                                    }

                                                    if (!showArchived) {
                                                        ui.item.remove();
                                                    }
                                                } else {
                                                    $icons.find('.zmdi-archive').remove();
                                                    if ($icons.find('i').length === 0) $icons.remove();
                                                }
                                            } else if (action === 'change_status') {
                                                if (!showFinished) {
                                                    ui.item.remove();
                                                }
                                            }else if (action === 'delete') {
                                                ui.item.remove();
                                            }
                                        }
                                    }
                                });

                                $("#crm-archive-dropzone").addClass("hidden");
                            }else {
                                //Фиксируем новую позицию
                                let direction, toElement;
                                let fromElement = ui.item.data('id');

                                const currentStatusId = $(e.target).closest('[data-status-id]').data('statusId');
                                let statusId = ui.item.closest('[data-status-id]').data('statusId');

                                // Если включена сортировка по дате обновления и перемещаем между колонками — ставим на первую позицию
                                if (data.opt.sortType === 'date_of_update DESC' && currentStatusId !== statusId) {
                                    let columnContainer = ui.item.closest('[data-status-id]');
                                    ui.item.prependTo(columnContainer);
                                }

                                let prev = ui.item.prev(data.opt.columnItem);
                                let next = ui.item.next(data.opt.columnItem);
                                if (prev.length>0) {
                                    direction = 'down';
                                    toElement = prev.data('id');
                                }
                                else if (next.length>0) {
                                    direction = 'up';
                                    toElement = next.data('id');
                                }
                                $.ajaxQuery({
                                    url:columns.data('sortUrl'),
                                    data: {
                                        from: fromElement,
                                        to: toElement,
                                        direction: direction,
                                        status_id: statusId
                                    },
                                    success: function(response) {
                                        if (response.success) {
                                            ui.item.find('.view-element').removeClass('is-new')
                                        }
                                    }
                                });
                            }
                            $("#crm-archive-dropzone").addClass("hidden");
                            lastDragRect = null;
                        }
                    });

                });

                columns.disableSelection();
            };

            let search = function(clear = false) {
                if (clear || $(data.opt.searchLineField).val()) {
                    $.ajaxQuery({
                        url: data.opt.searchUrl,
                        data: {term: $(data.opt.searchLineField).val()},
                        success: function(response) {
                            $('.updatable').html(response.html).trigger('new-content');
                        }
                    });
                }
            };

            let markAllViewed = function (event) {
                if (confirm(lang.t('Прочитать все в данном статусе?'))) {
                    const url = $(event.target).closest('.crm-status-head__button-read-all').data('urlMarkAllViewed');
                    $.ajaxQuery({
                        url,
                        success: function(response) {
                            if (response.success) {
                                const column = $(event.target).closest('.crm-status-column');
                                const items = column.find('.crm-column-item');

                                if (items.length) {
                                    items.each(function() {
                                        $(this).find('.view-element').removeClass('is-new');
                                    });
                                }
                            }
                        }
                    });
                }
            };

            let getDropZones = function () {
                return $("#crm-archive-dropzone .crm-dropzone__item");
            };

            let updateLastDragRect = function (ui) {
                let $el = ui.helper || ui.item;
                lastDragRect = {
                    top: $el.offset().top,
                    left: $el.offset().left,
                    width: $el.outerWidth(),
                    height: $el.outerHeight()
                };
            };

            let getIntersectionArea = function (rect, zone) {
                let zoneOffset = zone.offset();
                let zoneRect = {
                    top: zoneOffset.top,
                    left: zoneOffset.left,
                    width: zone.outerWidth(),
                    height: zone.outerHeight()
                };

                let x_overlap = Math.max(0, Math.min(rect.left + rect.width, zoneRect.left + zoneRect.width) - Math.max(rect.left, zoneRect.left));
                let y_overlap = Math.max(0, Math.min(rect.top + rect.height, zoneRect.top + zoneRect.height) - Math.max(rect.top, zoneRect.top));

                return x_overlap * y_overlap;
            };

            if ( methods[method] ) {
                methods[ method ].apply( this, Array.prototype.slice.call( args, 1 ));
            } else if ( typeof method === 'object' || ! method ) {
                return methods.init.apply( this, args );
            }
        });
    };

})( jQuery );