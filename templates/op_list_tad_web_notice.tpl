<{if $all_content|default:false}>
    <{if $smarty.session.tad_web_adm|default:false}>
        <{$delete_tad_web_notice_func|default:''}>
    <{/if}>

    <div class="tw-section-header mt-0">
        <h2 class="tw-section-title">
            <i class="fa fa-list" aria-hidden="true"></i>
            <{$smarty.const._MA_TCW_WEB_NOTICE}>
        </h2>
        <span class="tw-count-badge">
            <i class="fa fa-layer-group" aria-hidden="true"></i>
            <{$notice_count|default:0}>
        </span>
    </div>

    <div id="tad_web_notice_save_msg" class="tw-save-msg" aria-live="polite"></div>

    <table
        class="table table-hover"
        data-toggle="table"
        data-pagination="true"
        data-page-size="20"
        data-page-list="[10, 20, 50, 100, All]"
        data-search="true"
        data-mobile-responsive="true"
        data-sticky-header="true"
    >
        <thead>
            <tr>
                <th scope="col" data-sortable="true">
                    <{$smarty.const._MA_TADWEB_NOTICETITLE}>
                </th>
                <th scope="col" data-sortable="true">
                    <{$smarty.const._MA_TADWEB_NOTICEWHO}>
                </th>
                <th scope="col" data-sortable="true">
                    <{$smarty.const._MA_TADWEB_NOTICEDATE}>
                </th>
                <{if $smarty.session.tad_web_adm|default:false}>
                    <th scope="col" data-sortable="false" class="text-end"><{$smarty.const._TAD_FUNCTION}></th>
                <{/if}>
            </tr>
        </thead>

        <tbody id="tad_web_notice_sort">
            <{foreach from=$all_content item=data}>
                <tr id="tr_<{$data.NoticeID}>">
                    <td>
                        <a href="<{$action|default:''}>?NoticeID=<{$data.NoticeID}>" class="fw-semibold"><{$data.NoticeTitle}></a>
                    </td>
                    <td>
                        <{$data.NoticeWho|escape:'html'}>
                    </td>
                    <td class="text-nowrap">
                        <{$data.NoticeDate|escape:'html'}>
                    </td>
                    <{if $smarty.session.tad_web_adm|default:false}>
                        <td class="text-end text-nowrap">
                            <div class="tw-row-actions">
                                <a href="<{$xoops_url}>/modules/tad_web/admin/notice.php?op=tad_web_notice_form&NoticeID=<{$data.NoticeID}>" class="btn btn-sm btn-warning">
                                    <i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}>
                                </a>
                                <a href="javascript:delete_tad_web_notice_func(<{$data.NoticeID}>);" class="btn btn-sm btn-danger">
                                    <i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}>
                                </a>
                            </div>
                        </td>
                    <{/if}>
                </tr>
            <{/foreach}>
        </tbody>
    </table>

    <{$bar|default:''}>
<{else}>
    <div class="tw-empty-state">
        <p class="mb-3"><{$smarty.const._MA_TCW_WEB_NOTICE}></p>
        <{if $smarty.session.tad_web_adm|default:false}>
            <a href="<{$xoops_url}>/modules/tad_web/admin/notice.php?op=tad_web_notice_form" class="btn btn-primary">
                <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}>
            </a>
        <{/if}>
    </div>
<{/if}>
