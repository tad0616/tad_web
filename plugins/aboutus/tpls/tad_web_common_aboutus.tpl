<{if $web_display_mode=='index' and $data}>
    <div class="tw-section-heading">
        <{if "$xoops_rootpath/uploads/tad_web/0/image/`$dirname`.png"|file_exists}>
            <a href="<{$xoops_url}>/modules/tad_web/<{$dirname|default:''}>.php"><img src="<{$xoops_url}>/uploads/tad_web/0/image/<{$dirname|default:''}>.png" alt="<{$aboutus.PluginTitle|default:''|escape:'html'}>"></a>
        <{else}>
            <h3><a href="<{$xoops_url}>/modules/tad_web/aboutus.php" class="text-decoration-none"><{$aboutus.PluginTitle|default:''|escape:'html'}></a></h3>
        <{/if}>
    </div>
<{elseif $web_display_mode=='index_plugin'}>
    <div class="tw-front-header">
        <h2 class="tw-front-title"><a href="<{$xoops_url}>/modules/tad_web/" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$aboutus.PluginTitle|default:''|escape:'html'}></h2>
    </div>
<{elseif $web_display_mode=='home_plugin'}>
    <div class="tw-front-header">
        <h2 class="tw-front-title"><a href="index.php?WebID=<{$WebID|default:''}>" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$aboutus.PluginTitle|default:''|escape:'html'}></h2>
    </div>
<{/if}>

<{if $WebID|default:""=="" and $data|default:false}>
    <{if $_IS_EZCLASS and $web_version=="all"}>
        <{include file="$xoops_rootpath/modules/tad_web/plugins/aboutus/tpls/tad_web_common_aboutus_all.tpl"}>
    <{else}>
        <{if $tad_web_cate|default:false}>
            <script type="text/javascript" src="<{$xoops_url}>/modules/tadtools/jqueryCookie/jquery.cookie.js"></script>
            <script type="text/javascript">
                $(function() {
                    $("#tad_web_cate_tabs").tabs({
                        active   : $.cookie('activetab'),
                        activate : function( event, ui ){
                            $.cookie( 'activetab', ui.newTab.index(),{
                                expires : 30
                            });
                        }
                    });
                });
            </script>

            <div id="tad_web_cate_tabs" class="mb-3">
                <ul>
                    <{foreach from=$tad_web_cate key=i item=cate}>
                        <li><a href="<{$xoops_url}>/modules/tad_web/plugins/aboutus/get_webs.php?CateID=<{$cate.CateID}>"><{$cate.CateName|escape:'html'}></a></li>
                    <{/foreach}>
                </ul>
            </div>
        <{else}>
            <script type="text/javascript">
                $(function() {
                    $.get("<{$xoops_url}>/modules/tad_web/plugins/aboutus/get_webs.php", { CateID: ""},
                    function(data){
                        $('#list_all_web').html(data);
                    });
                });
            </script>
            <div id="list_all_web"></div>
        <{/if}>
        <div class="clearfix"></div>
    <{/if}>

<{elseif $isMyWeb}>
    <div class="alert alert-danger">
        <a href="<{$xoops_url}>/modules/tad_web/admin/main.php?op=create_by_user"><{$smarty.const._MD_TCW_NO_WEB_ADMIN}></a>
    </div>
<{else}>
    <div class="tw-empty-state">
        <{$smarty.const._MD_TCW_NO_WEB}>
    </div>
<{/if}>
