{addcss file="%crm%/board.css?v=2"}
{addjs file="%crm%/jquery.rs.ajaxpagination.js"}
{addjs file="%crm%/jquery.rs.board.js?v=5"}

<div class="crm-viewport">
    <div class="crm-filter-line">
        <div class="dropdown-filters">
            <div class="dropdown">
                <a id="task-filter-switcher" data-toggle="dropdown" class="widget-dropdown-handle">{$objects_types[$current_object_type]->getTitle()} <i class="zmdi zmdi-chevron-down"></i></a>
                <ul class="dropdown-menu" aria-labelledby="task-filter-switcher">
                    {foreach $objects_types as $key => $object}
                        <li{if $current_object_type == $key} class="act"{/if}>
                            <a href="{urlmake type=$key filter=null}" class="call-update">{$object->getTitle()}</a>
                        </li>
                    {/foreach}
                </ul>
            </div>

            {foreach $filters as $key => $filter}
                <div class="dropdown">
                    <a id="task-filter-switcher" data-toggle="dropdown" class="widget-dropdown-handle">{$filters[$key][$current_filter[$key]]} <i class="zmdi zmdi-chevron-down"></i></a>
                    <ul class="dropdown-menu" aria-labelledby="task-filter-switcher">
                        {foreach $filter as $value => $title}
                            <li{if $current_filter[$key] == $value} class="act"{/if}>
                                {$new_filter=$current_filter}
                                {$new_filter[$key]=$value}
                                <a href="{urlmake filter=$new_filter}" class="call-update">{$title}</a>
                            </li>
                        {/foreach}
                    </ul>
                </div>
            {/foreach}
        </div>

        {if $current_object_type == 'crm-task'}
            <div class="dropdown dropdown-switcher">
                <a data-toggle="dropdown" class="widget-dropdown-handle">
                    Параметры отображения
                    <i class="zmdi zmdi-chevron-down"></i>
                </a>
                <ul class="dropdown-menu">
                    <li>
                        <label class="filter-option">
                            <span>Показать скрытые задачи</span>
                            <span class="switcher">
                            <input id="switch-archive" type="checkbox" {if $show_archived}checked{/if}>
                            <span class="switcher-slider"></span>
                        </span>
                        </label>
                    </li>
                    {if $config.hide_complete_statuses}
                        <li>
                            <label class="filter-option">
                                <span>Показать завершающие статусы</span>
                                <span class="switcher">
                            <input id="switch-finish-all" type="checkbox" {if $show_completing}checked{/if}>
                            <span class="switcher-slider"></span>
                        </span>
                            </label>
                        </li>
                    {/if}
                </ul>
            </div>
        {/if}

        {if $current_object_type == 'crm-task'}
            <div class="search-line" data-url-search="{urlmake}" data-term="{$term}">
                <input type="text" class="search-line__field" placeholder="{t}Поиск по задачам{/t}" name="term" value="{$term}" autocomplete="off">
                <button class="search-line__button-clear {if !$term}hidden{/if}">
                    <i class='zmdi zmdi-hc-lg zmdi-close'></i>
                </button>
                <button class="search-line__button-search">
                    <i class='zmdi zmdi-hc-lg zmdi-search'></i>
                </button>
            </div>
        {/if}
    </div>
    <div class="crm-sort-line">
        <div class="dropdown sort-switcher">
            <a id="task-filter-switcher" data-toggle="dropdown" class="widget-dropdown-handle">{$sort_types[$current_sort_type]} <i class="zmdi zmdi-chevron-down"></i></a>
            <ul class="dropdown-menu" aria-labelledby="task-filter-switcher">
                {foreach $sort_types as $key => $title}
                    <li{if $current_sort_type == $key} class="act"{/if}>
                        <a href="{urlmake sort_type=$key filter=null}" class="call-update">{$title}</a>
                    </li>
                {/foreach}
            </ul>
        </div>
    </div>
</div>

<div class="table-mobile-wrapper no-bottom-border">
    <div class="viewport">
        <div
            class="crm-status-columns"
            id="crm-board"
            data-sort-type="{$current_sort_type}"
            data-show-finished="{$show_finished}"
            data-show-archived="{$show_archived}"
            data-sort-url="{adminUrl do="ajaxSortElement" type=$current_object_type}"
        >
        {foreach $statuses as $status}
            <div class="crm-status-column" data-status-id="{$status.id}">
                <div class="crm-status-head d-flex flex-between bg-white w-100" style="border-color: {$status.color}">
                    <div class="crm-column-title">
                        {$status.title}
                    </div>

                    <button class="crm-status-head__button-read-all" data-url-mark-all-viewed="{$router->getAdminUrl('', ['status_id'=>{$status.id}, 'do' => 'AjaxMarkAllRead'], 'crm-boardctrl')}">
                        <i class="zmdi zmdi-check-all" title="Прочитать все"></i>
                    </button>
                </div>

                {foreach $items_html[$status.id] as $item_html}
                    {$item_html}
                {/foreach}
            </div>
        {/foreach}
        </div>
    </div>

    {if $current_object_type == 'crm-task'}
        <div id="crm-archive-dropzone" class="crm-dropzone hidden">
            <div
                    class="crm-dropzone__item"
                    data-drop-action="archive"
                    data-request-url="{$router->getAdminUrl('ajaxArchiveTask', [], 'crm-boardctrl')}"
            >Скрыть</div>

            {foreach $drop_statuses as $status}
                <div
                        class="crm-dropzone__item"
                        data-drop-action="change_status"
                        data-status-id="{$status.id}"
                        data-request-url="{$router->getAdminUrl('ajaxChangeTaskStatus', [], 'crm-boardctrl')}"
                        style="background: {$status.color}33"
                >
                    {$status.title}
                </div>
            {/foreach}

            <div
                    class="crm-dropzone__item"
                    data-drop-action="delete"
                    data-request-url="{$router->getAdminUrl('ajaxDeleteTask', [], 'crm-boardctrl')}"
                    style="background: #ffabab"
            >Удалить</div>
        </div>
    {/if}
</div>

<script>
    $.allReady(function() {
        $('#crm-board').board();
        $('.ajaxPaginator', this).ajaxPagination();
    });
</script>