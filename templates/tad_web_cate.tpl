<div class="mod-tad-web">
<script type="text/javascript">
    $(document).ready(function(){
        $('#sort').sortable({ opacity: 0.6, cursor: 'move', update: function() {
            var order = $(this).sortable('serialize');
            $.post('save_cate_sort.php', order, function(theResponse){
                $('#save_msg').html(theResponse);
            });
        }});

        $(".act").on('change', function() {
            var this_op=$(this).val();
            var cate_id=$(this).attr("id");
            if(this_op=="rename"){
                $("#new_name_col"+cate_id).show();
                $("#move2"+cate_id).hide();
                $("#del_alert"+cate_id).hide();
                $("#set_assistant"+cate_id).hide();
                $("#set_power"+cate_id).hide();
            }else if(this_op=="delete" || this_op=="move"){
                $("#new_name_col"+cate_id).hide();
                $("#move2"+cate_id).show();
                $("#del_alert"+cate_id).hide();
                $("#set_assistant"+cate_id).hide();
                $("#set_power"+cate_id).hide();
            }else if(this_op=="del_all"){
                $("#new_name_col"+cate_id).hide();
                $("#move2"+cate_id).hide();
                $("#del_alert"+cate_id).show();
                $("#set_assistant"+cate_id).hide();
                $("#set_power"+cate_id).hide();
            }else if(this_op=="set_assistant"){
                $("#new_name_col"+cate_id).hide();
                $("#move2"+cate_id).hide();
                $("#del_alert"+cate_id).hide();
                $("#set_assistant"+cate_id).show();
                $("#set_power"+cate_id).hide();
            }else if(this_op=="power"){
                $("#new_name_col"+cate_id).hide();
                $("#move2"+cate_id).hide();
                $("#del_alert"+cate_id).hide();
                $("#set_assistant"+cate_id).hide();
                $("#set_power"+cate_id).show();
            }else{
                $("#new_name_col"+cate_id).hide();
                $("#move2"+cate_id).hide();
                $("#del_alert"+cate_id).hide();
                $("#set_assistant"+cate_id).hide();
                $("#set_power"+cate_id).hide();
            }
        });
    });
</script>

<div class="tw-front-header">
    <h2 class="tw-front-title">
        <i class="fa fa-folder-open" aria-hidden="true"></i>
        <a href="<{$plugin.url}>"><{$plugin.title|escape:'html'}></a><{$smarty.const._MD_TCW_CATE_TOOLS}>
    </h2>
</div>

