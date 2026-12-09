<{if $web_display_mode=='index' and $calendar_data|default:false}>
    <div class="tw-section-heading">
        <h3><a href="<{$xoops_url}>/modules/tad_web/calendar.php" class="text-decoration-none"><{$calendar.PluginTitle|default:''|escape:'html'}></a></h3>
    </div>
<{elseif $web_display_mode=='index_plugin'}>
    <div class="tw-front-header">
        <h2 class="tw-front-title"><a href="<{$xoops_url}>/modules/tad_web/" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$calendar.PluginTitle|default:''|escape:'html'}></h2>
    </div>
<{/if}>

<div class="tw-card">
    <div id="calendar"></div>
    <{$fullcalendar_code|default:''}>
</div>

<div class="tw-footer-actions">
    <{if $web_display_mode=='index'}>
        <a href="calendar.php" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_CALENDAR_SHORT}></a>
    <{elseif $web_display_mode=='home' or $CalendarDefCateID|default:false}>
        <a href="calendar.php?WebID=<{$WebID|default:''}>" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_CALENDAR_SHORT}></a>
    <{/if}>

    <{if $isMyWeb|default:false and $WebID|default:false}>
        <a href="setup.php?WebID=<{$WebID|default:''}>&plugin=calendar" class="btn btn-success btn-sm"><i class="fa fa-wrench" aria-hidden="true"></i> <{$smarty.const._MD_TCW_SETUP}><{$smarty.const._MD_TCW_CALENDAR_SHORT}></a>
        <a href="calendar.php?WebID=<{$WebID|default:''}>&op=edit_form" class="btn btn-info btn-sm"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ADD}><{$smarty.const._MD_TCW_CALENDAR_SHORT}></a>
    <{/if}>
</div>
