<{if $web_display_mode=='index' and $file_data|default:false}>
    <div class="tw-section-heading">
        <{if "$xoops_rootpath/uploads/tad_web/0/image/`$dirname`.png"|file_exists}>
            <a href="<{$xoops_url}>/modules/tad_web/<{$dirname|default:''}>.php"><img src="<{$xoops_url}>/uploads/tad_web/0/image/<{$dirname|default:''}>.png" alt="<{$files.PluginTitle|default:''|escape:'html'}>"></a>
        <{else}>
            <h3><a href="<{$xoops_url}>/modules/tad_web/files.php" class="text-decoration-none"><{$files.PluginTitle|default:''|escape:'html'}></a></h3>
        <{/if}>
    </div>
<{elseif $web_display_mode=='index_plugin'}>
    <div class="tw-front-header">
        <h2 class="tw-front-title"><a href="<{$xoops_url}>/modules/tad_web/" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$files.PluginTitle|default:''|escape:'html'}></h2>
    </div>
<{elseif $web_display_mode=='home_plugin'}>
    <div class="tw-front-header">
        <h2 class="tw-front-title"><a href="index.php?WebID=<{$WebID|default:''}>" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$files.PluginTitle|default:''|escape:'html'}></h2>
    </div>
<{/if}>

<{if $file_data|default:false}>
    <div class="table-responsive">
        <table class="footable table common_table">
            <thead>
                <tr>
                    <th scope="col" data-class="expand"><{$smarty.const._MD_TCW_FILENAME}></th>
                    <th scope="col" data-hide="phone" class="text-center text-nowrap" style="width:90px;"><{$smarty.const._MD_TCW_FILES_UID}></th>
                    <{if $web_display_mode=="index" or $web_display_mode=="index_plugin"}>
                        <th scope="col" data-hide="phone" class="common_team text-center"><{$smarty.const._MD_TCW_TEAMID}></th>
                    <{/if}>
                </tr>
            </thead>
            <tbody>
                <{foreach from=$file_data item=file}>
                    <tr>
                        <td>
                            <div class="text-break">
                                <{if isset($file.cate.CateID)}>
                                    <a href="files.php?WebID=<{$file.WebID}>&CateID=<{$file.cate.CateID}>" class="tw-pill me-1"><{$file.cate.CateName|escape:'html'}></a>
                                <{/if}>
                                <{$file.showurl}>
                                <{if ($WebID|default:false && $isMyWeb|default:false) || $smarty.session.tad_web_adm|default:false || (isset($smarty.session.isAssistant.file) && isset($file.cate.CateID) && $file.cate.CateID == $smarty.session.isAssistant.file)}>
                                    <span class="tw-inline-tools">
                                        <a href="files.php?WebID=<{$file.WebID}>&op=edit_form&fsn=<{$file.fsn}>" class="text-warning" title="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i><span class="visually-hidden">edit</span></a>
                                        <a href="javascript:delete_files_func(<{$file.fsn}>);" class="text-danger" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-trash" aria-hidden="true"></i><span class="visually-hidden">delete</span></a>
                                    </span>
                                <{/if}>
                            </div>
                        </td>
                        <td class="text-center text-nowrap"><{$file.uid_name}></td>

                        <{if $web_display_mode=="index" or $web_display_mode=="index_plugin"}>
                            <td class="text-center common_team_content">
                                <{$file.WebTitle}>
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
            <a href="files.php" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_FILES_SHORT}></a>
        <{elseif $web_display_mode=='home' or $FilesDefCateID|default:false}>
            <a href="files.php?WebID=<{$WebID|default:''}>" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_FILES_SHORT}></a>
        <{/if}>

        <{if $isMyWeb|default:false and $WebID|default:false}>
            <a href="files.php?WebID=<{$WebID|default:''}>&op=edit_form" class="btn btn-info btn-sm"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ADD}><{$smarty.const._MD_TCW_FILES_SHORT}></a>
        <{/if}>
    </div>
<{/if}>