<{if $cate_arr|default:false}>
    <form action="cate.php" method="post" id="myForm" enctype="multipart/form-data" role="form" class="form-horizontal">
        <{$cate_menu_form|default:''}>
        <hr>

        <{if $isMyWeb|default:false and $WebID|default:false}>
            <div class="form-group row mb-3">
                <label class="col-md-3 col-form-label text-sm-right text-sm-end control-label">
                    <{$plugin.title|escape:'html'}><{$smarty.const._MD_TCW_NEW_CATE}>
                </label>
                <div class="col-md-4">
                    <input type="text" name="newCateName" id="newCateName" class="form-control">
                </div>
            </div>
        <{/if}>

        <{if $cate_opt_arr|default:false}>
            <div class="alert alert-info"><{$smarty.const._MD_TCW_CATE_NOTE}></div>
            <div id="save_msg"></div>
            <div id="sort">
                <{foreach from=$cate_opt_arr key=i item=cate}>
                    <div class="form-group row mb-3" id="CateID_<{$cate.CateID}>">
                        <label class="col-md-4 col-form-label control-label">
                            <img src="<{$xoops_url}>/modules/tadtools/treeTable/images/updown_s.png" style="cursor: s-resize;margin:0px 4px;" alt="<{$smarty.const._TAD_SORTABLE}>" title="<{$smarty.const._TAD_SORTABLE}>">
                            <span class="fa-stack fa-1x text-default float-start">
                                <i class="fa fa-circle fa-stack-2x"></i>
                                <i class="fa fa-inverse fa-stack-1x"><{$cate.CateSort}></i>
                            </span>
                            <{if $cate.CateEnable=='1'}>
                                <span class="text-success"><i class="fa fa-check-circle" aria-hidden="true" data-bs-toggle="tooltip" title="<{$smarty.const._MD_TCW_CATE_ENABLED}>"></i></span>
                            <{else}>
                                <span class="text-danger"><i class="fa fa-times-circle" aria-hidden="true" data-bs-toggle="tooltip" title="<{$smarty.const._MD_TCW_CATE_UNABLED}>"></i></span>
                            <{/if}>

                            <{if $cate.assistant.MemName|default:false}>
                                <i class="fa fa-male" alt="<{$cate.assistant.MemName|escape:'html'}>" title="<{$cate.assistant.MemName|escape:'html'}>"></i>
                            <{/if}>

                            <{if $cate.ColName=="aboutus"}>
                                <i class="fa fa-link"></i><span class="sr-only visually-hidden">class cate</span>
                            <{/if}>

                            <{if $cate.power=='users'}>
                                <span class="badge badge-success bg-success"><{$smarty.const._MD_TCW_POWER_FOR_USERS}></span>
                            <{elseif $cate.power=='web_users'}>
                                <span class="badge badge-warning bg-warning"><{$smarty.const._MD_TCW_POWER_FOR_WEB_USERS}></span>
                            <{elseif $cate.power=='web_admin'}>
                                <span class="badge badge-danger bg-danger"><{$smarty.const._MD_TCW_POWER_FOR_WEB_ADMIN}></span>
                            <{else}>
                                <span class="badge badge-success bg-success"><{$smarty.const._MD_TCW_POWER_FOR_ALL}></span>
                            <{/if}>

                            <div>
                                <a href="<{$ColName|default:''}>.php?WebID=<{$WebID|default:''}>&CateID=<{$cate.CateID}>" <{if $cate.ColName=="aboutus"}>style="color: #a0062c;"<{/if}>><{$cate.CateName|escape:'html'}></a>
                            </div>
                        </label>

                        <div class="col-md-4">
                            <select name="act[<{$cate.CateID}>]" id="<{$cate.CateID}>" class="form-control act">
                                <option value=""><{$smarty.const._MD_TCW_CATE_NONE_OPT}><{$smarty.const._MD_TCW_CATE_DATA_AMOUNT1}><{$cate.counter}><{$smarty.const._MD_TCW_CATE_DATA_AMOUNT2}></option>
                                <option value="move"><{$smarty.const._MD_TCW_CATE_MOVE}></option>
                                <option value="rename"><{$smarty.const._MD_TCW_CATE_MODIFY}></option>
                                <option value="delete"><{$smarty.const._MD_TCW_DEL_CATE_MOVE_TO}></option>
                                <option value="del_all"><{$smarty.const._MD_TCW_DEL_CATE_ALL}></option>
                                <{if $cate.CateEnable=='1'}>
                                    <option value="unable"><{$smarty.const._MD_TCW_UNABLE_CATE}></option>
                                <{else}>
                                    <option value="enable"><{$smarty.const._MD_TCW_ENABLE_CATE}></option>
                                <{/if}>
                                <{if $plugin.assistant|default:''=='1'}>
                                    <option value="set_assistant"><{$smarty.const._MD_TCW_CATE_SET_ASSISTANT}></option>
                                <{/if}>
                                <option value="power">
                                <{$smarty.const._MD_TCW_CATE_POWER}>
                                [<{if $cate.power=='users'}>
                                    <{$smarty.const._MD_TCW_POWER_FOR_USERS}>
                                <{elseif $cate.power=='web_users'}>
                                    <{$smarty.const._MD_TCW_POWER_FOR_WEB_USERS}>
                                <{elseif $cate.power=='web_admin'}>
                                    <{$smarty.const._MD_TCW_POWER_FOR_WEB_ADMIN}>
                                <{else}>
                                    <{$smarty.const._MD_TCW_POWER_FOR_ALL}>
                                <{/if}>]
                                </option>
                            </select>
                        </div>


                        <div class="col-md-4">
                            <input type="text" name="newName[<{$cate.CateID}>]" value="<{$cate.CateName|escape:'html'}>" id="new_name_col<{$cate.CateID}>" class="validate[required] form-control new_name_col" style="display: none;">
                            <select name="move2[<{$cate.CateID}>]" id="move2<{$cate.CateID}>" class="form-control move2" style="display: none;">
                                <{foreach from=$cate_arr item=other}>
                                    <{if $other.CateID!=$cate.CateID}>
                                        <option value="<{$other.CateID}>"><{$other.CateName|escape:'html'}></option>
                                    <{/if}>
                                <{/foreach}>
                            </select>

                            <div id="del_alert<{$cate.CateID}>" class="del_alert" style="color: red; display: none;">
                                <label class="checkbox">
                                    <input type="checkbox" name="alert[<{$cate.CateID}>]" value="yes">
                                    <{$smarty.const._MD_TCW_DEL_CATE_ALL_ALERT}>
                                </label>
                            </div>

                            <select name="MemID[<{$cate.CateID}>]" id="set_assistant<{$cate.CateID}>" class="form-control set_assistant" style="display: none;">
                                <{foreach from=$students item=mem}>
                                    <option value="<{$mem.MemID}>" <{if $cate.assistant.MemID|default:''==$mem.MemID}>selected<{/if}>><{$mem.CateName|escape:'html'}>(<{$mem.MemSort}>)<{$mem.MemName|escape:'html'}></option>
                                <{/foreach}>
                            </select>

                            <select name="power[<{$cate.CateID}>]" id="set_power<{$cate.CateID}>" class="form-control" style="display: none;">
                                <option value="" <{if $cate.power==''}>selected<{/if}>><{$smarty.const._MD_TCW_POWER_FOR_ALL}></option>
                                <option value="users" <{if $cate.power=='users'}>selected<{/if}>><{$smarty.const._MD_TCW_POWER_FOR_USERS}></option>
                                <option value="web_users" <{if $cate.power=='web_users'}>selected<{/if}>><{$smarty.const._MD_TCW_POWER_FOR_WEB_USERS}></option>
                                <option value="web_admin" <{if $cate.power=='web_admin'}>selected<{/if}>><{$smarty.const._MD_TCW_POWER_FOR_WEB_ADMIN}></option>
                            </select>
                        </div>
                    </div>
                <{/foreach}>
            </div>
        <{/if}>

        <div class="text-center">
            <input type="hidden" name="ColName" value="<{$ColName|default:''}>">
            <input type="hidden" name="WebID" value="<{$WebID|default:''}>">
            <input type="hidden" name="op" value="save_cate">
            <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i>  <{$smarty.const._TAD_SAVE}></button>
        </div>
    </form>
