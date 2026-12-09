<div class="container-fluid mod-tad-web-adm">
    <script type="text/javascript">
        $(document).ready(function() {
            $('#sort').sortable({ opacity: 0.6, cursor: 'move', update: function() {
                var order = $(this).sortable('serialize');
                $.post('save_sort.php?op=plugin', order, function(theResponse){
                    $('#save_msg').html(theResponse);
                });
            }});
        });
    </script>

    <div class="tw-page-header">
        <div class="tw-page-title-group">
            <h1 class="tw-page-title">
                <i class="fa fa-sliders" aria-hidden="true"></i>
                <{$smarty.const._MD_TCW_FCNCTION_SETUP}>
            </h1>
            <p class="tw-page-subtitle" id="save_msg" aria-live="polite"><{$smarty.const._TAD_SORTABLE}></p>
        </div>
    </div>

    <form action="setup.php" method="post" enctype="multipart/form-data">
        <div class="tw-table-wrap" tabindex="0" role="region" aria-label="<{$smarty.const._MD_TCW_FCNCTION_SETUP}>">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col"><{$smarty.const._MD_TCW_CATE_PLUGIN_ENABLE}></th>
                        <th scope="col"><{$smarty.const._MD_TCW_CATE_PLUGIN_TITLE}></th>
                        <th scope="col"><{$smarty.const._MD_TCW_CATE_PLUGIN_NEW_NAME}></th>
                        <th scope="col" colspan="2"><{$smarty.const._MD_TCW_CATE_PLUGIN_IN_FRONTPAGE}></th>
                    </tr>
                </thead>
                <tbody id="sort">
                    <{foreach from=$plugins item=plugin}>
                        <tr id="tr_<{$plugin.dirname}>">
                            <td>
                                <span class="tw-drag-handle me-1" title="<{$smarty.const._TAD_SORTABLE}>">
                                    <i class="fa fa-grip-vertical" aria-hidden="true"></i>
                                </span>
                                <code><{$plugin.dirname|escape:'html'}></code>
                            </td>
                            <td class="fw-semibold"><{$plugin.config.name|escape:'html'}></td>
                            <td>
                                <input type="text" name="plugin_name[<{$plugin.dirname}>]" value="<{if $plugin.db.PluginTitle|default:false}><{$plugin.db.PluginTitle|escape:'html'}><{else}><{$plugin.config.name|escape:'html'}><{/if}>" class="form-control" style="max-width: 220px;" aria-label="<{$plugin.dirname|escape:'html'}> <{$smarty.const._MD_TCW_CATE_PLUGIN_NEW_NAME}>">
                            </td>
                            <td>
                                <{if $plugin.config.common==1}>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="plugin_display_<{$plugin.dirname}>" name="plugin_display[<{$plugin.dirname}>]" value="1" <{if $web_plugin_display_arr=="" or isset($web_plugin_display_map[$plugin.dirname])}>checked<{/if}>>
                                        <label class="form-check-label" for="plugin_display_<{$plugin.dirname}>"><{$smarty.const._TAD_ENABLE}></label>
                                    </div>
                                <{else}>
                                    <input type="hidden" name="plugin_display[<{$plugin.dirname}>]" value="0">
                                <{/if}>
                            </td>
                            <td>
                                <{if $plugin.config.limit!=''}>
                                    <input type="text" name="plugin_limit[<{$plugin.dirname}>]" value="<{if $plugin.limit|default:false}><{$plugin.limit}><{else}><{$plugin.config.limit}><{/if}>" class="form-control" style="width: 80px;" aria-label="<{$plugin.dirname|escape:'html'}> limit">
                                <{else}>
                                    <input type="hidden" name="plugin_limit[<{$plugin.dirname}>]" value="none">
                                <{/if}>
                            </td>
                        </tr>
                    <{/foreach}>
                </tbody>
            </table>
        </div>

        <div class="tw-form-footer">
            <input type="hidden" name="op" value="save_plugins">
            <button type="submit" class="btn btn-primary">
                <i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}>
            </button>
        </div>
    </form>
</div>
