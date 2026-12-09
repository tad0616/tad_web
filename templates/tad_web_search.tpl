<div class="mod-tad-web">
    <{if $op=="search"}>
        <div class="tw-front-header">
            <h2 class="tw-front-title">
                <i class="fa fa-magnifying-glass" aria-hidden="true"></i>
                <span class="tw-pill tw-pill-accent"><{$search_keyword|default:''|escape:'html'}></span>
                <span><{$smarty.const._MD_TCW_SEARCH_RESULT}></span>
            </h2>
        </div>

        <{foreach from=$all_result key=plugin item=plugin_data}>
            <{if $plugin_data|default:false}>
                <div class="tw-section-heading">
                    <h3><{$plugin|default:''|escape:'html'}></h3>
                </div>
                <ul class="tw-rank-list">
                    <{foreach from=$plugin_data item=result}>
                        <li class="tw-rank-item">
                            <a href="<{$result.link}>" target="_blank" class="fw-semibold text-decoration-none">
                                <{$result.title|escape:'html'}>
                            </a>
                            <span class="tw-pill tw-pill-muted text-nowrap"><{$result.time}></span>
                        </li>
                    <{/foreach}>
                </ul>
            <{/if}>
        <{/foreach}>
    <{/if}>
</div>
