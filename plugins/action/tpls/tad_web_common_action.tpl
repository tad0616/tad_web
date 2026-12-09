<{if $web_display_mode=='index' and $action_data|default:false}>
    <div class="tw-section-heading">
        <{if "$xoops_rootpath/uploads/tad_web/0/image/`$dirname`.png"|file_exists}>
            <a href="<{$xoops_url}>/modules/tad_web/<{$dirname|default:''}>.php"><img src="<{$xoops_url}>/uploads/tad_web/0/image/<{$dirname|default:''}>.png" alt="<{$action.PluginTitle|default:''|escape:'html'}>"></a>
        <{else}>
            <h3><a href="<{$xoops_url}>/modules/tad_web/action.php" class="text-decoration-none"><{$action.PluginTitle|default:''|escape:'html'}></a></h3>
        <{/if}>
    </div>
<{elseif $web_display_mode=='index_plugin'}>
    <div class="tw-front-header">
        <h2 class="tw-front-title"><a href="<{$xoops_url}>/modules/tad_web/" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$action.PluginTitle|default:''|escape:'html'}></h2>
    </div>
<{elseif $web_display_mode=='home_plugin'}>
    <div class="tw-front-header">
        <h2 class="tw-front-title"><a href="index.php?WebID=<{$WebID|default:''}>" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$action.PluginTitle|default:''|escape:'html'}></h2>
    </div>
<{/if}>

<{if $action_data|default:false}>
    <div class="tw-photo-grid">
        <{foreach from=$action_data item=act}>
            <article class="tw-photo-card <{if $act.gphoto_link!=""}>tw-photo-card-gphoto<{/if}>">
                <a href="action.php?WebID=<{$act.WebID}>&ActionID=<{$act.ActionID}>" class="tw-photo-thumb" style="background-image: url('<{$act.ActionPic|escape:'html'}>');" aria-label="<{$act.ActionName|escape:'html'}>"></a>
                <div class="tw-photo-body">
                    <a href="action.php?WebID=<{$act.WebID}>&ActionID=<{$act.ActionID}>" class="tw-photo-title"><{$act.ActionName|escape:'html'}></a>
                    <{if $web_display_mode=="index" or $web_display_mode=="index_plugin"}>
                        <div class="tw-photo-sub"><{$act.WebTitle}></div>
                    <{/if}>
                    <{if ($WebID|default:false && $isMyWeb|default:false) || $smarty.session.tad_web_adm|default:false || (isset($act.cate.CateID) && isset($smarty.session.isAssistant.act) && $act.cate.CateID == $smarty.session.isAssistant.act)}>
                        <div class="tw-inline-tools ms-0 mt-auto pt-1">
                            <a href="action.php?WebID=<{$WebID|default:''}>&op=edit_form&ActionID=<{$act.ActionID}>" class="text-warning" title="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i><span class="visually-hidden">edit</span></a>
                            <a href="javascript:delete_action_func(<{$act.ActionID}>);" class="text-danger" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-trash" aria-hidden="true"></i><span class="visually-hidden">delete</span></a>
                        </div>
                    <{/if}>
                </div>
            </article>
        <{/foreach}>
    </div>

    <{if $web_display_mode=='index_plugin' or $web_display_mode=='home_plugin'}>
        <{$bar|default:''}>
    <{/if}>

    <div class="tw-footer-actions">
        <{if $web_display_mode=='index'}>
            <a href="action.php" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_ACTION_SHORT}></a>
        <{elseif $web_display_mode=='home' or $ActionDefCateID|default:false}>
            <a href="action.php?WebID=<{$WebID|default:''}>" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_ACTION_SHORT}></a>
        <{/if}>

        <{if $isMyWeb|default:false and $WebID|default:false}>
            <a href="action.php?WebID=<{$WebID|default:''}>&op=edit_form" class="btn btn-info btn-sm"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ADD}><{$smarty.const._MD_TCW_ACTION_SHORT}></a>
        <{/if}>
    </div>
<{/if}>
