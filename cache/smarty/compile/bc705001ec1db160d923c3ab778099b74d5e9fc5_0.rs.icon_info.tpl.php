<?php
/* Smarty version 4.3.1, created on 2025-09-04 11:52:52
  from '/var/www/html/templates/system/debug/icon_info.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.1',
  'unifunc' => 'content_68b95364e0dcf7_35679206',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'bc705001ec1db160d923c3ab778099b74d5e9fc5' => 
    array (
      0 => '/var/www/html/templates/system/debug/icon_info.tpl',
      1 => 1756272026,
      2 => 'rs',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68b95364e0dcf7_35679206 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/function.adminUrl.php','function'=>'smarty_function_adminUrl',),));
?>
<a class="debug-icon debug-icon-info" onclick="window.open('<?php echo smarty_function_adminUrl(array('mod_controller'=>"main-debug",'do'=>"showVars",'toolgroup'=>$_smarty_tpl->tpl_vars['tool']->value->getUniq(),'page_id'=>$_smarty_tpl->tpl_vars['tool']->value->getPageId(),'block_id'=>$_smarty_tpl->tpl_vars['tool']->value->getBlockId()),$_smarty_tpl);?>
','popup<?php echo $_smarty_tpl->tpl_vars['tool']->value->getUniq();?>
', 'width=1000,height=800,scrollbars=yes')" title="
Информация о блоке
<?php $_smarty_tpl->_assignInScope('title', $_smarty_tpl->tpl_vars['tool']->value->getControllerTitle());
if ($_smarty_tpl->tpl_vars['title']->value) {?>Название контроллера: <?php echo $_smarty_tpl->tpl_vars['title']->value;?>

<?php }?>
Контроллер: <?php echo $_smarty_tpl->tpl_vars['tool']->value->getControllerName();?>

Модуль: <?php echo $_smarty_tpl->tpl_vars['tool']->value->getConfig('name');?>

Описание модуля: <?php echo $_smarty_tpl->tpl_vars['tool']->value->getConfig('description');?>

Класс: <?php echo $_smarty_tpl->tpl_vars['tool']->value->getModule()->getName();?>

Версия: <?php echo $_smarty_tpl->tpl_vars['tool']->value->getConfig('version');?>

Автор: <?php echo $_smarty_tpl->tpl_vars['tool']->value->getConfig('author');?>

Шаблон: <?php echo $_smarty_tpl->tpl_vars['tool']->value->render_template;?>
"></a><?php }
}
