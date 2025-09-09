<?php
/* Smarty version 4.3.1, created on 2025-09-04 11:52:53
  from '/var/www/html/templates/example/body.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.1',
  'unifunc' => 'content_68b95365204a44_35992128',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'dd542c48b21e46e1551b166ea6ab7dd31286b072' => 
    array (
      0 => '/var/www/html/templates/example/body.tpl',
      1 => 1756974462,
      2 => 'rs',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68b95365204a44_35992128 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/function.moduleinsert.php','function'=>'smarty_function_moduleinsert',),));
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
?>
<div class="viewport body">
    <header>
                <?php echo smarty_function_moduleinsert(array('name'=>"\Main\Controller\Block\Logo",'width'=>"206",'height'=>"25"),$_smarty_tpl,'/var/www/html/templates/example/body.tpl');?>

        <div class="contacts">
            <span class="phones">8-800-0000-000</span><br>
            <span class="address">г. Краснодар, ул. Тестовая, 00</span>
        </div>
    </header>
    <nav class="topMenu">
                <?php echo smarty_function_moduleinsert(array('name'=>"\Menu\Controller\Block\Menu"),$_smarty_tpl,'/var/www/html/templates/example/body.tpl');?>

    </nav>
    <div class="columns">
        <aside class="leftColumn">
            <nav class="catalog">
                                <?php echo smarty_function_moduleinsert(array('name'=>"\Catalog\Controller\Block\Category"),$_smarty_tpl,'/var/www/html/templates/example/body.tpl');?>

            </nav>
             
            <section class="lastNews">
                                <?php echo smarty_function_moduleinsert(array('name'=>"\Article\Controller\Block\LastNews",'category'=>"news"),$_smarty_tpl,'/var/www/html/templates/example/body.tpl');?>

            </section>
        </aside>
        <div class="rightColumn">
                        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_28899131468b95365203e62_32905359', "content");
?>

        </div>
    </div>
    <br class="clear">
    <footer>
                <?php echo smarty_function_moduleinsert(array('name'=>"\Main\Controller\Block\Logo",'width'=>"158",'height'=>"19"),$_smarty_tpl,'/var/www/html/templates/example/body.tpl');?>

    </footer>
</div><?php }
/* {block "content"} */
class Block_28899131468b95365203e62_32905359 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_28899131468b95365203e62_32905359',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block "content"} */
}
