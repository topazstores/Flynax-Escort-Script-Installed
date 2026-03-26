{include file='head.tpl'}

    {assign var='logo_hash' value=$smarty.const.RL_ROOT|cat:'templates/'|cat:$config.template|cat:'/img/logo-dark.png'|@md5_file}

    {if $logo_hash == 'b68e961fd9435c676897c25bb09a4fc5' && $config.escort_nova_color == 'dark'}
        {assign var='is_dark' value=true}
    {/if}

    <div class="main-wrapper d-flex flex-column">
        {if $smarty.cookies.content_accepted}
            <header class="page-header{if $pageInfo.Key == 'search_on_map'} fixed-menu{/if}">
                <div class="page-header-mask"></div>

                <div class="point1">
                    <div class="top-navigation">
                        <div class="point1 h-100 d-flex align-items-center">
                            {include file='blocks'|cat:$smarty.const.RL_DS|cat:'lang_selector.tpl'}

                            {rlHook name='tplHeaderUserNav'}

                            <span class="header-contacts d-none d-md-block font-size-xs font-weight-semibold">
                                {if $lang.contact_email}
                                    <a class="color-light contacts__email mx-3" href="mailto: {$lang.contact_email}">
                                        <svg viewBox="0 0 12 10" class="mr-1">
                                            <use xlink:href="#envelope-small"></use>
                                        </svg>
                                        {$lang.contact_email}
                                    </a>
                                {/if}
                                {if $lang.phone_number}
                                    <a class="color-light contacts__handset mx-3" href="tel: {$lang.phone_number}">
                                        <svg viewBox="0 0 12 12" class="mr-1">
                                            <use xlink:href="#handset"></use>
                                        </svg>
                                        {$lang.phone_number}
                                    </a>
                                {/if}
                            </span>

                            <nav class="d-flex flex-fill shrink-fix h-100 justify-content-end user-navbar">
                                {include file='blocks'|cat:$smarty.const.RL_DS|cat:'shopping_cart.tpl'}
                                {include file='blocks'|cat:$smarty.const.RL_DS|cat:'user_navbar.tpl'}

                                <span class="menu-button d-flex d-lg-none align-items-center" title="{$lang.menu}">
                                    <svg viewBox="0 0 20 14" class="mr-2">
                                        <use xlink:href="#mobile-menu"></use>
                                    </svg>
                                    {$lang.menu}
                                </span>
                            </nav>
                        </div>
                    </div>
                    <section class="header-nav d-flex">
                        <div class="point1 d-flex align-items-center">
                            <div>
                                <div class="mx-0 md-x-3" id="logo">
                                    <a class="d-inline-block" href="{$rlBase}" title="{$config.site_name}">
                                        <img alt="{$config.site_name}" 
                                            src="{$rlTplBase}img/logo{if $is_dark}-dark{/if}.png" 
                                            srcset="{$rlTplBase}img/@2x/logo{if $is_dark}-dark{/if}.png 2x" />
                                    </a>
                                </div>
                            </div>
                            <div class="main-menu flex-fill">
                                {include file='menus'|cat:$smarty.const.RL_DS|cat:'main_menu.tpl'}
                            </div>
                        </div>
                    </section>

                    {if $pageInfo.Key == 'home'}
                        {include file='blocks'|cat:$smarty.const.RL_DS|cat:'home_content.tpl'}
                    {/if}
                </div>
            </header>
        {/if}
