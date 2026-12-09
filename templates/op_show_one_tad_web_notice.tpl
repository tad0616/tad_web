<{if $smarty.session.tad_web_adm|default:false}>
    <{$delete_tad_web_notice_func|default:''}>
<{/if}>

<div class="tw-panel-white">
    <h2 class="tw-section-title mb-3"><{$NoticeTitle|default:''}></h2>

    <div class="tw-panel mb-3">
        <div class="row g-2">
            <div class="col-md-6">
                <strong><{$smarty.const._MA_TADWEB_NOTICEWHO}>：</strong>
                <span><{$NoticeWho|default:''|escape:'html'}></span>
            </div>
            <div class="col-md-6">
                <strong><{$smarty.const._MA_TADWEB_NOTICEDATE}>：</strong>
                <span><{$NoticeDate|default:''|escape:'html'}></span>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <{$NoticeContent|default:''}>
    </div>

    <div class="tw-form-footer justify-content-end">
        <{if $smarty.session.tad_web_adm|default:false}>
            <a href="<{$xoops_url}>/modules/tad_web/admin/notice.php?op=tad_web_notice_form&NoticeID=<{$NoticeID|default:''}>" class="btn btn-warning">
                <i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}>
            </a>
            <a href="javascript:delete_tad_web_notice_func(<{$NoticeID|default:''}>);" class="btn btn-danger">
                <i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}>
            </a>
        <{/if}>
        <a href="<{$action|default:''}>" class="btn btn-outline-dark">
            <i class="fa fa-house" aria-hidden="true"></i> <{$smarty.const._TAD_HOME}>
        </a>
    </div>
</div>
