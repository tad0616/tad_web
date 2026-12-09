<{if $web_display_mode=='index' and $page_data|default:false}>
    <div class="tw-section-heading">
        <{if "$xoops_rootpath/uploads/tad_web/0/image/`$dirname`.png"|file_exists}>
            <a href="<{$xoops_url}>/modules/tad_web/<{$dirname|default:''}>.php"><img src="<{$xoops_url}>/uploads/tad_web/0/image/<{$dirname|default:''}>.png" alt="<{$page.PluginTitle|default:''|escape:'html'}>"></a>
        <{else}>
            <h3><a href="<{$xoops_url}>/modules/tad_web/page.php" class="text-decoration-none"><{$page.PluginTitle|default:''|escape:'html'}></a></h3>
        <{/if}>
    </div>
<{elseif $web_display_mode=='index_plugin'}>
    <div class="tw-front-header">
        <h2 class="tw-front-title"><a href="<{$xoops_url}>/modules/tad_web/" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$page.PluginTitle|default:''|escape:'html'}></h2>
    </div>
<{/if}>

<{if $isMyWeb|default:false}>
    <script type="text/javascript">
        $(document).ready(function(){
            <{foreach from=$cate_arr item=cate}>
                $('#page_sort<{$cate.CateID}>').sortable({ opacity: 0.6, cursor: 'move', update: function() {
                    var order = $(this).sortable('serialize');
                    $.post('<{$xoops_url}>/modules/tad_web/plugins/page/save_page_sort.php', order, function(theResponse){
                        $('#page_sort_save_msg<{$cate.CateID}>').html(theResponse);
                    });
                }});
            <{/foreach}>
        });
    </script>
<{/if}>

<{if $page_data|default:false}>
    <{foreach from=$cate_arr item=cate}>
        <{assign var="cid" value=$cate.CateID}>
        <{if $cate_data.$cid|default:false}>
            <div class="tw-section-heading">
                <h3 class="h5 mb-0">
                    <a href="page.php?WebID=<{$WebID|default:''}>&CateID=<{$cid|default:''}>" class="text-decoration-none"><{$cate.CateName|escape:'html'}></a>
                    <{if $list_pages_title!='1'}>
                        <small class="text-muted fw-normal ms-2"><{$smarty.const._MD_TCW_PAGE_SIZE1}><{$cate_size.$cid}><{$smarty.const._MD_TCW_PAGE_SIZE2}></small>
                    <{/if}>
                </h3>
            </div>
            <{if $list_pages_title=='1'}>
                <div id="page_sort_save_msg<{$cate.CateID}>" aria-live="polite"></div>
                <ul id="page_sort<{$cate.CateID}>" class="tw-rank-list">
                    <{foreach from=$cate_data.$cid item=page}>
                        <li id="li_<{$page.PageID}>" class="tw-rank-item">
                            <div class="tw-rank-left">
                                <{if $isMyWeb|default:false}>
                                    <i class="fa fa-grip-vertical text-muted" style="cursor: move;" title="<{$smarty.const._TAD_SORTABLE}> <{$page.PageSort}>" aria-hidden="true"></i>
                                <{/if}>
                                <a href="page.php?WebID=<{$page.WebID}>&PageID=<{$page.PageID}>" class="fw-semibold text-decoration-none"><{$page.PageTitle|escape:'html'}></a>
                                <{if ($WebID|default:false && $isMyWeb|default:false) || $smarty.session.tad_web_adm|default:false || (isset($page.cate.CateID) && isset($smarty.session.isAssistant.page) && $page.cate.CateID == $smarty.session.isAssistant.page)}>
                                    <span class="tw-inline-tools">
                                        <a href="page.php?WebID=<{$WebID|default:''}>&op=edit_form&PageID=<{$page.PageID}>" class="text-warning" title="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i><span class="visually-hidden">edit</span></a>
                                        <a href="javascript:delete_page_func(<{$page.PageID}>);" class="text-danger" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-trash" aria-hidden="true"></i><span class="visually-hidden">delete</span></a>
                                    </span>
                                <{/if}>
                            </div>
                            <span class="tw-rank-score"><{$page.PageCount}></span>
                        </li>
                    <{/foreach}>
                </ul>
            <{/if}>
        <{/if}>
    <{/foreach}>

    <{if $cate_data.0|default:false}>
        <div class="tw-section-heading">
            <h3 class="h5 mb-0"><a href="page.php?WebID=<{$WebID|default:''}>&CateID=0" class="text-decoration-none"><{$smarty.const._MD_TCW_PAGE_UNCATEGORY}></a></h3>
        </div>

        <{if $list_pages_title=='1'}>
            <div id="page_sort_save_msg0" aria-live="polite"></div>
            <ul id="page_sort0" class="tw-rank-list">
                <{foreach from=$cate_data.0 item=page}>
                    <li id="li_<{$page.PageID}>" class="tw-rank-item">
                        <div class="tw-rank-left">
                            <{if $isMyWeb|default:false}>
                                <i class="fa fa-grip-vertical text-muted" style="cursor: move;" title="<{$smarty.const._TAD_SORTABLE}> <{$page.PageSort}>" aria-hidden="true"></i>
                            <{/if}>
                            <a href="page.php?WebID=<{$page.WebID}>&PageID=<{$page.PageID}>" class="fw-semibold text-decoration-none"><{$page.PageTitle|escape:'html'}></a>
                            <{if ($WebID|default:false && $isMyWeb|default:false) || $smarty.session.tad_web_adm|default:false || (isset($page.cate.CateID) && isset($smarty.session.isAssistant.page) && $page.cate.CateID == $smarty.session.isAssistant.page)}>
                                <span class="tw-inline-tools">
                                    <a href="page.php?WebID=<{$WebID|default:''}>&op=edit_form&PageID=<{$page.PageID}>" class="text-warning" title="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i><span class="visually-hidden">edit</span></a>
                                    <a href="javascript:delete_page_func(<{$page.PageID}>);" class="text-danger" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-trash" aria-hidden="true"></i><span class="visually-hidden">delete</span></a>
                                </span>
                            <{/if}>
                        </div>
                        <span class="tw-rank-score"><{$page.PageCount}></span>
                    </li>
                <{/foreach}>
            </ul>
        <{/if}>
    <{/if}>

    <div class="tw-footer-actions">
        <{if $web_display_mode=='index'}>
            <a href="page.php" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_PAGE_SHORT}></a>
        <{elseif $web_display_mode=='home' or $PageDefCateID|default:false}>
            <a href="page.php?WebID=<{$WebID|default:''}>" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_PAGE_SHORT}></a>
        <{/if}>

        <{if $isMyWeb|default:false and $WebID|default:false}>
            <a href="page.php?WebID=<{$WebID|default:''}>&op=edit_form" class="btn btn-info btn-sm"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ADD}><{$smarty.const._MD_TCW_PAGE_SHORT}></a>
        <{/if}>
    </div>
<{/if}>
