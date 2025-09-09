<?php
/* Smarty version 4.3.1, created on 2025-09-04 11:52:54
  from '/var/www/html/templates/example/moduleview/catalog/blocks/topproducts/top_products.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.1',
  'unifunc' => 'content_68b95366e73ee7_04680303',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3c2283a44564317060113696148f268a966bb011' => 
    array (
      0 => '/var/www/html/templates/example/moduleview/catalog/blocks/topproducts/top_products.tpl',
      1 => 1756975962,
      2 => 'rs',
    ),
  ),
  'includes' => 
  array (
    'rs:%catalog%/one_product.tpl' => 1,
    'rs:%THEME%/helper/usertemplate/include/block_stub.tpl' => 1,
  ),
),false)) {
function content_68b95366e73ee7_04680303 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/function.addjs.php','function'=>'smarty_function_addjs',),1=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/block.t.php','function'=>'smarty_block_t',),2=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/function.adminUrl.php','function'=>'smarty_function_adminUrl',),));
if ($_smarty_tpl->tpl_vars['products']->value) {?>
    
        <?php echo smarty_function_addjs(array('file'=>"%catalog%/rscomponent/productslider.js"),$_smarty_tpl);?>

    
    <div class="h1 mb-4"><?php if ($_smarty_tpl->tpl_vars['block_title']->value) {
echo $_smarty_tpl->tpl_vars['block_title']->value;
} else { ?><a href="<?php echo $_smarty_tpl->tpl_vars['dir']->value->getUrl();?>
" class="text-decoration-none text-dark"><?php echo $_smarty_tpl->tpl_vars['dir']->value['name'];?>
</a><?php }?></div>
    <div class="product-slider">
        <div class="product-slider__container">
            <div class="swiper-container swiper-products">
                <div class="swiper-wrapper" >
                    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['products']->value, 'product');
$_smarty_tpl->tpl_vars['product']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['product']->value) {
$_smarty_tpl->tpl_vars['product']->do_else = false;
?>
                        <div class="swiper-slide">
                            <?php $_smarty_tpl->_subTemplateRender("rs:%catalog%/one_product.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
                        </div>
                    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                </div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </div>
    </div>
<?php } else { ?>
    <div class="h1 mb-4"><?php $_smarty_tpl->smarty->_cache['_tag_stack'][] = array('t', array());
$_block_repeat=true;
echo smarty_block_t(array(), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();?>Товары<?php $_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);?></div>

    <?php $_smarty_tpl->smarty->ext->_capture->open($_smarty_tpl, 'default', "skeleton_html", null);?>
        <div class="item-card-container">
            <div class="row row-cols-xxl-5 row-cols-xl-4 row-cols-md-3 row-cols-2 g-0">
                <div>
                    <img class="w-100" width="300" height="509" src="<?php echo $_smarty_tpl->tpl_vars['THEME_IMG']->value;?>
/skeleton/skeleton-card.svg" alt="">
                </div>
                <div>
                    <img class="w-100" width="300" height="509" src="<?php echo $_smarty_tpl->tpl_vars['THEME_IMG']->value;?>
/skeleton/skeleton-card.svg" alt="">
                </div>
                <div class="d-md-block d-none">
                    <img class="w-100" width="300" height="509" src="<?php echo $_smarty_tpl->tpl_vars['THEME_IMG']->value;?>
/skeleton/skeleton-card.svg" alt="">
                </div>
                <div class="d-xl-block d-none">
                    <img class="w-100" width="300" height="509" src="<?php echo $_smarty_tpl->tpl_vars['THEME_IMG']->value;?>
/skeleton/skeleton-card.svg" alt="">
                </div>
                <div class="d-xxl-block d-none">
                    <img class="w-100" width="300" height="509" src="<?php echo $_smarty_tpl->tpl_vars['THEME_IMG']->value;?>
/skeleton/skeleton-card.svg" alt="">
                </div>
            </div>
        </div>
    <?php $_smarty_tpl->smarty->ext->_capture->close($_smarty_tpl);?>

    <?php ob_start();
$_smarty_tpl->smarty->_cache['_tag_stack'][] = array('t', array());
$_block_repeat=true;
echo smarty_block_t(array(), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();
echo "Товары";
$_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);
$_prefixVariable26=ob_get_clean();
ob_start();
$_smarty_tpl->smarty->_cache['_tag_stack'][] = array('t', array());
$_block_repeat=true;
echo smarty_block_t(array(), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();
echo "Добавить категорию с товарами";
$_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);
$_prefixVariable27=ob_get_clean();
ob_start();
echo smarty_function_adminUrl(array('do'=>false,'mod_controller'=>"catalog-ctrl"),$_smarty_tpl);
$_prefixVariable28=ob_get_clean();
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
$_prefixVariable29=ob_get_clean();
ob_start();
echo $_smarty_tpl->tpl_vars['this_controller']->value->getSettingUrl();
$_prefixVariable30 = ob_get_clean();
$_smarty_tpl->_subTemplateRender("rs:%THEME%/helper/usertemplate/include/block_stub.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('name'=>$_prefixVariable26,'skeleton_html'=>$_smarty_tpl->tpl_vars['skeleton_html']->value,'do'=>array(array('title'=>$_prefixVariable27,'href'=>$_prefixVariable28),array('title'=>$_prefixVariable29,'href'=>$_prefixVariable30,'class'=>'crud-add'))), 0, false);
}
}
}
