<div class="container-fluid mod-tad-web-adm">
    <{if $now_op=="tad_web_cate_form"}>
        <{$delete_tad_web_cate_func|default:''}>

        <div class="tw-page-header">
            <div class="tw-page-title-group">
                <h1 class="tw-page-title">
                    <i class="fa fa-folder-tree" aria-hidden="true"></i>
                    <{$smarty.const._MA_TADWEB_CATENAME}>
                </h1>
            </div>
        </div>

        <div class="tw-panel">
            <form action="<{$action|default:''}>" method="post" id="myForm" enctype="multipart/form-data">
                <div class="row g-2 align-items-center">
                    <label for="CateName" class="col-md-auto col-form-label mb-0">
                        <{$smarty.const._MA_TADWEB_CATENAME}>
                    </label>
                    <div class="col-md-4">
                        <input type="text" name="CateName" id="CateName" class="form-control validate[required]" value="<{$CateName|default:''|escape:'html'}>" placeholder="<{$smarty.const._MA_TADWEB_CATENAME}>">
                    </div>
                    <div class="col-md-auto">
                        <input type="hidden" name="CateID" value="<{$CateID|default:''}>">
                        <input type="hidden" name="ColName" id="ColName" value="<{$ColName|default:''}>">
                        <input type="hidden" name="ColSN" id="ColSN" value="<{$ColSN|default:''}>">
                        <input type="hidden" name="CateSort" id="CateSort" value="<{$CateSort|default:''}>">
                        <input type="hidden" name="CateEnable" id="CateEnable" value="<{$CateEnable|default:''}>">
                        <input type="hidden" name="op" value="<{$next_op|default:''}>">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <script type="text/javascript" src="<{$xoops_url}>/modules/tad_web/class/tmt_core.js"></script>
        <script type="text/javascript" src="<{$xoops_url}>/modules/tad_web/class/tmt_spry_linkedselect.js"></script>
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

            function getOptions(tabName)
            {
                var values = [];
                var sel = document.getElementById('destination' + tabName);
                for (var i=0, n=sel.options.length;i<n;i++) {
                    if (sel.options[i].value) values.push(sel.options[i].value);
                }
                var hide_id='web_cate_arr_' + tabName;
                document.getElementById(hide_id).value=values.join(',');

                var values2 = [];
                var sel2 = document.getElementById('repository' + tabName);
                for (var i=0, n=sel2.options.length;i<n;i++) {
                    if (sel2.options[i].value) values2.push(sel2.options[i].value);
                }
                var hide_id2='web_cate_blank_arr_' + tabName;
                document.getElementById(hide_id2).value=values2.join(',');
            }
        </script>

        <{if $all_content|default:false}>
            <div id="tad_web_cate_tabs">
                <ul>
                    <{foreach from=$all_content key=i item=cate}>
                        <li><a href="#tabs-<{$i|default:''}>"><{$cate.CateName|escape:'html'}></a></li>
                    <{/foreach}>
                </ul>
                <{foreach from=$all_content key=i item=cate}>
                    <div id="tabs-<{$i|default:''}>">
                        <div class="tw-section-header mt-0 mb-3">
                            <h2 class="tw-section-title"><{$cate.CateName|escape:'html'}></h2>
                            <div class="tw-row-actions">
                                <a href="<{$xoops_url}>/modules/tad_web/admin/cate.php?op=tad_web_cate_form&CateID=<{$cate.CateID}>" class="btn btn-sm btn-warning">
                                    <i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}>
                                </a>
                                <a href="javascript:delete_tad_web_cate_func(<{$cate.CateID}>);" class="btn btn-sm btn-danger">
                                    <i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}>
                                </a>
                            </div>
                        </div>

                        <form action="cate.php" method="post" id="myForm<{$i|default:''}>">
                            <div class="row g-3 align-items-center">
                                <div class="col-md-5">
                                    <select id="repository<{$i|default:''}>" size="12" multiple="multiple" tmt:linkedselect="true" class="form-select" style="height: 260px;" aria-label="Available websites">
                                        <{foreach from=$cate.repository item=opt}>
                                            <{if $opt.WebID|default:false}>
                                                <option value="<{$opt.WebID}>"><{$opt.WebOwner|escape:'html'}> (<{$opt.WebTitle|escape:'html'}>)</option>
                                            <{/if}>
                                        <{/foreach}>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <div class="tw-linked-select-controls">
                                        <button type="button" class="tw-move-btn" onclick="tmt.spry.linkedselect.util.moveOptions('repository<{$i|default:''}>', 'destination<{$i|default:''}>'); getOptions(<{$i|default:''}>);" aria-label="Move right" title="Move right">
                                            <i class="fa fa-arrow-right" aria-hidden="true"></i>
                                        </button>
                                        <button type="button" class="tw-move-btn" onclick="tmt.spry.linkedselect.util.moveOptions('destination<{$i|default:''}>' , 'repository<{$i|default:''}>'); getOptions(<{$i|default:''}>);" aria-label="Move left" title="Move left">
                                            <i class="fa fa-arrow-left" aria-hidden="true"></i>
                                        </button>
                                        <button type="button" class="tw-move-btn" onclick="tmt.spry.linkedselect.util.moveOptionUp('destination<{$i|default:''}>'); getOptions(<{$i|default:''}>);" aria-label="Move up" title="Move up">
                                            <i class="fa fa-arrow-up" aria-hidden="true"></i>
                                        </button>
                                        <button type="button" class="tw-move-btn" onclick="tmt.spry.linkedselect.util.moveOptionDown('destination<{$i|default:''}>'); getOptions(<{$i|default:''}>);" aria-label="Move down" title="Move down">
                                            <i class="fa fa-arrow-down" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <select id="destination<{$i|default:''}>" size="12" multiple="multiple" tmt:linkedselect="true" class="form-select" style="height: 260px;" aria-label="Assigned websites">
                                        <{foreach from=$cate.destination item=opt}>
                                            <{if $opt.WebID|default:false}>
                                                <option value="<{$opt.WebID}>"><{$opt.WebOwner|escape:'html'}> (<{$opt.WebTitle|escape:'html'}>)</option>
                                            <{/if}>
                                        <{/foreach}>
                                    </select>
                                </div>
                            </div>

                            <div class="tw-form-footer">
                                <input type="hidden" name="web_cate_arr" id="web_cate_arr_<{$i|default:''}>" value="<{$cate.web_cate_arr_str|default:''}>">
                                <input type="hidden" name="web_cate_blank_arr" id="web_cate_blank_arr_<{$i|default:''}>" value="<{$cate.web_cate_blank_arr|default:''}>">
                                <input type="hidden" name="CateID" value="<{$cate.CateID}>">
                                <input type="hidden" name="op" value="update_tad_web_cate_arr">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}>
                                </button>
                            </div>
                        </form>
                    </div>
                <{/foreach}>
            </div>
        <{/if}>
    <{/if}>
</div>
