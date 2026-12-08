<{assign var="bc" value=$block.BlockContent}>
<{if $bc.main_data|default:false}>

    <link href="<{$xoops_url}>/modules/tad_web/plugins/schedule/schedule.css" rel="stylesheet">

    <{if $WebID==""}>

        <{if $web_display_mode=='index' or $web_display_mode=='home'}>
            <{include file="$xoops_rootpath/modules/tad_web/templates/tad_web_block_title.tpl"}>
        <{/if}>
        <{assign var="i" value=0}>
        <{assign var="total" value=1}>
        <{foreach item=act from=$bc.main_data}>
            <{if $act.ScheduleDisplay=='1'}>
                <{if $i==0}>
                <div class="row">
                <{/if}>
                    <div class="col-md-3 d-grid gap-2">
                        <a href="schedule.php?WebID=<{$act.WebID}>&ScheduleID=<{$act.ScheduleID}>" class="btn btn-link w-100"><i class="fa fa-table"></i> <{$act.ScheduleName|escape:'html'}>
                        </a>
                    </div>
                <{assign var="i" value=$i+1}>
                <{if $i == 4 || $total==$bc.schedule_amount}>
                    </div>
                    <{assign var="i" value=0}>
                <{/if}>
                <{assign var="total" value=$total+1}>
            <{/if}>
        <{/foreach}>
    <{else}>
        <{foreach item=act from=$bc.main_data}>
            <{if $act.ScheduleDisplay=='1'}>
                <div style="margin: 8px auto;">
                    <h2>
                        <{if $act.cate|default:false}><a href='schedule.php?WebID=<{$act.WebID}>&CateID=<{$act.CateID}>'><{$act.cate.CateName|escape:'html'}></a><{/if}>
                        <{if $act.ScheduleName|default:false}><a href='schedule.php?WebID=<{$act.WebID}>&ScheduleID=<{$act.ScheduleID}>'><{$act.ScheduleName|escape:'html'}></a><{/if}>
                        <a href="<{$xoops_url}>/modules/tad_web/plugins/schedule/pdf.php?WebID=<{$WebID|default:''}>&ScheduleID=<{$act.ScheduleID}>"  class="text-success"><i class="fa fa-download "></i><span class="sr-only visually-hidden">download pdf</span></a>
                        <small>
                        <{*if $act.isCanEdit*}>
                        <{if ($WebID|default:false && $isMyWeb|default:false) || $smarty.session.tad_web_adm|default:false || (isset($act.cate.CateID) && isset($smarty.session.isAssistant.act) && $act.cate.CateID == $smarty.session.isAssistant.act)}>
                            <a href="javascript:delete_schedule_func(<{$act.ScheduleID}>);" class="text-danger"><i class="fa fa-trash"></i><span class="sr-only visually-hidden">delete</span></a>
                            <a href="schedule.php?WebID=<{$WebID|default:''}>&op=edit_form&ScheduleID=<{$act.ScheduleID}>"  class="text-warning"><i class="fa fa-pencil"></i><span class="sr-only visually-hidden">edit</span></a>
                        <{/if}>
                        </small>
                    </h2>
                    <{$act.schedule}>
                </div>
            <{/if}>
        <{/foreach}>
    <{/if}>
    <div style="clear: both;"></div>
<{/if}>
