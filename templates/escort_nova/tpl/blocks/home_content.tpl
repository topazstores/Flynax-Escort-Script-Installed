<!-- home page content tpl -->

<section class="horizontal-search{if $config.home_page_h1} h1-exists{/if}">
    <div class="point1">
        {if $config.home_page_h1}
            <h1 class="align-center">{if $pageInfo.h1}{$pageInfo.h1}{else}{$pageInfo.name}{/if}</h1>
        {/if}

        {if $search_forms}
            <div id="search_area">
                {include file='blocks'|cat:$smarty.const.RL_DS|cat:'horizontal_search.tpl' search_form=$search_forms}
                {assign var='spage_key' value=$listing_types[$search_form_type].Page_key}
            </div>
        {/if}
    </div>
</section>

<!-- home page content tpl end -->
