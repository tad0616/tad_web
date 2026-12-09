<{if $web_display_mode=='index' and $schedule_data|default:false}>
    <div class="tw-section-heading">
        <{if "$xoops_rootpath/uploads/tad_web/0/image/`$dirname`.png"|file_exists}>
            <a href="<{$xoops_url}>/modules/tad_web/<{$dirname|default:''}>.php"><img src="<{$xoops_url}>/uploads/tad_web/0/image/<{$dirname|default:''}>.png" alt="<{$schedule.PluginTitle|default:''|escape:'html'}>"></a>
        <{else}>
            <h3><a href="<{$xoops_url}>/modules/tad_web/schedule.php" class="text-decoration-none"><{$schedule.PluginTitle|default:''|escape:'html'}></a></h3>
        <{/if}>
    </div>
<{elseif $web_display_mode=='index_plugin'}>
    <div class="tw-front-header">
        <h2 class="tw-front-title"><a href="<{$xoops_url}>/modules/tad_web/" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$schedule.PluginTitle|default:''|escape:'html'}></h2>
    </div>
<{/if}>

<{if $schedule_data|default:false}>
    <link href="<{$xoops_url}>/modules/tad_web/plugins/schedule/schedule.css" rel="stylesheet">
    <{if $WebID==""}>
        <div class="row g-3 mb-3">
            <{foreach item=act from=$schedule_data}>
                <{if $act.ScheduleDisplay=='1'}>
                    <div class="col-sm-6 col-md-4">
                        <a href="schedule.php?WebID=<{$act.WebID}>&ScheduleID=<{$act.ScheduleID}>" class="tw-rank-item text-decoration-none">
                            <span><i class="fa fa-table me-2" aria-hidden="true"></i><{$act.ScheduleName|escape:'html'}></span>
                        </a>
                    </div>
                <{/if}>
            <{/foreach}>
        </div>
    <{else}>
        <{foreach item=act from=$schedule_data}>
            <{if $act.ScheduleDisplay=='1'}>
                <div class="tw-card">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <h3 class="h5 mb-0 fw-bold">
                            <{if isset($act.cate.CateName)}><a href="schedule.php?WebID=<{$act.WebID}>&CateID=<{$act.CateID|default:0}>" class="tw-pill me-1"><{$act.cate.CateName|escape:'html'}></a><{/if}>
                            <{if isset($act.ScheduleName)}><a href="schedule.php?WebID=<{$act.WebID}>&ScheduleID=<{$act.ScheduleID|default:0}>" class="text-decoration-none"><{$act.ScheduleName|escape:'html'}></a><{/if}>
                        </h3>
                        <span class="tw-inline-tools">
                            <a href="<{$xoops_url}>/modules/tad_web/plugins/schedule/pdf.php?WebID=<{$WebID|default:''}>&ScheduleID=<{$act.ScheduleID}>" class="text-success" title="PDF"><i class="fa fa-download" aria-hidden="true"></i><span class="visually-hidden">download pdf</span></a>
                            <{if ($WebID|default:false && $isMyWeb|default:false) || $smarty.session.tad_web_adm|default:false || (isset($act.cate.CateID) && isset($smarty.session.isAssistant.act) && $act.cate.CateID == $smarty.session.isAssistant.act)}>
                                <a href="schedule.php?WebID=<{$WebID|default:''}>&op=edit_form&ScheduleID=<{$act.ScheduleID}>" class="text-warning" title="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i><span class="visually-hidden">edit</span></a>
                                <a href="javascript:delete_schedule_func(<{$act.ScheduleID}>);" class="text-danger" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-trash" aria-hidden="true"></i><span class="visually-hidden">delete</span></a>
                            <{/if}>
                        </span>
                    </div>
                    <div class="table-responsive">
                        <{$act.schedule}>
                    </div>
                </div>
            <{else}>
                <div class="tw-section-heading">
                    <h3 class="h5 mb-0"><{$smarty.const._MD_TCW_SCHEDULE_OTHER_LIST}></h3>
                </div>
                <div class="tw-rank-item mb-2">
                    <div class="tw-rank-left">
                        <{if $act.cate}><a href="schedule.php?WebID=<{$act.WebID}>&CateID=<{$act.CateID}>" class="tw-pill"><{$act.cate.CateName|escape:'html'}></a><{/if}>
                        <{if $act.ScheduleName}><a href="schedule.php?WebID=<{$act.WebID}>&ScheduleID=<{$act.ScheduleID}>" class="fw-semibold text-decoration-none"><{$act.ScheduleName|escape:'html'}></a><{/if}>
                    </div>
                    <span class="tw-inline-tools">
                        <a href="<{$xoops_url}>/modules/tad_web/plugins/schedule/pdf.php?WebID=<{$WebID|default:''}>&ScheduleID=<{$act.ScheduleID}>" class="text-success" title="PDF"><i class="fa fa-download" aria-hidden="true"></i><span class="visually-hidden">download pdf</span></a>
                        <{if ($WebID|default:false && $isMyWeb|default:false) || $smarty.session.tad_web_adm|default:false || (isset($act.cate.CateID) && isset($smarty.session.isAssistant.act) && $act.cate.CateID == $smarty.session.isAssistant.act)}>
                            <a href="schedule.php?WebID=<{$WebID|default:''}>&op=edit_form&ScheduleID=<{$act.ScheduleID}>" class="text-warning" title="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i><span class="visually-hidden">edit</span></a>
                            <a href="javascript:delete_schedule_func(<{$act.ScheduleID}>);" class="text-danger" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-trash" aria-hidden="true"></i><span class="visually-hidden">delete</span></a>
                        <{/if}>
                    </span>
                </div>
            <{/if}>
        <{/foreach}>
    <{/if}>

    <div class="tw-footer-actions">
        <{if $isMyWeb|default:false and $WebID|default:false}>
            <a href="schedule.php?WebID=<{$WebID|default:''}>&op=edit_form" class="btn btn-info btn-sm"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ADD}><{$smarty.const._MD_TCW_SCHEDULE_SHORT}></a>
        <{/if}>
    </div>
<{/if}>
