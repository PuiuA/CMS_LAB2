<?php
/**
 * Sidebar template
 *
 * @package Simple_Clean_Theme
 */
?>

<aside class="widget-area">
    <section class="widget">
        <h2 class="widget-title">Despre</h2>
        <p>Aceasta este bara laterala a temei. Aici poti adauga widget-uri, categorii, arhive sau alte informatii utile.</p>
    </section>

    <section class="widget">
        <h2 class="widget-title">Categorii</h2>
        <ul>
            <?php wp_list_categories( array(
                'title_li' => ''
            ) ); ?>
        </ul>
    </section>
</aside>