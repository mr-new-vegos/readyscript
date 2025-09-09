<?php
/* Smarty version 4.3.1, created on 2025-09-04 11:52:54
  from '/var/www/html/modules/catalog/view/blocks/category/category.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.1',
  'unifunc' => 'content_68b953660387a3_12479147',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '4a5a4e7d8d24fd5eb141687d217817ef217a5fc3' => 
    array (
      0 => '/var/www/html/modules/catalog/view/blocks/category/category.tpl',
      1 => 1756272024,
      2 => 'rs',
    ),
  ),
  'includes' => 
  array (
    'rs:blocks/category/category_sub_variant1.tpl' => 1,
    'rs:blocks/category/category_sub_variant2.tpl' => 1,
    'rs:%THEME%/helper/usertemplate/include/block_dashed_stub.tpl' => 1,
  ),
),false)) {
function content_68b953660387a3_12479147 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/function.addjs.php','function'=>'smarty_function_addjs',),1=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/function.moduleinsert.php','function'=>'smarty_function_moduleinsert',),2=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/block.t.php','function'=>'smarty_block_t',),3=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/function.adminUrl.php','function'=>'smarty_function_adminUrl',),));
?>

<?php echo smarty_function_addjs(array('file'=>"%catalog%/rscomponent/category.js"),$_smarty_tpl);?>


<?php if ($_smarty_tpl->tpl_vars['dirlist']->value->count()) {?>
    <div class="row g-3">
        <div class="col-auto">
            <div class="head-dropdown-catalog__categories py-xl-6 py-4">
                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['dirlist']->value, 'node');
$_smarty_tpl->tpl_vars['node']->iteration = 0;
$_smarty_tpl->tpl_vars['node']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['node']->value) {
$_smarty_tpl->tpl_vars['node']->do_else = false;
$_smarty_tpl->tpl_vars['node']->iteration++;
$__foreach_node_4_saved = $_smarty_tpl->tpl_vars['node'];
?>
                    <?php $_smarty_tpl->_assignInScope('dir', $_smarty_tpl->tpl_vars['node']->value->getObject());?>
                    <a href="<?php echo $_smarty_tpl->tpl_vars['dir']->value->getUrl();?>
" class="head-dropdown-catalog__category" data-target="dropdown-subcat-<?php echo $_smarty_tpl->tpl_vars['node']->iteration;?>
" <?php echo $_smarty_tpl->tpl_vars['dir']->value->getDebugAttributes();?>
>
                        <?php if ($_smarty_tpl->tpl_vars['THEME_SETTINGS']->value['catalog_with_images']) {?>
                            <?php if ($_smarty_tpl->tpl_vars['dir']->value['image']) {?>
                                <img src="<?php echo $_smarty_tpl->tpl_vars['dir']->value['__image']->getUrl(24,24,'cxy');?>
" alt="" width="24" height="24">
                            <?php } else { ?>
                                <img src="<?php echo $_smarty_tpl->tpl_vars['THEME_IMG']->value;?>
/icons/availability.svg" alt="" width="24" height="24">
                            <?php }?>
                        <?php }?>
                        <span class="ms-3"><?php echo $_smarty_tpl->tpl_vars['dir']->value['name'];?>
</span>
                    </a>
                <?php
$_smarty_tpl->tpl_vars['node'] = $__foreach_node_4_saved;
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
            </div>
        </div>
        <div class="col">
            <div class="py-xl-6 py-4">
                <?php if ($_smarty_tpl->tpl_vars['THEME_SETTINGS']->value['catalog_nesting_type'] == 'variant1') {?>
                    <?php $_smarty_tpl->_subTemplateRender("rs:blocks/category/category_sub_variant1.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
                <?php } else { ?>
                    <?php $_smarty_tpl->_subTemplateRender("rs:blocks/category/category_sub_variant2.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
                <?php }?>
            </div>
        </div>
        <?php if ($_smarty_tpl->tpl_vars['THEME_SETTINGS']->value['catalog_enable_designer_column']) {?>
            <div class="col-3">
                <div class="py-xl-5 py-4">
                    <?php echo smarty_function_moduleinsert(array('name'=>"Designer\Controller\Block\Designer"),$_smarty_tpl,'/var/www/html/modules/catalog/view/blocks/category/category.tpl');?>

                </div>
            </div>
        <?php }?>
    </div>
<?php } else { ?>
    <?php ob_start();
$_smarty_tpl->smarty->_cache['_tag_stack'][] = array('t', array());
$_block_repeat=true;
echo smarty_block_t(array(), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();
echo "Список категорий";
$_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);
$_prefixVariable9=ob_get_clean();
ob_start();
$_smarty_tpl->smarty->_cache['_tag_stack'][] = array('t', array());
$_block_repeat=true;
echo smarty_block_t(array(), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();
echo "Добавить категории товаров";
$_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);
$_prefixVariable10=ob_get_clean();
ob_start();
echo smarty_function_adminUrl(array('do'=>false,'mod_controller'=>"catalog-ctrl"),$_smarty_tpl);
$_prefixVariable11=ob_get_clean();
ob_start();
$_smarty_tpl->smarty->_cache['_tag_stack'][] = array('t', array());
$_block_repeat=true;
echo smarty_block_t(array(), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();
echo "Настроить блок";
$_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);
$_prefixVariable12=ob_get_clean();
ob_start();
echo $_smarty_tpl->tpl_vars['this_controller']->value->getSettingUrl();
$_prefixVariable13 = ob_get_clean();
$_smarty_tpl->_subTemplateRender("rs:%THEME%/helper/usertemplate/include/block_dashed_stub.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('name'=>$_prefixVariable9,'do'=>array(array('title'=>$_prefixVariable10,'href'=>$_prefixVariable11),array('title'=>$_prefixVariable12,'href'=>$_prefixVariable13,'class'=>'crud-add'))), 0, false);
}
}
}
