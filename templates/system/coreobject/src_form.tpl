{* Шаблон, для генерации шаблона ORM объекта *}
<div class="formbox" {$elem->getClassParameter('formbox_attr_line')}>
    {$groups = $prop->getGroups(false, $switch)}
    {if count($groups)>1}
    {* Форма с вкладками *}
    {literal}{$tab_view = $smarty.cookies["tab_view_{$elem->getShortAlias()}"]}{/literal}
    <div class="rs-tabs" {if $elem->getLocalParameter('show_tab_view_switcher')}{literal}data-tab-view="{if $tab_view == 'list'}{$tab_view}{/if}"{/literal}{/if} role="tabpanel">
        <ul class="tab-nav" role="tablist">
            {if $elem->getLocalParameter('show_tab_view_switcher')}
                <li class="tab-view-switcher" data-object-id="{$elem->getLocalParameter('tab_view_switcher_id')|default:$elem->getShortAlias()}">
                    <div class="btn-group tab-view-group" role="group">
                        <button type="button" tabindex="-1" class="btn btn-default btn-alt {literal}{if $tab_view != 'list'}active{/if}{/literal}" data-view="tabs" title="{t}Вкладки{/t}">
                            <img src="{$Setup.IMG_PATH}/adminstyle/flatadmin/view-as-tree-table.svg" alt="">
                        </button>
                        <button type="button" tabindex="-1" class="btn btn-default btn-alt {literal}{if $tab_view == 'list'}active{/if}{/literal}" data-view="list" title="{t}Список{/t}">
                            <img src="{$Setup.IMG_PATH}/adminstyle/flatadmin/view-as-table.svg" alt="">
                        </button>
                    </div>
                </li>
            {/if}
        {foreach $groups as $i => $item}
            <li class="{if $item@first} active{/if}"><a data-target="#{$elem->getShortAlias()}-tab{$i}" data-toggle="tab" role="tab">{literal}{$elem->getPropertyIterator()->getGroupName({/literal}{$i})}</a></li>
        {/foreach}
        </ul>
        <form method="POST" action="{literal}{urlmake}{/literal}" enctype="multipart/form-data" class="tab-content crud-form">
            <input type="submit" value="" style="display:none"/>
            {foreach $groups as $i => $data}
            <div class="tab-pane{if $data@first} active{/if}" id="{$elem->getShortAlias()}-tab{$i}" role="tabpanel">
                {if $elem->getLocalParameter('show_tab_view_switcher')}
                    <div class="tab-pane-title">
                        {literal}{$elem->getPropertyIterator()->getGroupName({/literal}{$i})}
                    </div>
                {/if}
                {if count($data.items)}
                    <div class="tab-pane-list-wrapper">
                        {$issetUserTemplate=false}
                        {foreach $data.items as $name => $item}
                            {if $item|is_a:'RS\Orm\Type\UserTemplate'}
                                {literal}{include file=$elem.__{/literal}{$name}{literal}->getRenderTemplate() field=$elem.__{/literal}{$name}}
                                {$issetUserTemplate=true}
                            {/if}
                            {if $item->isHidden()}
                                {literal}{include file=$elem.__{/literal}{$name}{literal}->getRenderTemplate() field=$elem.__{/literal}{$name}}
                            {/if}
                        {/foreach}
                        {if !$issetUserTemplate}
                            <table class="otable">
                                {foreach $data.items as $name => $item}
                                    {if !$item->isHidden()}
                                    {literal}
                                    <tr>
                                        <td class="otitle">{$elem.__{/literal}{$name}{literal}->getTitle()}&nbsp;&nbsp;{if $elem.__{/literal}{$name}{literal}->getHint() != ''}<a class="help-icon" data-placement="right" title="{$elem.__{/literal}{$name}{literal}->getHint()|escape}">?</a>{/if}
                                        </td>
                                        <td>{include file=$elem.__{/literal}{$name}{literal}->getRenderTemplate() field=$elem.__{/literal}{$name}{literal}}</td>
                                    </tr>
                                    {/literal}
                                    {/if}
                                {/foreach}
                            </table>
                        {/if}
                    </div>
                {/if}
            </div>
            {/foreach}
        </form>
    </div>
    {else}
        {* Простая форма, без вкладок*}
        <form method="POST" action="{literal}{urlmake}{/literal}" enctype="multipart/form-data" class="crud-form">
            <input type="submit" value="" style="display:none">
            <div class="notabs">
                {foreach $groups as $i => $data}
                    {foreach $data.items as $name=>$item}
                        {if $item|is_a:'RS\Orm\Type\UserTemplate'}
                            {literal}{include file=$elem.__{/literal}{$name}{literal}->getRenderTemplate() field=$elem.__{/literal}{$name}}
                            {$issetUserTemplate=true}
                        {/if}
                        {if $item->isHidden()}
                            {literal}{include file=$elem.__{/literal}{$name}{literal}->getRenderTemplate() field=$elem.__{/literal}{$name}}
                        {/if}                        
                    {/foreach}
                {/foreach}
                
                {if !$issetUserTemplate}
                    <table class="otable">
                        {foreach $groups as $i => $data}
                            {foreach $data.items as $name => $item}
                                {if !$item->isHidden()}
                                {literal}
                                <tr>
                                    <td class="otitle">{$elem.__{/literal}{$name}{literal}->getTitle()}&nbsp;&nbsp;{if $elem.__{/literal}{$name}{literal}->getHint() != ''}<a class="help-icon" title="{$elem.__{/literal}{$name}{literal}->getHint()|escape}">?</a>{/if}
                                    </td>
                                    <td>{include file=$elem.__{/literal}{$name}{literal}->getRenderTemplate() field=$elem.__{/literal}{$name}{literal}}</td>
                                </tr>{/literal}
                                {/if}
                            {/foreach}
                        {/foreach}
                    </table>
                {/if}
            </div>
        </form>
    {/if}
</div>