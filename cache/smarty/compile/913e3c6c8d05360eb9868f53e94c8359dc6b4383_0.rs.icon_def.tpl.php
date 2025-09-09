<?php
/* Smarty version 4.3.1, created on 2025-09-04 11:52:53
  from '/var/www/html/templates/system/debug/icon_def.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.1',
  'unifunc' => 'content_68b953656a7933_41673559',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '913e3c6c8d05360eb9868f53e94c8359dc6b4383' => 
    array (
      0 => '/var/www/html/templates/system/debug/icon_def.tpl',
      1 => 1756272026,
      2 => 'rs',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68b953656a7933_41673559 (Smarty_Internal_Template $_smarty_tpl) {
?><a <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['tool']->value->getAttr(), 'item', false, 'key');
$_smarty_tpl->tpl_vars['item']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['key']->value => $_smarty_tpl->tpl_vars['item']->value) {
$_smarty_tpl->tpl_vars['item']->do_else = false;
?> <?php echo $_smarty_tpl->tpl_vars['key']->value;?>
="<?php echo $_smarty_tpl->tpl_vars['item']->value;?>
"<?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>><?php echo $_smarty_tpl->tpl_vars['tool']->value->getText();?>
</a><?php }
}
