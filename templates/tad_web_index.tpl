<div class="mod-tad-web">
    <{$toolbar|default:''}>

    <{if $op=="notice"}>
        <div class="tw-card">
            <div class="tw-front-header">
                <h2 class="tw-front-title">
                    <i class="fa fa-bullhorn" aria-hidden="true"></i>
                    <{$Notice.NoticeTitle|default:''}>
                </h2>
            </div>
            <div class="tw-notice-body">
                <{$Notice.NoticeContent|default:''}>
            </div>
        </div>
    <{elseif $show_arr|default:false}>
        <h2 class="visually-hidden">Overview</h2>
        <{foreach from=$show_arr item=dirname}>
            <{if "$xoops_rootpath/modules/tad_web/plugins/`$dirname`/tpls/tad_web_common_`$dirname`.tpl"|file_exists}>
                <section class="mb-4">
                    <{include file="$xoops_rootpath/modules/tad_web/plugins/`$dirname`/tpls/tad_web_common_`$dirname`.tpl"}>
                </section>
            <{/if}>
        <{/foreach}>
    <{else}>
        <h2 class="visually-hidden">Coming Soon</h2>
        <div class="tw-empty-state">
            <img src="<{$xoops_url}>/modules/tad_web/images/comingsoon.png" alt="coming soon" class="rounded img-fluid">
        </div>
    <{/if}>
</div>
