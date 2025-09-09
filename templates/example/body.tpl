<div class="viewport body">
    <header>
        {* Вставляем блок "логитип" *}
        {moduleinsert name="\Main\Controller\Block\Logo" width="206" height="25"}
        <div class="contacts">
            <span class="phones">8-800-0000-000</span><br>
            <span class="address">г. Краснодар, ул. Тестовая, 00</span>
        </div>
    </header>
    <nav class="topMenu">
        {* Вставляем блок "меню" *}
        {moduleinsert name="\Menu\Controller\Block\Menu"}
    </nav>
    <div class="columns">
        <aside class="leftColumn">
            <nav class="catalog">
                {* Вставляем блок "категории товаров" *}
                {moduleinsert name="\Catalog\Controller\Block\Category"}
            </nav>
             
            <section class="lastNews">
                {* Вставляем блок "новости" из категории news *}
                {moduleinsert name="\Article\Controller\Block\LastNews" category="news"}
            </section>
        </aside>
        <div class="rightColumn">
            {* Позволяем наследникам этого шаблона определять данную область *}
            {block name="content"}{/block}
        </div>
    </div>
    <br class="clear">
    <footer>
        {* Вставляем еще раз блок "логотип", но с другими параметрами *}
        {moduleinsert name="\Main\Controller\Block\Logo" width="158" height="19"}
    </footer>
</div>