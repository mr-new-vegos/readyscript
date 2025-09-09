<?php
/* Smarty version 4.3.1, created on 2025-09-04 11:52:52
  from '/var/www/html/templates/system/debug/mod_wrap.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.1',
  'unifunc' => 'content_68b95364c62cd3_60489069',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f56c3b2f7eb6ec83cdea47a3c3845815d30741c7' => 
    array (
      0 => '/var/www/html/templates/system/debug/mod_wrap.tpl',
      1 => 1756272026,
      2 => 'rs',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68b95364c62cd3_60489069 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/block.t.php','function'=>'smarty_block_t',),));
?>
<div class="module-wrapper <?php if ($_smarty_tpl->tpl_vars['show_constructor_controls']->value) {?>can-drag<?php }?>" <?php if ($_smarty_tpl->tpl_vars['show_constructor_controls']->value) {?>data-sort-url="<?php echo $_smarty_tpl->tpl_vars['router']->value->getAdminUrl('ajaxMoveBlock',array('block_id'=>$_smarty_tpl->tpl_vars['block_id']->value,'ajax'=>1),'templates-blockctrl');?>
"<?php }?> data-block-id="<?php echo $_smarty_tpl->tpl_vars['block_id']->value;?>
" data-sortn="<?php echo $_smarty_tpl->tpl_vars['sortn']->value;?>
" <?php echo $_smarty_tpl->tpl_vars['group']->value->getDebugAttributes();?>
>
    <?php if ($_smarty_tpl->tpl_vars['show_constructor_controls']->value) {?>
        <div id="drag-placeholder-top" class="drag-placeholder-top"></div>
        <div id="drag-placeholder-bottom" class="drag-placeholder-bottom"></div>
        <a href="<?php echo $_smarty_tpl->tpl_vars['router']->value->getAdminUrl('addModule',array('block_id'=>$_smarty_tpl->tpl_vars['block_id']->value,'position'=>'before'),'templates-blockctrl');?>
" data-crud-options='{ "dialogId": "blockListDialog", "beforeCallback": "addConstructorModuleSectionId", "blockId": "<?php echo $_smarty_tpl->tpl_vars['block_id']->value;?>
", "position": "before" }' title="<?php $_smarty_tpl->smarty->_cache['_tag_stack'][] = array('t', array());
$_block_repeat=true;
echo smarty_block_t(array(), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();?>Добавить блок перед этим<?php $_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);?>" class="module-add-block-to-position debug-add-to-position top crud-add"></a>
        <a href="<?php echo $_smarty_tpl->tpl_vars['router']->value->getAdminUrl('addModule',array('block_id'=>$_smarty_tpl->tpl_vars['block_id']->value,'position'=>'before'),'templates-blockctrl');?>
" data-crud-options='{ "dialogId": "blockListDialog", "beforeCallback": "addConstructorModuleSectionId", "blockId": "<?php echo $_smarty_tpl->tpl_vars['block_id']->value;?>
", "position": "after" }' title="<?php $_smarty_tpl->smarty->_cache['_tag_stack'][] = array('t', array());
$_block_repeat=true;
echo smarty_block_t(array(), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();?>Добавить блок после этого<?php $_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);?>" class="module-add-block-to-position debug-add-to-position bottom crud-add"></a>
        <span class="drag-all-block-handler"></span>
        <div class="drag-overflow">
    <?php }?>
        <?php if (!$_smarty_tpl->tpl_vars['is_main_content_block']->value) {?>
            <div class="module-tools debug-tools">
                <div class="dragblock">&nbsp;</div>
                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['group']->value->getTools(), 'tool');
$_smarty_tpl->tpl_vars['tool']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['tool']->value) {
$_smarty_tpl->tpl_vars['tool']->do_else = false;
?>
                    <?php echo $_smarty_tpl->tpl_vars['tool']->value->getView();?>

                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
            </div>
        <?php }?>
        <div class="module-content">
            <?php echo $_smarty_tpl->tpl_vars['result_html']->value;?>

        </div>
    <?php if ($_smarty_tpl->tpl_vars['show_constructor_controls']->value) {?>
        </div>
    <?php }?>
</div><?php }
}
