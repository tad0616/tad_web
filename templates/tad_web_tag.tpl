<div class="mod-tad-web">
    <{if $tag|default:false}>
        <div class="tw-front-header">
            <h2 class="tw-front-title">
                <i class="fa fa-tag" aria-hidden="true"></i>
                <{$tag|default:''|escape:'html'}>
            </h2>
            <a href="tag.php?WebID=<{$WebID|default:''}>" class="btn btn-sm btn-outline-dark">
                <i class="fa fa-tags" aria-hidden="true"></i> <{$smarty.const._MD_TCW_TAGS_LIST}>
            </a>
        </div>

        <{foreach from=$show_arr item=dirname}>
            <{if "$xoops_rootpath/modules/tad_web/plugins/`$dirname`/tpls/tad_web_common_`$dirname`.tpl"|file_exists}>
                <section class="mb-4">
                    <{include file="$xoops_rootpath/modules/tad_web/plugins/`$dirname`/tpls/tad_web_common_`$dirname`.tpl"}>
                </section>
            <{/if}>
        <{/foreach}>
    <{else}>
        <div class="tw-front-header">
            <h2 class="tw-front-title">
                <i class="fa fa-tags" aria-hidden="true"></i>
                <{$smarty.const._MD_TCW_TAGS_LIST}>
            </h2>
        </div>

        <{if $tags_arr|default:false}>
            <div class="tw-tag-cloud">
                <{foreach from=$tags_arr key=tag item=count}>
                    <a href="<{$xoops_url}>/modules/tad_web/tag.php?WebID=<{$WebID|default:''}>&tag=<{$tag|default:''|escape:'url'}>" class="tw-pill">
                        <span>#<{$tag|default:''|escape:'html'}></span>
                        <span class="badge rounded-pill bg-success"><{$count|default:''}></span>
                    </a>
                <{/foreach}>
            </div>
        <{else}>
            <div class="tw-empty-state">
                <{$smarty.const._MD_TCW_TAGS_LIST}>
            </div>
        <{/if}>
    <{/if}>
</div>
