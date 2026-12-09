<div class="container-fluid mod-tad-web-adm">
    <div class="tw-page-header">
        <div class="tw-page-title-group">
            <h1 class="tw-page-title">
                <i class="fa fa-bullhorn" aria-hidden="true"></i>
                <{$smarty.const._MA_TCW_WEB_NOTICE}>
            </h1>
        </div>
        <{if $smarty.session.tad_web_adm|default:false}>
            <div class="tw-page-actions">
                <{if $now_op|default:'' != "list_tad_web_notice"}>
                    <a href="<{$xoops_url}>/modules/tad_web/admin/notice.php" class="btn btn-outline-dark">
                        <i class="fa fa-arrow-left" aria-hidden="true"></i> <{$smarty.const._TAD_BACK}>
                    </a>
                <{/if}>
                <{if $now_op|default:'' != "tad_web_notice_form"}>
                    <a href="<{$xoops_url}>/modules/tad_web/admin/notice.php?op=tad_web_notice_form" class="btn btn-primary">
                        <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}>
                    </a>
                <{/if}>
            </div>
        <{/if}>
    </div>

    <{include file="$xoops_rootpath/modules/tad_web/templates/op_`$now_op`.tpl"}>
</div>
