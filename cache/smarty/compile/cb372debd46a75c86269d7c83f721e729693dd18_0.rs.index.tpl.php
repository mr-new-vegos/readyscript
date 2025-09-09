<?php
/* Smarty version 4.3.1, created on 2025-09-04 11:52:53
  from '/var/www/html/templates/example/index.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.1',
  'unifunc' => 'content_68b95365154ad6_86079552',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'cb372debd46a75c86269d7c83f721e729693dd18' => 
    array (
      0 => '/var/www/html/templates/example/index.tpl',
      1 => 1756974781,
      2 => 'rs',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68b95365154ad6_86079552 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>
 <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_14420444868b95365138956_40882973', "content");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "%THEME%/body.tpl");
}
/* {block "content"} */
class Block_14420444868b95365138956_40882973 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_14420444868b95365138956_40882973',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/function.moduleinsert.php','function'=>'smarty_function_moduleinsert',),));
?>
         <?php echo smarty_function_moduleinsert(array('name'=>"\Catalog\Controller\Block\TopProducts",'dirs'=>"top",'pageSize'=>"6"),$_smarty_tpl,'/var/www/html/templates/example/index.tpl');?>

<?php
}
}
/* {/block "content"} */
}