<{else}>
    <div class="jumbotron bg-light p-5 rounded-lg m-3">
        <h2><a href="<{$plugin.url}>"><{$plugin.title|escape:'html'}></a><{$smarty.const._MD_TCW_CATE_NONE}></h2>
        <{if $isMyWeb|default:false and $WebID|default:false}>
            <form action="cate.php" method="post" id="myForm" enctype="multipart/form-data" role="form" class="form-horizontal">
                <div class="form-group row mb-3">
                    <label class="col-md-2 col-form-label text-sm-right text-sm-end control-label">
                        <{$smarty.const._MD_TCW_NEW_CATE}>
                    </label>
                    <div class="col-md-6">
                        <input type="text" name="newCateName" id="newCateName" class="validate[required] form-control">
                    </div>
                    <div class="col-md-4">
                        <input type="hidden" name="ColName" value="<{$ColName|default:''}>">
                        <input type="hidden" name="WebID" value="<{$WebID|default:''}>">
                        <input type="hidden" name="op" value="save_cate">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i>  <{$smarty.const._TAD_SAVE}></button>
                    </div>
                </div>
            </form>
        <{/if}>
    </div>
<{/if}>
</div>


<div class="mod-tad-web">
<script type="text/javascript">
    $(document).ready(function(){
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
            if (window.bootstrap && bootstrap.Tooltip) {
                new bootstrap.Tooltip(el);
            }
        });
    });
</script>