<div class="mod-tad-web">
<{if $isMyWeb|default:false}>
    <{if $op=="delete_tad_web_chk"}>
        <div class="tw-card">
            <div class="tw-front-header">
                <h2 class="tw-front-title text-danger">
                    <i class="fa fa-triangle-exclamation" aria-hidden="true"></i>
                    <{$smarty.const._MD_TCW_WILL_DEL}>
                </h2>
            </div>
            <form action="config.php" method="post" class="myForm">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th scope="col"><{$smarty.const._MD_TCW_CATE_PLUGIN_TITLE}></th>
                                <th scope="col" class="text-center"><{$smarty.const._MD_TCW_PLUGIN_TOTAL}></th>
                            </tr>
                        </thead>
                        <tbody>
                            <{foreach from=$plugins item=plugin}>
                                <tr>
                                    <td>
                                        <a href="<{$plugin.dirname}>.php?WebID=<{$WebID|default:''}>" target="_blank"><{$plugin.PluginTitle|escape:'html'}></a>
                                    </td>
                                    <td class="text-center">
                                        <a href="<{$plugin.dirname}>.php?WebID=<{$WebID|default:''}>" target="_blank"><{$plugin.total}></a>
                                    </td>
                                </tr>
                            <{/foreach}>
                        </tbody>
                    </table>
                </div>
                <input type="hidden" name="op" value="delete_tad_web">
                <input type="hidden" name="WebID" value="<{$WebID|default:''}>">
                <div class="tw-action-bar justify-content-center">
                    <button type="submit" class="btn btn-danger"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._MD_TCW_DELETE}></button>
                </div>
            </form>
        </div>
    <{else}>
        <script type="text/javascript" src="<{$xoops_url}>/modules/tadtools/jqueryCookie/jquery.cookie.js"></script>
        <script type="text/javascript">
            $(document).ready(function() {
                $("#tad_web_config_tabs").tabs({
                    active   : $.cookie('activetab'),
                    activate : function( event, ui ){
                        $.cookie( 'activetab', ui.newTab.index(),{
                            expires : 30
                        });
                    }
                });

                $('#sort').sortable({ opacity: 0.6, cursor: 'move', update: function() {
                    var order = $(this).sortable('serialize');
                    $.post('save_sort.php?WebID=<{$WebID|default:''}>', order, function(theResponse){
                        $('#save_msg').html(theResponse);
                    });
                }
                });
            });
        </script>




        <div id="ConfigTab">
            <ul class="resp-tabs-list vert">
                <li><{$smarty.const._MD_TCW_TOOLS}></li>
                <li><{$smarty.const._MD_TCW_PLUGIN_TOOLS}></li>
                <li><{$smarty.const._MD_TCW_HEAD_TOOLS}></li>
                <li><{$smarty.const._MD_TCW_LOGO_TOOLS}></li>
                <li><{$smarty.const._MD_TCW_BG_TOOLS}></li>
                <li><{$smarty.const._MD_TCW_COLOR_TOOLS}></li>
                <li><{$smarty.const._MD_TCW_ADMIN_SETUP}></li>
            </ul>
            <div class="resp-tabs-container vert">

                <div>
                    <{include file="$xoops_rootpath/modules/tad_web/templates/tad_web_config_tab_1.tpl"}>
                </div>

                <div>
                    <{include file="$xoops_rootpath/modules/tad_web/templates/tad_web_config_tab_2.tpl"}>
                </div>

                <div>
                    <{include file="$xoops_rootpath/modules/tad_web/templates/tad_web_config_tab_3.tpl"}>
                </div>

                <div>
                    <{include file="$xoops_rootpath/modules/tad_web/templates/tad_web_config_tab_4.tpl"}>
                </div>

                <div>
                    <{include file="$xoops_rootpath/modules/tad_web/templates/tad_web_config_tab_5.tpl"}>
                </div>

                <div>
                    <{include file="$xoops_rootpath/modules/tad_web/templates/tad_web_config_tab_6.tpl"}>
                </div>

                <div>
                    <{include file="$xoops_rootpath/modules/tad_web/templates/tad_web_config_tab_7.tpl"}>
                </div>
            </div>
        </div>
    <{/if}>
<{/if}>
</div>