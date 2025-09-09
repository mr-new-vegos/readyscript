{if $fitem->getTitle()}<label {$fitem->getTitleAttrString()}>{$fitem->getTitle()}
    {if $hint=$fitem->getHint()}<a class="help-icon m-l-5" title="{$hint}">?</a>{/if}</label><br>{/if}
{* Если есть префильтры *}
{foreach $fitem->getPrefilters() as $item}
    {$item->getView()}
{/foreach}
{* Конец: Если есть префильтры *}    
{include file=$fitem->tpl}