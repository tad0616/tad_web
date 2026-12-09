<{if $web_display_mode=='index' and $discuss_data|default:false}>
    <div class="tw-section-heading">
        <{if "$xoops_rootpath/uploads/tad_web/0/image/`$dirname`.png"|file_exists}>
            <a href="<{$xoops_url}>/modules/tad_web/<{$dirname|default:''}>.php"><img src="<{$xoops_url}>/uploads/tad_web/0/image/<{$dirname|default:''}>.png" alt="<{$discuss.PluginTitle|default:''|escape:'html'}>"></a>
        <{else}>
            <h3><a href="<{$xoops_url}>/modules/tad_web/discuss.php" class="text-decoration-none"><{$discuss.PluginTitle|default:''|escape:'html'}></a></h3>
        <{/if}>
    </div>
<{elseif $web_display_mode=='index_plugin'}>
    <div class="tw-front-header">
        <h2 class="tw-front-title"><a href="<{$xoops_url}>/modules/tad_web/" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$discuss.PluginTitle|default:''|escape:'html'}></h2>
    </div>
<{elseif $web_display_mode=='home_plugin'}>
    <div class="tw-front-header">
        <h2 class="tw-front-title"><a href="index.php?WebID=<{$WebID|default:''}>" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$discuss.PluginTitle|default:''|escape:'html'}></h2>
    </div>
<{/if}>

<{if $discuss_data|default:false}>
    <{if $mode|default:""=="need_login"}>
        <div class="my-border">
            <{$smarty.const._MD_TCW_NEED_LOGIN}>
        </div>
    <{else}>
        <div class="table-responsive">
            <table class="footable table common_table">
                <thead>
                    <tr>
                        <th scope="col" data-hide="phone" style="width:110px;" class="text-center">
                            <{$smarty.const._MD_TCW_LASTTIME}>
                        </th>
                        <th scope="col" data-class="expand">
                            <{$smarty.const._MD_TCW_DISCUSSTITLE}>
                        </th>
                        <th scope="col" data-hide="phone" style="width:110px;" class="text-center">
                            <{$smarty.const._MD_TCW_DISCUSS_UID}>
                        </th>
                        <th scope="col" data-hide="phone" class="common_counter text-center">
                            <{$smarty.const._MD_TCW_ACTIONCOUNT}>
                        </th>
                        <{if $web_display_mode=="index" or $web_display_mode=="index_plugin"}>
                            <th scope="col" data-hide="phone" class="common_team text-center">
                                <{$smarty.const._MD_TCW_TEAMID}>
                            </th>
                        <{/if}>
                    </tr>
                </thead>
                <tbody>
                    <{foreach from=$discuss_data item=discuss}>
                        <tr>
                            <td class="text-center text-nowrap"><{$discuss.LastTime}></td>
                            <td>
                                <{if isset($discuss.cate.CateID)}>
                                    <a href="discuss.php?WebID=<{$discuss.WebID}>&CateID=<{$discuss.cate.CateID}>" class="tw-pill me-1"><{$discuss.cate.CateName|escape:'html'}></a>
                                <{/if}>
                                <a href="discuss.php?WebID=<{$discuss.WebID}>&DiscussID=<{$discuss.DiscussID}>" class="fw-semibold"><{$discuss.DiscussTitle|escape:'html'}></a>
                                <{$discuss.show_re_num}>

                                <{if ($WebID|default:false && $isMyWeb|default:false) || $smarty.session.tad_web_adm|default:false || ($smarty.session.LoginMemID|default:'' && $discuss.MemID == $smarty.session.LoginMemID|default:'') || ($smarty.session.LoginParentID|default:'' && $discuss.ParentID == $smarty.session.LoginParentID|default:'')}>
                                    <span class="tw-inline-tools">
                                        <a href="discuss.php?WebID=<{$discuss.WebID}>&op=edit_form&DiscussID=<{$discuss.DiscussID}>" class="text-warning" title="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i><span class="visually-hidden">edit</span></a>
                                        <a href="javascript:delete_discuss_func(<{$discuss.DiscussID}>);" class="text-danger" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-trash" aria-hidden="true"></i><span class="visually-hidden">delete</span></a>
                                    </span>
                                <{/if}>
                            </td>
                            <td class="text-center"><{$discuss.MemName|escape:'html'}></td>
                            <td class="text-center"><{$discuss.DiscussCounter}></td>
                            <{if $web_display_mode=="index" or $web_display_mode=="index_plugin"}>
                                <td class="text-center common_team_content">
                                    <{$discuss.WebTitle}>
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
                <a href="discuss.php" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_DISCUSS_SHORT}></a>
            <{elseif $web_display_mode=='home' or $DiscussDefCateID|default:false}>
                <a href="discuss.php?WebID=<{$WebID|default:''}>" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_DISCUSS_SHORT}></a>
            <{/if}>

            <{if $isMyWeb or $LoginMemID|default:false or $LoginParentID|default:false}>
                <a href="discuss.php?WebID=<{$WebID|default:''}>&op=edit_form" class="btn btn-info btn-sm"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_DISCUSS_ADD}></a>
            <{/if}>
        </div>
    <{/if}>
<{/if}>
