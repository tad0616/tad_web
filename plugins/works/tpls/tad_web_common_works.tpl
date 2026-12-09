<{if $web_display_mode=='index' and $works_data|default:false}>
    <div class="tw-section-heading">
        <{if "$xoops_rootpath/uploads/tad_web/0/image/`$dirname`.png"|file_exists}>
            <a href="<{$xoops_url}>/modules/tad_web/<{$dirname|default:''}>.php"><img src="<{$xoops_url}>/uploads/tad_web/0/image/<{$dirname|default:''}>.png" alt="<{$works.PluginTitle|default:''|escape:'html'}>"></a>
        <{else}>
            <h3><a href="<{$xoops_url}>/modules/tad_web/works.php" class="text-decoration-none"><{$works.PluginTitle|default:''|escape:'html'}></a></h3>
        <{/if}>
    </div>
<{elseif $web_display_mode=='index_plugin'}>
    <div class="tw-front-header">
        <h2 class="tw-front-title"><a href="<{$xoops_url}>/modules/tad_web/" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$works.PluginTitle|default:''|escape:'html'}></h2>
    </div>
<{elseif $web_display_mode=='home_plugin'}>
    <div class="tw-front-header">
        <h2 class="tw-front-title"><a href="index.php?WebID=<{$WebID|default:''}>" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$works.PluginTitle|default:''|escape:'html'}></h2>
    </div>
<{/if}>

<{if $works_data|default:false}>
    <div class="table-responsive">
        <table class="footable table common_table">
            <thead>
                <tr>
                    <th scope="col" data-hide="phone" style="width:110px;" class="text-center">
                        <{$smarty.const._MD_TCW_WORKS_DATE}>
                    </th>
                    <th scope="col" data-class="expand">
                        <{$smarty.const._MD_TCW_WORKS_NAME}>
                    </th>
                    <th scope="col" data-hide="phone" class="common_counter text-center">
                        <{$smarty.const._MD_TCW_WORKS_COUNT}>
                    </th>
                    <{if $web_display_mode=="index" or $web_display_mode=="index_plugin"}>
                        <th scope="col" data-hide="phone" class="common_team text-center">
                            <{$smarty.const._MD_TCW_TEAMID}>
                        </th>
                    <{/if}>
                </tr>
            </thead>
            <tbody>
                <{foreach from=$works_data item=work}>
                    <tr>
                        <td class="text-center text-nowrap"><{$work.WorksDate}></td>
                        <td>
                            <{if isset($work.cate.CateID)}>
                                <a href="works.php?WebID=<{$work.WebID}>&CateID=<{$work.cate.CateID}>" class="tw-pill me-1"><{$work.cate.CateName|escape:'html'}></a>
                            <{/if}>
                            <a href="works.php?WebID=<{$work.WebID}>&WorksID=<{$work.WorksID}>" class="fw-semibold"><{$work.WorkName|escape:'html'}></a>
                            <{if $work.hide|default:false}><span class="badge rounded-pill bg-danger ms-1"><{$work.hide}></span><{/if}>
                            <{if ($WebID|default:false && $isMyWeb|default:false) || $smarty.session.tad_web_adm|default:false || (isset($work.cate.CateID) && isset($smarty.session.isAssistant.work) && $work.cate.CateID == $smarty.session.isAssistant.work)}>
                                <span class="tw-inline-tools">
                                    <a href="works.php?WebID=<{$WebID|default:''}>&op=edit_form&WorksID=<{$work.WorksID}>" class="text-warning" title="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i><span class="visually-hidden">edit</span></a>
                                    <a href="javascript:delete_works_func(<{$work.WorksID}>);" class="text-danger" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-trash" aria-hidden="true"></i><span class="visually-hidden">delete</span></a>
                                </span>
                            <{/if}>
                        </td>
                        <td class="text-center"><{$work.WorksCount}></td>
                        <{if $web_display_mode=="index" or $web_display_mode=="index_plugin"}>
                            <td class="text-center common_team_content">
                                <{$work.WebTitle}>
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
            <a href="works.php" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_WORKS_SHORT}></a>
        <{elseif $web_display_mode=='home' or $WorksDefCateID|default:false}>
            <a href="works.php?WebID=<{$WebID|default:''}>" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_WORKS_SHORT}></a>
        <{/if}>

        <{if $isMyWeb|default:false and $WebID|default:false}>
            <a href="works.php?WebID=<{$WebID|default:''}>&op=edit_form" class="btn btn-info btn-sm"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ADD}><{$smarty.const._MD_TCW_WORKS_SHORT}></a>
        <{/if}>
    </div>
<{/if}>
