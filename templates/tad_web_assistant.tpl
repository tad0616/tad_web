<div class="mod-tad-web">
<{if $isMyWeb|default:false}>
    <script type="text/javascript">
        $(document).ready(function() {
            var plugin="<{$plugin|default:''}>";
            if(plugin!=''){
                $.post("<{$xoops_url}>/modules/tad_web/ajax.php", { op: 'get_cate_options', plugin: $('#plugin').val(), WebID: '<{$WebID|default:''}>'}, function(data){
                    $('#CateID').html(data);
                });

                $('#CateID').show();
            }

            $("#plugin").on('change', function(event) {
                $.post("<{$xoops_url}>/modules/tad_web/ajax.php", { op: 'get_cate_options', plugin: $('#plugin').val(), WebID: '<{$WebID|default:''}>'}, function(data){
                    $('#CateID').html(data);
                });

                $('#CateID').show();

                if($("#CateID").val()!=''){
                    $('#submit').show();
                }else{
                    $('#submit').hide();
                }
            });

            $("#CateID").on('change', function(event) {
                if($("#CateID").val()!=''){
                    $('#submit').show();
                }else{
                    $('#submit').hide();
                }
            });
        });
    </script>

    <div class="tw-front-header">
        <h2 class="tw-front-title">
            <i class="fa fa-user-check" aria-hidden="true"></i>
            <{$smarty.const._MD_TCW_CATE_SET_ASSISTANT}>
        </h2>
    </div>

    <div class="tw-card">
        <form action="assistant.php" method="post" id="myForm" enctype="multipart/form-data">
            <div class="tw-soft-panel">
                <div class="row g-2 align-items-center">
                    <div class="col-md-3">
                        <select name="MemID" class="form-select" id="MemID" aria-label="Member">
                            <{foreach from=$AllMems item=mem}>
                                <option value="<{$mem.MemID}>">(<{$mem.MemNum}>) <{$mem.MemName|escape:'html'}></option>
                            <{/foreach}>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="plugin" class="form-select" id="plugin" aria-label="Plugin">
                            <option value=""><{$smarty.const._MD_TCW_CATE_PLUGIN_TITLE}></option>
                            <{foreach from=$plugin_menu_var key=plugin_name item=plugin_data}>
                                <{if $plugin_data.assistant|default:''=="1"}>
                                    <option value="<{$plugin_name|default:''}>" <{if $plugin_name==$plugin}>selected<{/if}>><{$plugin_data.title|escape:'html'}></option>
                                <{/if}>
                            <{/foreach}>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="CateID" class="form-select" id="CateID" aria-label="Category" style="display:none;"></select>
                    </div>
                    <div class="col-md-3">
                        <input type="hidden" name="plugin" value="<{$plugin|default:''}>">
                        <input type="hidden" name="WebID" value="<{$WebID|default:''}>">
                        <input type="hidden" name="op" value="save_assistant">
                        <button type="submit" id="submit" class="btn btn-primary w-100" style="display:none;">
                            <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_CATE_SET_ASSISTANT}>
                        </button>
                    </div>
                </div>
            </div>

            <{if $all_assistant|default:false}>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th scope="col"><{$smarty.const._MD_TCW_CATE_SET_ASSISTANT}></th>
                                <th scope="col"><{$smarty.const._MD_TCW_CATE_PLUGIN_TITLE}></th>
                                <th scope="col"><{$smarty.const._MD_TCW_CATE_TOOLS}></th>
                                <th scope="col" class="text-end"><{$smarty.const._TAD_FUNCTION}></th>
                            </tr>
                        </thead>
                        <tbody>
                            <{foreach from=$all_assistant item=assistant}>
                                <tr <{if $assistant.ColName==$plugin|default:''}>class="table-success"<{/if}>>
                                    <td>
                                        <a href="aboutus.php?WebID=<{$WebID|default:''}>&op=show_stu&CateID=<{$assistant.mem.CateID}>&MemID=<{$assistant.AssistantID}>" class="fw-semibold">
                                            (<{$assistant.mem.MemNum}>) <{$assistant.mem.MemName|escape:'html'}>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="<{$assistant.plugin.url}>"><{$assistant.plugin.title|escape:'html'}></a>
                                    </td>
                                    <td>
                                        <span class="tw-pill"><{$assistant.CateName|escape:'html'}></span>
                                    </td>
                                    <td class="text-end">
                                        <a href="javascript:delete_assistant_func('<{$assistant.CateID}>');" class="btn btn-danger btn-sm">
                                            <i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}>
                                        </a>
                                    </td>
                                </tr>
                            <{/foreach}>
                        </tbody>
                    </table>
                </div>
            <{/if}>
        </form>
    </div>
<{/if}>
</div>
