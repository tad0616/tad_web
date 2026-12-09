<div class="container-fluid mod-tad-web-adm">
    <{if $op=="tad_web_form"}>
        <div class="tw-page-header">
            <div class="tw-page-title-group">
                <h1 class="tw-page-title">
                    <i class="fa fa-globe" aria-hidden="true"></i>
                    <{$smarty.const._MA_TCW_MAIN_TITLE}>
                </h1>
            </div>
            <div class="tw-page-actions">
                <a href="main.php" class="btn btn-outline-dark">
                    <i class="fa fa-arrow-left" aria-hidden="true"></i> <{$smarty.const._TAD_BACK}>
                </a>
            </div>
        </div>

        <div class="tw-panel-white">
            <form action="main.php" method="post" id="myForm" enctype="multipart/form-data">
                <div class="row mb-3 align-items-center">
                    <label for="WebName" class="col-sm-2 col-form-label text-sm-end">
                        <{$smarty.const._MA_TCW_TEAMNAME}>
                    </label>
                    <div class="col-sm-10">
                        <input type="text" name="WebName" placeholder="<{$smarty.const._MA_TCW_TEAMNAME}>" value="<{$WebName|default:''|escape:'html'}>" id="WebName" class="form-control validate[required]">
                    </div>
                </div>

                <{if $cate_menu|default:false}>
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-2 col-form-label text-sm-end">
                            <{$smarty.const._MA_TADWEB_CATENAME}>
                        </label>
                        <div class="col-sm-10">
                            <{$cate_menu|default:''}>
                        </div>
                    </div>
                <{/if}>

                <div class="row mb-3 align-items-center">
                    <label for="WebTitle" class="col-sm-2 col-form-label text-sm-end">
                        <{$smarty.const._MA_TCW_TEAMTITLE}>
                    </label>
                    <div class="col-sm-2 mb-2 mb-sm-0">
                        <select name="year" class="form-select" aria-label="Year">
                            <option value=""></option>
                            <option value="<{$last_year|default:''}>"><{$last_year|default:''}></option>
                            <option value="<{$now_year|default:''}>"><{$now_year|default:''}></option>
                            <option value="<{$next_year|default:''}>"><{$next_year|default:''}></option>
                        </select>
                    </div>
                    <div class="col-sm-8">
                        <input type="text" name="WebTitle" value="<{$WebTitle|default:''|escape:'html'}>" id="WebTitle" class="validate[required] form-control">
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label class="col-sm-2 col-form-label text-sm-end">
                        <{$smarty.const._MA_TCW_TEAMLEADER}>
                    </label>
                    <div class="col-sm-10">
                        <{$user_menu|default:''}>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <span class="col-sm-2 col-form-label text-sm-end">
                        <{$smarty.const._MA_TCW_TEAMENABLE}>
                    </span>
                    <div class="col-sm-10">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="WebEnable" id="WebEnable1" value="1" <{if $WebEnable|default:0}>checked<{/if}>>
                            <label class="form-check-label" for="WebEnable1"><{$smarty.const._TAD_ENABLE}></label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="WebEnable" id="WebEnable0" value="0" <{if !$WebEnable|default:0}>checked<{/if}>>
                            <label class="form-check-label" for="WebEnable0"><{$smarty.const._TAD_UNABLE}></label>
                        </div>
                    </div>
                </div>

                <div class="tw-form-footer">
                    <input type="hidden" name="WebSort" value="<{$WebSort|default:''}>" id="WebSort">
                    <input type="hidden" name="WebID" value="<{$WebID|default:''}>">
                    <input type="hidden" name="op" value="<{$next_op|default:''}>">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}>
                    </button>
                </div>
            </form>
        </div>

    <{elseif $op=="batch_creat_class"}>
        <div class="tw-page-header">
            <div class="tw-page-title-group">
                <h1 class="tw-page-title"><{$smarty.const._MA_TCW_MAIN_TITLE}></h1>
            </div>
            <div class="tw-page-actions">
                <a href="main.php" class="btn btn-outline-dark">
                    <i class="fa fa-arrow-left" aria-hidden="true"></i> <{$smarty.const._TAD_BACK}>
                </a>
            </div>
        </div>
        <div class="tw-panel-white">
            <form action="main.php" method="post" id="myForm" enctype="multipart/form-data">
                <{$content|default:''}>
                <input type="hidden" name="op" value="batch_add_class">
                <div class="tw-form-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}>
                    </button>
                </div>
            </form>
        </div>

    <{elseif $op=="create_web"}>
        <div class="tw-page-header">
            <div class="tw-page-title-group">
                <h1 class="tw-page-title">
                    <i class="fa fa-globe" aria-hidden="true"></i>
                    <{$smarty.const._MA_TCW_MAIN_TITLE}>
                </h1>
            </div>
        </div>
        <div class="tw-empty-state">
            <p class="mb-3"><{$smarty.const._MA_TCW_CREATE_BY_USER}></p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="main.php?op=tad_web_form" class="btn btn-primary">
                    <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ADD}><{$smarty.const._MA_TCW_TEAM}>
                </a>
                <a href="main.php?op=create_by_user" class="btn btn-info">
                    <i class="fa fa-users" aria-hidden="true"></i> <{$smarty.const._MA_TCW_CREATE_BY_USER}>
                </a>
            </div>
        </div>

    <{elseif $op=="create_by_user"}>
        <div class="tw-page-header">
            <div class="tw-page-title-group">
                <h1 class="tw-page-title">
                    <i class="fa fa-users" aria-hidden="true"></i>
                    <{$smarty.const._MA_TCW_CREATE_BY_USER}>
                </h1>
            </div>
            <div class="tw-page-actions">
                <a href="main.php" class="btn btn-outline-dark">
                    <i class="fa fa-arrow-left" aria-hidden="true"></i> <{$smarty.const._TAD_BACK}>
                </a>
            </div>
        </div>
        <div class="tw-panel-white">
            <form action="main.php" method="post" id="myForm" enctype="multipart/form-data">
                <{$tmt_box|default:''}>
            </form>
        </div>

    <{elseif $op=="delete_tad_web_chk"}>
        <div class="tw-page-header">
            <div class="tw-page-title-group">
                <h1 class="tw-page-title text-danger">
                    <i class="fa fa-triangle-exclamation" aria-hidden="true"></i>
                    <{$smarty.const._MA_TCW_WILL_DEL}>
                </h1>
            </div>
            <div class="tw-page-actions">
                <a href="main.php?g2p=<{$g2p|default:''}>" class="btn btn-outline-dark">
                    <i class="fa fa-arrow-left" aria-hidden="true"></i> <{$smarty.const._TAD_BACK}>
                </a>
            </div>
        </div>
        <div class="tw-panel-white">
            <form action="main.php" method="post">
                <div class="tw-table-wrap" tabindex="0" role="region" aria-label="<{$smarty.const._MA_TCW_WILL_DEL}>">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th scope="col"><{$smarty.const._MA_TADWEB_PLUGIN_TITLE}></th>
                                <th scope="col" class="text-center"><{$smarty.const._MA_TADWEB_PLUGIN_TOTAL}></th>
                            </tr>
                        </thead>
                        <tbody>
                            <{foreach from=$plugins item=plugin}>
                                <tr>
                                    <td><a href="../<{$plugin.dirname}>.php?WebID=<{$WebID|default:''}>" target="_blank"><{$plugin.PluginTitle|escape:'html'}></a></td>
                                    <td class="text-center"><a href="../<{$plugin.dirname}>.php?WebID=<{$WebID|default:''}>" target="_blank"><{$plugin.total}></a></td>
                                </tr>
                            <{/foreach}>
                        </tbody>
                    </table>
                </div>
                <input type="hidden" name="op" value="delete_tad_web">
                <input type="hidden" name="WebID" value="<{$WebID|default:''}>">
                <input type="hidden" name="g2p" value="<{$g2p|default:''}>">
                <div class="tw-form-footer">
                    <a href="main.php?g2p=<{$g2p|default:''}>" class="btn btn-outline-dark">
                        <i class="fa fa-xmark" aria-hidden="true"></i> <{$smarty.const._TAD_CANCEL}>
                    </a>
                    <button type="submit" class="btn btn-danger">
                        <i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._MA_TCW_DELETE}>
                    </button>
                </div>
            </form>
        </div>

    <{elseif $op=="error"}>
        <{foreach from=$error key=title item=content}>
            <div class="tw-panel-white">
                <h2 class="tw-page-title mb-3"><{$title|default:''}></h2>
                <div class="alert alert-danger mb-0">
                    <{$content|default:''}>
                </div>
            </div>
        <{/foreach}>

    <{else}>
        <script type="text/javascript">
            $(document).ready(function(){
                $("#sort").sortable({ opacity: 0.6, cursor: "move", update: function() {
                    var order = $(this).sortable("serialize");
                    $.post("save_sort.php", order, function(theResponse){
                        $("#save_msg").html(theResponse);
                    });
                }});
            });
        </script>

        <div class="tw-page-header">
            <div class="tw-page-title-group">
                <h1 class="tw-page-title">
                    <i class="fa fa-globe" aria-hidden="true"></i>
                    <{$smarty.const._MA_TCW_MAIN_TITLE}>
                </h1>
            </div>
            <div class="tw-page-actions">
                <a href="main.php?op=tad_web_form" class="btn btn-primary">
                    <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ADD}><{$smarty.const._MA_TCW_TEAM}>
                </a>
                <a href="main.php?op=create_by_user" class="btn btn-info">
                    <i class="fa fa-users" aria-hidden="true"></i> <{$smarty.const._MA_TCW_CREATE_BY_USER}>
                </a>
                <a href="main.php?op=order_by_teamtitle&<{$tad_web_token_query|default:''}>" class="btn btn-outline-dark">
                    <i class="fa fa-arrow-down-a-z" aria-hidden="true"></i> <{$smarty.const._MA_TCW_ORDER_BY_TEAMTITLE}>
                </a>
            </div>
        </div>

        <{if $cate|default:false}>
            <div class="tw-panel">
                <div class="row g-2 align-items-center">
                    <div class="col-auto">
                        <label for="CateID" class="col-form-label mb-0">
                            <i class="fa fa-filter" aria-hidden="true"></i> <{$smarty.const._MA_TADWEB_CATENAME}>
                        </label>
                    </div>
                    <div class="col-sm-4 col-md-3">
                        <select name="CateID" id="CateID" class="form-select" onchange="location.href='main.php?CateID='+this.value">
                            <option value="" <{if $CateID==""}>selected="selected"<{/if}>><{$smarty.const._MA_TCW_SELECT_CATE}></option>
                            <{foreach from=$cate item=the_cate}>
                                <option value="<{$the_cate.CateID}>" <{if $CateID==$the_cate.CateID}>selected="selected"<{/if}>><{$the_cate.CateName|escape:'html'}></option>
                            <{/foreach}>
                        </select>
                    </div>
                    <{if $CateID|default:false}>
                        <div class="col-auto">
                            <a href="main.php" class="btn btn-outline-dark">
                                <i class="fa fa-xmark" aria-hidden="true"></i> <{$smarty.const._TAD_RESET}>
                            </a>
                        </div>
                    <{/if}>
                </div>
            </div>
        <{/if}>

        <div class="tw-section-header">
            <h2 class="tw-section-title">
                <i class="fa fa-list" aria-hidden="true"></i>
                <{$smarty.const._MA_TCW_MAIN_TITLE}>
            </h2>
            <span class="tw-count-badge">
                <i class="fa fa-layer-group" aria-hidden="true"></i>
                <{$total_count|default:0}>
            </span>
        </div>

        <{$bar|default:''}>

        <form action="main.php" method="post" id="myForm" enctype="multipart/form-data">
            <div id="save_msg" class="tw-save-msg" aria-live="polite"></div>
            <div class="tw-table-wrap" tabindex="0" role="region" aria-label="<{$smarty.const._MA_TCW_MAIN_TITLE}>">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th scope="col"><{$smarty.const._MA_TCW_TEAMNAME}></th>
                            <th scope="col" style="min-width: 240px;"><{$smarty.const._MA_TCW_TEAMTITLE}></th>
                            <th scope="col"><{$smarty.const._MA_TCW_TEAMLEADER}></th>
                            <th scope="col"><{$smarty.const._MA_TCW_CO_ADMIN}></th>
                            <th scope="col" class="text-center"><{$smarty.const._MA_TCW_MEM_AMOUNT}></th>
                            <th scope="col" class="text-center"><{$smarty.const._MA_TCW_TEAMCOUNTER}></th>
                            <th scope="col"><{$smarty.const._MA_TCW_LAST_ACCESSED}></th>
                            <th scope="col" class="text-end"><{$smarty.const._TAD_FUNCTION}></th>
                        </tr>
                    </thead>
                    <tbody id="sort">
                        <{foreach from=$data item=class}>
                            <tr id="tr_<{$class.WebID}>">
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="tw-drag-handle" title="<{$smarty.const._TAD_SORTABLE}>">
                                            <i class="fa fa-grip-vertical" aria-hidden="true"></i>
                                        </span>
                                        <{if $class.WebEnable=='1'}>
                                            <a href="main.php?WebID=<{$class.WebID}>&op=save_webs_able&able=0&<{$tad_web_token_query|default:''}>" class="tw-status-toggle tw-status-on" title="<{$smarty.const._TAD_ENABLE}>">
                                                <i class="fa fa-circle-check" aria-hidden="true"></i> <{$smarty.const._TAD_ENABLE}>
                                            </a>
                                        <{else}>
                                            <a href="main.php?WebID=<{$class.WebID}>&op=save_webs_able&able=1&<{$tad_web_token_query|default:''}>" class="tw-status-toggle tw-status-off" title="<{$smarty.const._TAD_UNABLE}>">
                                                <i class="fa fa-circle-xmark" aria-hidden="true"></i> <{$smarty.const._TAD_UNABLE}>
                                            </a>
                                        <{/if}>
                                        <a href="../index.php?WebID=<{$class.WebID}>" target="_blank" class="fw-semibold">
                                            <{$class.WebName|escape:'html'}>
                                        </a>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" name="webTitle[<{$class.WebID}>]" value="<{$class.WebTitle|escape:'html'}>" class="form-control" aria-label="<{$class.WebName|escape:'html'}> <{$smarty.const._MA_TCW_TEAMTITLE}>">
                                    <input type="hidden" name="old_webTitle[<{$class.WebID}>]" value="<{$class.WebTitle|escape:'html'}>">
                                </td>
                                <td>
                                    <{$class.WebOwner|escape:'html'}> <span class="text-muted">(<{$class.uname|escape:'html'}>)</span>
                                </td>
                                <td>
                                    <{if $class.admin_arr|default:false}>
                                        <{foreach from=$class.admin_arr item=admin}>
                                            <span class="d-inline-block me-1"><{$admin.name|escape:'html'}> (<{$admin.uname|escape:'html'}>)</span>
                                        <{/foreach}>
                                    <{/if}>
                                </td>
                                <td class="text-center"><{$class.memAmount}></td>
                                <td class="text-center"><{$class.WebCounter}></td>
                                <td class="text-nowrap"><{$class.last_accessed}></td>
                                <td class="text-end text-nowrap">
                                    <div class="tw-row-actions">
                                        <a href="main.php?WebID=<{$class.WebID}>&op=tad_web_form" class="btn btn-sm btn-warning">
                                            <i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}>
                                        </a>
                                        <a href="main.php?WebID=<{$class.WebID}>&op=delete_tad_web_chk&g2p=<{$g2p|default:''}>" class="btn btn-sm btn-danger">
                                            <i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <{/foreach}>
                    </tbody>
                </table>
            </div>

            <div class="tw-form-footer">
                <input type="hidden" name="op" value="save_webs_title">
                <input type="hidden" name="g2p" value="<{$g2p|default:''}>">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}>
                </button>
            </div>
        </form>

        <{$bar|default:''}>
    <{/if}>
</div>
