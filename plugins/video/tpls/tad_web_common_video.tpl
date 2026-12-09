<{if $web_display_mode=='index' and $video_data|default:false}>
    <div class="tw-section-heading">
        <{if "$xoops_rootpath/uploads/tad_web/0/image/`$dirname`.png"|file_exists}>
            <a href="<{$xoops_url}>/modules/tad_web/<{$dirname|default:''}>.php"><img src="<{$xoops_url}>/uploads/tad_web/0/image/<{$dirname|default:''}>.png" alt="<{$video.PluginTitle|default:''|escape:'html'}>"></a>
        <{else}>
            <h3><a href="<{$xoops_url}>/modules/tad_web/video.php" class="text-decoration-none"><{$video.PluginTitle|default:''|escape:'html'}></a></h3>
        <{/if}>
    </div>
<{elseif $web_display_mode=='index_plugin'}>
    <div class="tw-front-header">
        <h2 class="tw-front-title"><a href="<{$xoops_url}>/modules/tad_web/" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$video.PluginTitle|default:''|escape:'html'}></h2>
    </div>
<{elseif $web_display_mode=='home_plugin'}>
    <div class="tw-front-header">
        <h2 class="tw-front-title"><a href="index.php?WebID=<{$WebID|default:''}>" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$video.PluginTitle|default:''|escape:'html'}></h2>
    </div>
<{/if}>

<{if $video_data|default:false}>
    <{if $isMyWeb|default:false}>
        <script type="text/javascript">
            $(document).ready(function(){
                $('#sort').sortable({ opacity: 0.6, cursor: 'move', update: function() {
                    var order = $(this).sortable('serialize');
                    $.post('<{$xoops_url}>/modules/tad_web/plugins/video/save_sort.php', order, function(theResponse){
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
                    <th scope="col" data-hide="phone" style="width:180px;" class="text-center"><{$smarty.const._MD_TCW_VIDEO_SHORT}></th>
                    <th scope="col" data-class="expand"><{$smarty.const._MD_TCW_VIDEONAME}></th>
                </tr>
            </thead>
            <tbody id="sort">
                <{foreach from=$video_data item=video name=v}>
                    <tr id="VideoID_<{$video.VideoID}>">
                        <td style="width: 200px;">
                            <a href="video.php?WebID=<{$video.WebID}>&VideoID=<{$video.VideoID}>">
                                <img src="https://i3.ytimg.com/vi/<{$video.VideoPlace|escape:'url'}>/0.jpg" class="img-fluid rounded" style="width: 100%;" alt="<{$video.VideoName|escape:'html'}>" title="<{$video.VideoName|escape:'html'}>">
                            </a>

                            <{if $web_display_mode=="index" or $web_display_mode=="index_plugin"}>
                                <div class="text-center common_team_content mt-1">
                                    <{$video.WebTitle}>
                                </div>
                            <{/if}>
                        </td>

                        <td>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <span class="tw-pill tw-pill-accent"><{$smarty.foreach.v.iteration}></span>
                                <span class="tw-pill tw-pill-muted"><{$video.VideoDate}></span>
                                <{if isset($video.cate.CateID)}>
                                    <a href="video.php?WebID=<{$video.WebID}>&CateID=<{$video.cate.CateID}>" class="tw-pill"><{$video.cate.CateName|escape:'html'}></a>
                                <{/if}>
                                <a href="video.php?WebID=<{$video.WebID}>&VideoID=<{$video.VideoID}>" class="fw-bold fs-6"><{$video.VideoName|escape:'html'}></a>
                                <{if ($WebID|default:false && $isMyWeb|default:false) || $smarty.session.tad_web_adm|default:false || (isset($video.cate.CateID) && isset($smarty.session.isAssistant.video) && $video.cate.CateID == $smarty.session.isAssistant.video)}>
                                    <span class="tw-inline-tools">
                                        <a href="video.php?WebID=<{$video.WebID}>&op=edit_form&VideoID=<{$video.VideoID}>" class="text-warning" title="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i><span class="visually-hidden">edit</span></a>
                                        <a href="javascript:delete_video_func(<{$video.VideoID}>);" class="text-danger" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-trash" aria-hidden="true"></i><span class="visually-hidden">delete</span></a>
                                    </span>
                                <{/if}>
                            </div>
                            <{if $video.VideoDesc|default:false}>
                                <p class="mb-0 text-muted" style="line-height: 1.65;"><{$video.VideoDesc|escape:'html'|nl2br}></p>
                            <{/if}>
                        </td>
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
            <a href="video.php" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_VIDEO_SHORT}></a>
        <{elseif $web_display_mode=='home' or $VideoDefCateID|default:false}>
            <a href="video.php?WebID=<{$WebID|default:''}>" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_VIDEO_SHORT}></a>
        <{/if}>

        <{if $isMyWeb|default:false and $WebID|default:false}>
            <a href="video.php?WebID=<{$WebID|default:''}>&op=edit_form" class="btn btn-info btn-sm"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ADD}><{$smarty.const._MD_TCW_VIDEO_SHORT}></a>
        <{/if}>
    </div>
<{/if}>
