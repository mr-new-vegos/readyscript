<?php
/* Smarty version 4.3.1, created on 2025-09-04 11:52:55
  from '/var/www/html/modules/designer/view/sidebar/leftmenu.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.1',
  'unifunc' => 'content_68b95367610a46_17983702',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '50d7e7aaecc3c4fbae22878e8dd055808d69b031' => 
    array (
      0 => '/var/www/html/modules/designer/view/sidebar/leftmenu.tpl',
      1 => 1756272026,
      2 => 'rs',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68b95367610a46_17983702 (Smarty_Internal_Template $_smarty_tpl) {
?><div id="design-menu-app" @close-d-panel="close"></div>
<?php echo '<script'; ?>
>
    //Добавим сведения о блока с настройками
    if (!window['global']['designer']){
        window['global']['designer'] = {};
    }
    if (!designer_blocks){
        var designer_blocks = window['global']['designer']['blocks'] || [];
    }
    designer_blocks.push(<?php echo $_smarty_tpl->tpl_vars['settings_json']->value;?>
);
    window['global']['designer']['blocks'] = designer_blocks;
<?php echo '</script'; ?>
>
<DesignerSettingsBlock id="designers-block-settings" style="display: none"></DesignerSettingsBlock><?php }
}
