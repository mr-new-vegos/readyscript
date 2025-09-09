<?php
/* Smarty version 4.3.1, created on 2025-09-04 11:52:54
  from '/var/www/html/modules/banners/view/blocks/bannerzone/zone_catalog.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.1',
  'unifunc' => 'content_68b953662b7056_88925594',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'fbd1387f62a4958561eeedc6e06d56e423aafc76' => 
    array (
      0 => '/var/www/html/modules/banners/view/blocks/bannerzone/zone_catalog.tpl',
      1 => 1756272024,
      2 => 'rs',
    ),
  ),
  'includes' => 
  array (
    'rs:%THEME%/helper/usertemplate/include/block_stub.tpl' => 1,
  ),
),false)) {
function content_68b953662b7056_88925594 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/block.t.php','function'=>'smarty_block_t',),1=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/function.adminUrl.php','function'=>'smarty_function_adminUrl',),));
if ($_smarty_tpl->tpl_vars['banners']->value) {?>
    <div class="banner-zone">
        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['banners']->value, 'banner');
$_smarty_tpl->tpl_vars['banner']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['banner']->value) {
$_smarty_tpl->tpl_vars['banner']->do_else = false;
?>
            <?php if ($_smarty_tpl->tpl_vars['banner']->value['link']) {
$_smarty_tpl->_assignInScope('tag', 'a');
} else {
$_smarty_tpl->_assignInScope('tag', 'span');
}?>
            <<?php echo $_smarty_tpl->tpl_vars['tag']->value;?>
 class="d-flex align-items-center justify-content-center h-100" <?php if ($_smarty_tpl->tpl_vars['banner']->value['link']) {?>href="<?php echo $_smarty_tpl->tpl_vars['banner']->value['link'];?>
"<?php }?> <?php if ($_smarty_tpl->tpl_vars['banner']->value['targetblank']) {?>target="_blank"<?php }?> <?php echo $_smarty_tpl->tpl_vars['banner']->value->getDebugAttributes();?>
>
            <img width="<?php echo $_smarty_tpl->tpl_vars['zone']->value['width'];?>
" height="<?php echo $_smarty_tpl->tpl_vars['zone']->value['height'];?>
"
                 src="<?php echo $_smarty_tpl->tpl_vars['banner']->value->getBannerUrl($_smarty_tpl->tpl_vars['zone']->value['width'],$_smarty_tpl->tpl_vars['zone']->value['height']);?>
"
                 loading="lazy" alt="<?php echo $_smarty_tpl->tpl_vars['banner']->value['title'];?>
">
            </<?php echo $_smarty_tpl->tpl_vars['tag']->value;?>
>
        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
    </div>
<?php } else { ?>
    <?php ob_start();
$_smarty_tpl->smarty->_cache['_tag_stack'][] = array('t', array());
$_block_repeat=true;
echo smarty_block_t(array(), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();
echo "Баннер";
$_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);
$_prefixVariable14=ob_get_clean();
ob_start();
$_smarty_tpl->smarty->_cache['_tag_stack'][] = array('t', array());
$_block_repeat=true;
echo smarty_block_t(array(), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();
echo "Добавить баннерную зону 1114x260 px";
$_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);
$_prefixVariable15=ob_get_clean();
ob_start();
echo smarty_function_adminUrl(array('do'=>false,'mod_controller'=>"banners-ctrl"),$_smarty_tpl);
$_prefixVariable16=ob_get_clean();
ob_start();
$_smarty_tpl->smarty->_cache['_tag_stack'][] = array('t', array());
$_block_repeat=true;
echo smarty_block_t(array(), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();
echo "Загрузить и включить баннеры в соданную зону";
$_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);
$_prefixVariable17=ob_get_clean();
ob_start();
echo smarty_function_adminUrl(array('do'=>false,'mod_controller'=>"banners-ctrl"),$_smarty_tpl);
$_prefixVariable18=ob_get_clean();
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
$_prefixVariable19=ob_get_clean();
$_smarty_tpl->_subTemplateRender("rs:%THEME%/helper/usertemplate/include/block_stub.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('name'=>$_prefixVariable14,'skeleton'=>"skeleton-banner-catalog.svg",'do'=>array(array('title'=>$_prefixVariable15,'href'=>$_prefixVariable16),array('title'=>$_prefixVariable17,'href'=>$_prefixVariable18),array('title'=>$_prefixVariable19,'href'=>((string)$_smarty_tpl->tpl_vars['this_controller']->value->getSettingUrl()),'class'=>'crud-add'))), 0, false);
}
}
}
