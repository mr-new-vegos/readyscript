<?php
/* Smarty version 4.3.1, created on 2025-09-04 11:52:54
  from '/var/www/html/modules/article/view/blocks/lastnews/lastnews.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.1',
  'unifunc' => 'content_68b953669de4f2_68734531',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '70b57d203fc31ab3827a8e00724578cc795b686e' => 
    array (
      0 => '/var/www/html/modules/article/view/blocks/lastnews/lastnews.tpl',
      1 => 1756272024,
      2 => 'rs',
    ),
  ),
  'includes' => 
  array (
    'rs:%THEME%/helper/usertemplate/include/block_stub.tpl' => 1,
  ),
),false)) {
function content_68b953669de4f2_68734531 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/block.t.php','function'=>'smarty_block_t',),1=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/modifier.dateformat.php','function'=>'smarty_modifier_dateformat',),2=>array('file'=>'/var/www/html/core/system/smarty/rsplugins/function.adminUrl.php','function'=>'smarty_function_adminUrl',),));
if ($_smarty_tpl->tpl_vars['category']->value && $_smarty_tpl->tpl_vars['news']->value) {?>
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="h1 m-0"><?php ob_start();
$_smarty_tpl->smarty->_cache['_tag_stack'][] = array('t', array());
$_block_repeat=true;
echo smarty_block_t(array(), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();
echo "Новости";
$_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);
$_prefixVariable20=ob_get_clean();
echo (($tmp = $_smarty_tpl->tpl_vars['category']->value['title'] ?? null)===null||$tmp==='' ? $_prefixVariable20 ?? null : $tmp);?>
</div>
        <div class="d-none d-sm-block ms-3">
            <a href="<?php echo $_smarty_tpl->tpl_vars['router']->value->getUrl('article-front-previewlist',array('category'=>$_smarty_tpl->tpl_vars['category']->value->getUrlId()));?>
" class="btn btn-primary"><?php $_smarty_tpl->smarty->_cache['_tag_stack'][] = array('t', array());
$_block_repeat=true;
echo smarty_block_t(array(), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();?>Все новости<?php $_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);?></a>
        </div>
    </div>
    <div class="row row-cols-lg-4 row-cols-sm-2 g-md-6 g-3">
        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['news']->value, 'item');
$_smarty_tpl->tpl_vars['item']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['item']->value) {
$_smarty_tpl->tpl_vars['item']->do_else = false;
?>
            <div <?php echo $_smarty_tpl->tpl_vars['item']->value->getDebugAttributes();?>
>
                <a class="news-card" href="<?php echo $_smarty_tpl->tpl_vars['item']->value->getUrl();?>
">
                    <div class="news-card__img">
                        <canvas width="356" height="200"></canvas>
                        <?php if ($_smarty_tpl->tpl_vars['item']->value['image']) {?>
                            <img src="<?php echo $_smarty_tpl->tpl_vars['item']->value['__image']->getUrl(356,200);?>
" alt="">
                        <?php } else { ?>
                            <img src="<?php echo $_smarty_tpl->tpl_vars['THEME_IMG']->value;?>
/decorative/news-empty.svg" alt="">
                        <?php }?>
                    </div>
                    <div class="news-card__body">
                        <div class="news-card__date"><?php echo smarty_modifier_dateformat($_smarty_tpl->tpl_vars['item']->value['dateof'],"d %v Y, H:i");?>
</div>
                        <div class="news-card__title"><?php echo $_smarty_tpl->tpl_vars['item']->value['title'];?>
</div>
                    </div>
                </a>
            </div>
        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
    </div>
    <div class="mt-4 d-sm-none">
        <a href="<?php echo $_smarty_tpl->tpl_vars['router']->value->getUrl('article-front-previewlist',array('category'=>$_smarty_tpl->tpl_vars['category']->value->getUrlId()));?>
" class="btn btn-primary col-12"><?php $_smarty_tpl->smarty->_cache['_tag_stack'][] = array('t', array());
$_block_repeat=true;
echo smarty_block_t(array(), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();?>Все новости<?php $_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);?></a>
    </div>
<?php } else { ?>
    <div class="h1 m-0 mb-4"><?php $_smarty_tpl->smarty->_cache['_tag_stack'][] = array('t', array());
$_block_repeat=true;
echo smarty_block_t(array(), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();?>Новости<?php $_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);?></div>

    <?php $_smarty_tpl->smarty->ext->_capture->open($_smarty_tpl, 'default', "skeleton_html", null);?>
        <div class="row row-cols-lg-4 row-cols-sm-2 g-lg-4 g-3">
            <div>
                <img class="w-100" width="359" height="315" src="<?php echo $_smarty_tpl->tpl_vars['THEME_IMG']->value;?>
/skeleton/skeleton-news.svg" alt="">
            </div>
            <div>
                <img class="w-100" width="359" height="315" src="<?php echo $_smarty_tpl->tpl_vars['THEME_IMG']->value;?>
/skeleton/skeleton-news.svg" alt="">
            </div>
            <div class="d-lg-block d-none">
                <img class="w-100" width="359" height="315" src="<?php echo $_smarty_tpl->tpl_vars['THEME_IMG']->value;?>
/skeleton/skeleton-news.svg" alt="">
            </div>
            <div class="d-lg-block d-none">
                <img class="w-100" width="359" height="315" src="<?php echo $_smarty_tpl->tpl_vars['THEME_IMG']->value;?>
/skeleton/skeleton-news.svg" alt="">
            </div>
        </div>
    <?php $_smarty_tpl->smarty->ext->_capture->close($_smarty_tpl);?>

    <?php ob_start();
$_smarty_tpl->smarty->_cache['_tag_stack'][] = array('t', array());
$_block_repeat=true;
echo smarty_block_t(array(), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();
echo "Новости";
$_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);
$_prefixVariable21=ob_get_clean();
ob_start();
$_smarty_tpl->smarty->_cache['_tag_stack'][] = array('t', array());
$_block_repeat=true;
echo smarty_block_t(array(), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();
echo "Добавить категорию с новостями";
$_block_repeat=false;
echo smarty_block_t(array(), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);
$_prefixVariable22=ob_get_clean();
ob_start();
echo smarty_function_adminUrl(array('do'=>false,'mod_controller'=>"article-ctrl"),$_smarty_tpl);
$_prefixVariable23=ob_get_clean();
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
$_prefixVariable24=ob_get_clean();
ob_start();
echo $_smarty_tpl->tpl_vars['this_controller']->value->getSettingUrl();
$_prefixVariable25 = ob_get_clean();
$_smarty_tpl->_subTemplateRender("rs:%THEME%/helper/usertemplate/include/block_stub.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('name'=>$_prefixVariable21,'skeleton'=>$_smarty_tpl->tpl_vars['skeleton_html']->value,'do'=>array(array('title'=>$_prefixVariable22,'href'=>$_prefixVariable23),array('title'=>$_prefixVariable24,'href'=>$_prefixVariable25,'class'=>'crud-add'))), 0, false);
}
}
}
