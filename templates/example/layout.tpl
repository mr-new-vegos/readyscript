{* Основной шаблон *}
{addcss file="style.css"} {* подключаем файл ТЕКУЩАЯ_ТЕМА/resource/css/style.css *}
{* Подключаем дополнительный стиль, если выбрана зеленая тема *}
{if $THEME_SHADE == 'green'}{addcss file="style_green.css"}{/if} 
{$app->setDoctype('HTML')}
{$app->blocks->renderLayout()} {* Запускаем рендеринг данной страницы *}