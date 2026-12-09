<{if $homework_data|default:false}>
    <{if $web_display_mode=='index' and $homework_data|default:false}>
        <div class="tw-section-heading">
            <{if "$xoops_rootpath/uploads/tad_web/0/image/`$dirname`.png"|file_exists}>
                <a href="<{$xoops_url}>/modules/tad_web/<{$dirname|default:''}>.php"><img src="<{$xoops_url}>/uploads/tad_web/0/image/<{$dirname|default:''}>.png" alt="<{$homework.PluginTitle|default:''|escape:'html'}>"></a>
            <{else}>
                <h3><a href="<{$xoops_url}>/modules/tad_web/homework.php" class="text-decoration-none"><{$homework.PluginTitle|default:''|escape:'html'}></a></h3>
            <{/if}>
        </div>
    <{elseif $web_display_mode=='index_plugin'}>
        <div class="tw-front-header">
            <h2 class="tw-front-title"><a href="<{$xoops_url}>/modules/tad_web/" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$homework.PluginTitle|default:''|escape:'html'}></h2>
        </div>
    <{elseif $web_display_mode=='home_plugin'}>
        <div class="tw-front-header">
            <h2 class="tw-front-title"><a href="index.php?WebID=<{$WebID|default:''}>" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$homework.PluginTitle|default:''|escape:'html'}></h2>
        </div>
    <{/if}>

    <{if $WebID|default:false}>
        <ul class="tw-rank-list">
            <{foreach from=$homework_data key=i item=homework}>
                <{if $homework.HomeworkPostDateTS > $nowTS}>
                    <li class="tw-rank-item">
                        <div class="tw-rank-left">
                            <{if ($WebID|default:false && $isMyWeb|default:false) || $smarty.session.tad_web_adm|default:false || (isset($homework.cate.CateID) && isset($smarty.session.isAssistant.homework) && $homework.cate.CateID == $smarty.session.isAssistant.homework)}>
                                <a href="homework.php?WebID=<{$homework.WebID}>&HomeworkID=<{$homework.HomeworkID}>" class="text-muted fw-semibold"><{$homework.toCal}> (<{$homework.Week}>) <{$smarty.const._MD_TCW_HOMEWORK}></a>
                                <span class="tw-inline-tools">
                                    <a href="homework.php?WebID=<{$homework.WebID}>&op=edit_form&HomeworkID=<{$homework.HomeworkID}>" class="text-warning" title="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i><span class="visually-hidden">edit</span></a>
                                    <a href="javascript:delete_homework_func(<{$homework.HomeworkID}>);" class="text-danger" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-trash" aria-hidden="true"></i><span class="visually-hidden">delete</span></a>
                                </span>
                            <{else}>
                                <span><{$homework.toCal}> (<{$homework.Week}>) <{$smarty.const._MD_TCW_HOMEWORK}></span>
                            <{/if}>
                        </div>
                        <span class="tw-pill tw-pill-muted"><{$homework.display_at}></span>
                    </li>
                <{elseif $homework.toCal == $today && $homework.HomeworkPostDateTS < $nowTS}>
                    <li class="tw-card mb-2">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <h3 class="h5 mb-0 fw-bold">
                                <a href="homework.php?WebID=<{$WebID|default:''}>&HomeworkID=<{$homework.HomeworkID}>" class="text-decoration-none"><{$homework.toCal}> (<{$homework.Week}>) <{$smarty.const._MD_TCW_HOMEWORK}></a>
                            </h3>
                            <{if ($WebID|default:false && $isMyWeb|default:false) || $smarty.session.tad_web_adm|default:false || (isset($homework.cate.CateID) && isset($smarty.session.isAssistant.homework) && $homework.cate.CateID == $smarty.session.isAssistant.homework)}>
                                <span class="tw-inline-tools">
                                    <a href="homework.php?WebID=<{$WebID|default:''}>&op=edit_form&HomeworkID=<{$homework.HomeworkID}>" class="text-warning" title="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i><span class="visually-hidden">edit</span></a>
                                    <a href="javascript:delete_homework_func(<{$homework.HomeworkID}>);" class="text-danger" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-trash" aria-hidden="true"></i><span class="visually-hidden">delete</span></a>
                                </span>
                            <{/if}>
                        </div>

                        <div class="tw-soft-panel mb-0">
                            <{if $homework.HomeworkContent|default:false}>
                                <{$homework.HomeworkContent}>
                            <{else}>
                                <div class="row g-3">
                                    <{if $homework.today_homework|default:false}>
                                        <div class="col-md-<{$homework.ColWidth}>">
                                            <div class="pb-2 mb-2 border-bottom">
                                                <img alt="<{$smarty.const._MD_TCW_HOMEWORK_TODAY_WORK}>" src="<{$xoops_url}>/modules/tad_web/images/today_homework.png" class="img-fluid">
                                            </div>
                                            <{$homework.today_homework}>
                                        </div>
                                    <{/if}>
                                    <{if $homework.bring|default:false}>
                                        <div class="col-md-<{$homework.ColWidth}>">
                                            <div class="pb-2 mb-2 border-bottom">
                                                <img alt="<{$smarty.const._MD_TCW_HOMEWORK_BRING}>" src="<{$xoops_url}>/modules/tad_web/images/bring.png" class="img-fluid">
                                            </div>
                                            <{$homework.bring}>
                                        </div>
                                    <{/if}>
                                    <{if $homework.teacher_say|default:false}>
                                        <div class="col-md-<{$homework.ColWidth}>">
                                            <div class="pb-2 mb-2 border-bottom">
                                                <img alt="<{$smarty.const._MD_TCW_HOMEWORK_TEACHER_SAY}>" src="<{$xoops_url}>/modules/tad_web/images/teacher_say.png" class="img-fluid">
                                            </div>
                                            <{$homework.teacher_say}>
                                        </div>
                                    <{/if}>
                                </div>
                                <{if $homework.other|default:false}>
                                    <div class="alert alert-info mt-3 mb-0"><{$homework.other}></div>
                                <{/if}>
                            <{/if}>
                        </div>
                    </li>
                <{else}>
                    <li class="tw-rank-item">
                        <div class="tw-rank-left">
                            <a href="homework.php?WebID=<{$homework.WebID}>&HomeworkID=<{$homework.HomeworkID}>" class="fw-semibold text-decoration-none"><{$homework.toCal}> (<{$homework.Week}>) <{$smarty.const._MD_TCW_HOMEWORK}></a>
                        </div>
                        <{if ($WebID|default:false && $isMyWeb|default:false) || $smarty.session.tad_web_adm|default:false || (isset($homework.cate.CateID) && isset($smarty.session.isAssistant.homework) && $homework.cate.CateID == $smarty.session.isAssistant.homework)}>
                            <span class="tw-inline-tools">
                                <a href="homework.php?WebID=<{$homework.WebID}>&op=edit_form&HomeworkID=<{$homework.HomeworkID}>" class="text-warning" title="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i><span class="visually-hidden">edit</span></a>
                                <a href="javascript:delete_homework_func(<{$homework.HomeworkID}>);" class="text-danger" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-trash" aria-hidden="true"></i><span class="visually-hidden">delete</span></a>
                            </span>
                        <{/if}>
                    </li>
                <{/if}>
            <{/foreach}>
        </ul>
    <{else}>
        <div class="table-responsive">
            <table class="footable table common_table">
                <thead>
                    <tr>
                        <th scope="col" data-class="expand"><{$smarty.const._MD_TCW_HOMEWORK}></th>
                        <{if $web_display_mode=="index" or $web_display_mode=="index_plugin"}>
                            <th scope="col" data-hide="phone" class="common_team text-center">
                                <{$smarty.const._MD_TCW_TEAMID}>
                            </th>
                        <{/if}>
                    </tr>
                </thead>
                <tbody>
                    <{foreach from=$homework_data item=homework}>
                        <tr>
                            <td>
                                <a href="homework.php?WebID=<{$homework.WebID}>&HomeworkID=<{$homework.HomeworkID}>" class="fw-semibold"><{$homework.WebName|escape:'html'}> <{$homework.toCal}> (<{$homework.Week}>) <{$smarty.const._MD_TCW_HOMEWORK}></a>
                                <{if ($WebID|default:false && $isMyWeb|default:false) || $smarty.session.tad_web_adm|default:false || (isset($homework.cate.CateID) && isset($smarty.session.isAssistant.homework) && $homework.cate.CateID == $smarty.session.isAssistant.homework)}>
                                    <span class="tw-inline-tools">
                                        <a href="homework.php?WebID=<{$homework.WebID}>&op=edit_form&HomeworkID=<{$homework.HomeworkID}>" class="text-warning" title="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i><span class="visually-hidden">edit</span></a>
                                        <a href="javascript:delete_homework_func(<{$homework.HomeworkID}>);" class="text-danger" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-trash" aria-hidden="true"></i><span class="visually-hidden">delete</span></a>
                                    </span>
                                <{/if}>
                            </td>
                            <{if $web_display_mode=="index" or $web_display_mode=="index_plugin"}>
                                <td class="text-center common_team_content">
                                    <{$homework.WebTitle}>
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
    <{/if}>

    <div class="tw-footer-actions">
        <{if $web_display_mode=='index'}>
            <a href="homework.php" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_HOMEWORK_SHORT}></a>
        <{elseif $web_display_mode=='home' or $HomeworkDefCateID|default:false}>
            <a href="homework.php?WebID=<{$WebID|default:''}>" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_HOMEWORK_SHORT}></a>
        <{/if}>

        <{if $isMyWeb|default:false and $WebID|default:false}>
            <a href="homework.php?WebID=<{$WebID|default:''}>&op=edit_form" class="btn btn-info btn-sm"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ADD}><{$smarty.const._MD_TCW_HOMEWORK_SHORT}></a>
        <{/if}>
    </div>
<{/if}>
