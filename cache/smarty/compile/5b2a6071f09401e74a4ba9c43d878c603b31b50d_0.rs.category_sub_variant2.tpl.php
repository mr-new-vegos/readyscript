<?php
/* Smarty version 4.3.1, created on 2025-09-04 11:52:54
  from '/var/www/html/modules/catalog/view/blocks/category/category_sub_variant2.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.1',
  'unifunc' => 'content_68b953661046f8_11795103',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '5b2a6071f09401e74a4ba9c43d878c603b31b50d' => 
    array (
      0 => '/var/www/html/modules/catalog/view/blocks/category/category_sub_variant2.tpl',
      1 => 1756272024,
      2 => 'rs',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68b953661046f8_11795103 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/block.t.php','function'=>'smarty_block_t',),1=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/function.moduleinsert.php','function'=>'smarty_function_moduleinsert',),));
?>
<div class="head-dropdown-catalog__subcat d-block px-3" id="dropdown-subcat-0">
    <div class="mb-4">
        <img src="<?php echo $_smarty_tpl->tpl_vars['THEME_IMG']->value;?>
/icons/arrow-left.svg" alt="" class="me-2">
        <span><?php $_smarty_tpl->smarty->_cache['_tag_stack'][] = array('t', array());
$_block_repeat=true;
echo smarty_block_t(array(), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();?>Выберите интересующую вас категорию<?php $_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);?></span>
    </div>
    <div>
        <?php echo smarty_function_moduleinsert(array('name'=>"\Banners\Controller\Block\BannerZone",'zone'=>"zone-head-category",'indexTemplate'=>"blocks/bannerzone/zone_catalog.tpl",'rotate'=>true),$_smarty_tpl,'/var/www/html/modules/catalog/view/blocks/category/category_sub_variant2.tpl');?>

    </div>
</div>
<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['dirlist']->value, 'node');
$_smarty_tpl->tpl_vars['node']->iteration = 0;
$_smarty_tpl->tpl_vars['node']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['node']->value) {
$_smarty_tpl->tpl_vars['node']->do_else = false;
$_smarty_tpl->tpl_vars['node']->iteration++;
$__foreach_node_5_saved = $_smarty_tpl->tpl_vars['node'];
?>
    <?php if ($_smarty_tpl->tpl_vars['node']->value->getChildsCount()) {?>
        <div class="head-dropdown-catalog__subcat" id="dropdown-subcat-<?php echo $_smarty_tpl->tpl_vars['node']->iteration;?>
">
            <div class="row row-cols-2">
                <div>
                    <div class="head-dropdown-catalog__subcat-list">
                        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['node']->value->getChilds(), 'sub_node');
$_smarty_tpl->tpl_vars['sub_node']->iteration = 0;
$_smarty_tpl->tpl_vars['sub_node']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['sub_node']->value) {
$_smarty_tpl->tpl_vars['sub_node']->do_else = false;
$_smarty_tpl->tpl_vars['sub_node']->iteration++;
$__foreach_sub_node_6_saved = $_smarty_tpl->tpl_vars['sub_node'];
?>
                            <?php $_smarty_tpl->_assignInScope('sub_dir', $_smarty_tpl->tpl_vars['sub_node']->value->getObject());?>
                            <a href="<?php echo $_smarty_tpl->tpl_vars['sub_dir']->value->getUrl();?>
" class="head-dropdown-catalog__subcat-list-item"
                                    data-target="dropdown-subsubcat-<?php echo $_smarty_tpl->tpl_vars['node']->iteration;?>
-<?php echo $_smarty_tpl->tpl_vars['sub_node']->iteration;?>
"
                                    <?php echo $_smarty_tpl->tpl_vars['sub_dir']->value->getDebugAttributes();?>
><?php echo $_smarty_tpl->tpl_vars['sub_dir']->value['name'];?>
</a>
                        <?php
$_smarty_tpl->tpl_vars['sub_node'] = $__foreach_sub_node_6_saved;
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                    </div>
                </div>
                <div>
                    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['node']->value->getChilds(), 'sub_node');
$_smarty_tpl->tpl_vars['sub_node']->iteration = 0;
$_smarty_tpl->tpl_vars['sub_node']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['sub_node']->value) {
$_smarty_tpl->tpl_vars['sub_node']->do_else = false;
$_smarty_tpl->tpl_vars['sub_node']->iteration++;
$__foreach_sub_node_7_saved = $_smarty_tpl->tpl_vars['sub_node'];
?>
                        <?php if ($_smarty_tpl->tpl_vars['sub_node']->value->getChildsCount()) {?>
                        <div class="head-dropdown-catalog__subsubcat" id="dropdown-subsubcat-<?php echo $_smarty_tpl->tpl_vars['node']->iteration;?>
-<?php echo $_smarty_tpl->tpl_vars['sub_node']->iteration;?>
">
                            <ul class="head-catalog-subcategories">
                                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['sub_node']->value->getChilds(), 'sub_node_2');
$_smarty_tpl->tpl_vars['sub_node_2']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['sub_node_2']->value) {
$_smarty_tpl->tpl_vars['sub_node_2']->do_else = false;
?>
                                    <?php $_smarty_tpl->_assignInScope('sub_dir_2', $_smarty_tpl->tpl_vars['sub_node_2']->value->getObject());?>
                                    <li><a href="<?php echo $_smarty_tpl->tpl_vars['sub_dir_2']->value->getUrl();?>
"><?php echo $_smarty_tpl->tpl_vars['sub_dir_2']->value['name'];?>
</a></li>
                                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                            </ul>
                        </div>
                        <?php }?>
                    <?php
$_smarty_tpl->tpl_vars['sub_node'] = $__foreach_sub_node_7_saved;
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                </div>
            </div>
        </div>
    <?php }
$_smarty_tpl->tpl_vars['node'] = $__foreach_node_5_saved;
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);
}
}
