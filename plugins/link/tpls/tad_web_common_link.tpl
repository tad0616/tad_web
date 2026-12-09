<{if $web_display_mode=='index' and $link_data|default:false}>
    <div class="tw-section-heading">
        <{if "$xoops_rootpath/uploads/tad_web/0/image/`$dirname`.png"|file_exists}>
            <a href="<{$xoops_url}>/modules/tad_web/<{$dirname|default:''}>.php"><img src="<{$xoops_url}>/uploads/tad_web/0/image/<{$dirname|default:''}>.png" alt="<{$link.PluginTitle|default:''|escape:'html'}>"></a>
        <{else}>
            <h3><a href="<{$xoops_url}>/modules/tad_web/link.php" class="text-decoration-none"><{$link.PluginTitle|default:''|escape:'html'}></a></h3>
        <{/if}>
    </div>
<{elseif $web_display_mode=='index_plugin'}>
    <div class="tw-front-header">
        <h2 class="tw-front-title"><a href="<{$xoops_url}>/modules/tad_web/" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$link.PluginTitle|default:''|escape:'html'}></h2>
    </div>
<{elseif $web_display_mode=='home_plugin'}>
    <div class="tw-front-header">
        <h2 class="tw-front-title"><a href="index.php?WebID=<{$WebID|default:''}>" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$link.PluginTitle|default:''|escape:'html'}></h2>
    </div>
<{/if}>

<{if $link_data|default:false}>
    <{if $isMyWeb|default:false}>
        <script type="text/javascript">
            $(document).ready(function(){
                $('#sort').sortable({ opacity: 0.6, cursor: 'move', update: function() {
                    var order = $(this).sortable('serialize');
                    $.post('<{$xoops_url}>/modules/tad_web/plugins/link/save_sort.php', order, function(theResponse){
                        $('#save_msg').html(theResponse);
                    });
                }});
            });
        </script>
    <{/if}>
    <div id="save_msg" aria-live="polite"></div>
    <div class="table-responsive">
        <table class="footable table common_table">
            <thead>
                <tr>
                    <th scope="col" data-class="expand"><{$smarty.const._MD_TCW_LINKTITLE}></th>
                    <{if $web_display_mode=="index" or $web_display_mode=="index_plugin"}>
                        <th scope="col" data-hide="phone" class="common_team text-center">
                            <{$smarty.const._MD_TCW_TEAMID}>
                        </th>
                    <{/if}>
                </tr>
            </thead>
            <tbody id="sort">
                <{foreach from=$link_data item=link name=l}>
                    <tr id="LinkID_<{$link.LinkID}>">
                        <td>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="tw-pill tw-pill-accent"><{$smarty.foreach.l.iteration}></span>
                                <{if isset($link.cate.CateID)}>
                                    <a href="link.php?WebID=<{$link.WebID}>&CateID=<{$link.cate.CateID}>" class="tw-pill"><{$link.cate.CateName|escape:'html'}></a>
                                <{/if}>
                                <a href="<{$link.LinkUrl|escape:'html'}>" target="_blank" class="fw-semibold">
                                    <i class="fa fa-arrow-up-right-from-square me-1" aria-hidden="true"></i><{$link.LinkTitle|escape:'html'}>
                                </a>
                                <{if ($WebID|default:false && $isMyWeb|default:false) || $smarty.session.tad_web_adm|default:false || (isset($link.cate.CateID) && isset($smarty.session.isAssistant.link) && $link.cate.CateID == $smarty.session.isAssistant.link)}>
                                    <span class="tw-inline-tools">
                                        <a href="link.php?WebID=<{$link.WebID}>&op=edit_form&LinkID=<{$link.LinkID}>" class="text-warning" title="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i><span class="visually-hidden">edit</span></a>
                                        <a href="javascript:delete_link_func(<{$link.LinkID}>);" class="text-danger" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-trash" aria-hidden="true"></i><span class="visually-hidden">delete</span></a>
                                    </span>
                                <{/if}>
                            </div>
                            <div class="small mt-1 text-break">
                                <a href="<{$link.LinkUrl|escape:'html'}>" target="_blank" class="text-muted"><{$link.LinkShortUrl|escape:'html'}></a>
                            </div>
                            <{if $link.LinkDesc|default:false}>
                                <div class="small text-muted mt-1"><{$link.LinkDesc}></div>
                            <{/if}>
                        </td>
                        <{if $web_display_mode=="index" or $web_display_mode=="index_plugin"}>
                            <td class="text-center common_team_content">
                                <{$link.WebTitle}>
                            </td>
                        <{/if}>
                    </tr>
                <{/foreach}>
            </tbody>
        </table>
    </div>

    <{if $web_display_mode=='index_plugin' or $web_display_mode=='home_plugin'}>
        <{$bar|default:''}>
    <{/if}>

    <div class="tw-footer-actions">
        <{if $web_display_mode=='index'}>
            <a href="link.php" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_LINK_SHORT}></a>
        <{elseif $web_display_mode=='home' or $LinkDefCateID|default:false}>
            <a href="link.php?WebID=<{$WebID|default:''}>" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_LINK_SHORT}></a>
        <{/if}>

        <{if $isMyWeb|default:false and $WebID|default:false}>
            <a href="link.php?WebID=<{$WebID|default:''}>&op=edit_form" class="btn btn-info btn-sm"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ADD}><{$smarty.const._MD_TCW_LINK_SHORT}></a>
        <{/if}>
    </div>
<{/if}>
