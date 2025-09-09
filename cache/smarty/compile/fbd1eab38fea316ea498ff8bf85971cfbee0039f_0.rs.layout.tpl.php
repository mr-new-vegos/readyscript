<?php
/* Smarty version 4.3.1, created on 2025-09-04 11:52:52
  from '/var/www/html/templates/example/layout.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.1',
  'unifunc' => 'content_68b95364f21a65_30767304',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'fbd1eab38fea316ea498ff8bf85971cfbee0039f' => 
    array (
      0 => '/var/www/html/templates/example/layout.tpl',
      1 => 1756972744,
      2 => 'rs',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68b95364f21a65_30767304 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/function.addcss.php','function'=>'smarty_function_addcss',),));
echo smarty_function_addcss(array('file'=>"style.css"),$_smarty_tpl);?>
 <?php if ($_smarty_tpl->tpl_vars['THEME_SHADE']->value == 'green') {
echo smarty_function_addcss(array('file'=>"style_green.css"),$_smarty_tpl);
}?> 
<?php echo $_smarty_tpl->tpl_vars['app']->value->setDoctype('HTML');?>

<?php echo $_smarty_tpl->tpl_vars['app']->value->blocks->renderLayout();?>
 <?php }
}
