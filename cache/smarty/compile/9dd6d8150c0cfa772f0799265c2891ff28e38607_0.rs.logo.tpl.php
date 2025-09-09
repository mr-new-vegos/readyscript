<?php
/* Smarty version 4.3.1, created on 2025-09-04 11:52:53
  from '/var/www/html/modules/main/view/blocks/logo/logo.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.1',
  'unifunc' => 'content_68b953654209b9_02971700',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '9dd6d8150c0cfa772f0799265c2891ff28e38607' => 
    array (
      0 => '/var/www/html/modules/main/view/blocks/logo/logo.tpl',
      1 => 1756272024,
      2 => 'rs',
    ),
  ),
  'includes' => 
  array (
    'rs:%THEME%/helper/usertemplate/include/block_stub.tpl' => 1,
  ),
),false)) {
function content_68b953654209b9_02971700 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/block.t.php','function'=>'smarty_block_t',),1=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/function.adminUrl.php','function'=>'smarty_function_adminUrl',),));
if ($_smarty_tpl->tpl_vars['site_config']->value['logo']) {?>
    <div class="text-center">
        <a href="<?php if ($_smarty_tpl->tpl_vars['link']->value != ' ') {
echo $_smarty_tpl->tpl_vars['link']->value;
} else { ?>#<?php }?>">
            <img class="logo <?php if (!$_smarty_tpl->tpl_vars['site_config']->value['slogan']) {?>logo_without-desc<?php }?>"
                 src="<?php echo $_smarty_tpl->tpl_vars['site_config']->value["__".((string)$_smarty_tpl->tpl_vars['logo_field']->value)]->getUrl($_smarty_tpl->tpl_vars['width']->value,$_smarty_tpl->tpl_vars['height']->value);?>
" alt="<?php echo $_smarty_tpl->tpl_vars['SITE']->value['title'];?>
"
                    <?php if ($_smarty_tpl->tpl_vars['site_config']->value["__".((string)$_smarty_tpl->tpl_vars['logo_field']->value)]->getExtension() != 'svg') {?>
                        srcset="<?php echo $_smarty_tpl->tpl_vars['site_config']->value["__".((string)$_smarty_tpl->tpl_vars['logo_field']->value)]->getUrl($_smarty_tpl->tpl_vars['width']->value*2,$_smarty_tpl->tpl_vars['height']->value*2);?>
 2x"
                    <?php }?>>
        </a>
        <?php if ($_smarty_tpl->tpl_vars['site_config']->value['slogan']) {?>
            <div class="logo-desc"><?php echo $_smarty_tpl->tpl_vars['site_config']->value['slogan'];?>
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
echo "Логотип";
$_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);
$_prefixVariable1=ob_get_clean();
ob_start();
$_smarty_tpl->smarty->_cache['_tag_stack'][] = array('t', array());
$_block_repeat=true;
echo smarty_block_t(array(), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();
echo "Добавить логотип";
$_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);
$_prefixVariable2=ob_get_clean();
ob_start();
echo smarty_function_adminUrl(array('do'=>false,'mod_controller'=>"site-options"),$_smarty_tpl);
$_prefixVariable3=ob_get_clean();
$_smarty_tpl->_subTemplateRender("rs:%THEME%/helper/usertemplate/include/block_stub.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('name'=>$_prefixVariable1,'skeleton'=>"skeleton-logo.svg",'do'=>array(array('title'=>$_prefixVariable2,'href'=>$_prefixVariable3))), 0, false);
}
}
}
