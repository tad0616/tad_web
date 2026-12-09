<div class="container-fluid mod-tad-web-adm">
    <div class="tw-page-header">
        <div class="tw-page-title-group">
            <h1 class="tw-page-title">
                <i class="fa fa-hard-drive" aria-hidden="true"></i>
                <{$smarty.const._MA_TCW_DISK_TOTAL_SPACE_STATUS}>
            </h1>
        </div>
        <{if $op=="view_file"}>
            <div class="tw-page-actions">
                <a href="disk.php" class="btn btn-outline-dark">
                    <i class="fa fa-arrow-left" aria-hidden="true"></i> <{$smarty.const._TAD_BACK}>
                </a>
            </div>
        <{/if}>
    </div>

    <div class="tw-panel">
        <form action="disk.php" method="post" id="searchForm" enctype="multipart/form-data">
            <div class="row g-2 align-items-center">
                <div class="col-sm-6 col-md-4">
                    <div class="input-group">
                        <label class="input-group-text" for="searchWebID">WebID</label>
                        <input type="text" name="WebID" id="searchWebID" class="form-control" value="<{if $search_web_id|default:0}><{$search_web_id}><{/if}>" placeholder="WebID">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-magnifying-glass" aria-hidden="true"></i> <{$smarty.const._TAD_SEARCH}>
                        </button>
                    </div>
                </div>
                <{if $search_web_id|default:0}>
                    <div class="col-auto">
                        <a href="disk.php" class="btn btn-outline-dark">
                            <i class="fa fa-xmark" aria-hidden="true"></i> <{$smarty.const._TAD_RESET}>
                        </a>
                    </div>
                <{/if}>
                <input type="hidden" name="op" value="<{$next_op|default:''}>">
            </div>
        </form>
    </div>

    <{if $op=="view_file"}>
        <div class="tw-panel-white">
            <h2 class="tw-section-title mb-3"><{$dir|default:''|escape:'html'}></h2>
            <{$ztree_code|default:''}>
        </div>
    <{else}>
        <script type="text/javascript" src="<{$xoops_url}>/modules/tad_web/class/bootstrap-progressbar/bootstrap-progressbar.js"></script>
        <script type="text/javascript">
            $(document).ready(function() {
                $('.progress .progress-bar').progressbar({display_text: 'fill'});
            });
        </script>

        <div class="tw-stat-strip">
            <div class="tw-stat-item">
                <div class="tw-stat-label"><{$smarty.const._MA_TCW_DISK_SPACE_QUOTA}></div>
                <div class="tw-stat-value"><{$user_space_quota|default:0}> MB</div>
            </div>
            <div class="tw-stat-item">
                <div class="tw-stat-label"><{$smarty.const._MA_TCW_DISK_SPACE_TOTAL}></div>
                <div class="tw-stat-value"><{$total_space|default:''}></div>
            </div>
            <div class="tw-stat-item">
                <div class="tw-stat-label"><{$smarty.const._MA_TCW_DISK_AVAILABLE_SPACE}></div>
                <div class="tw-stat-value"><{$free_space|default:''}></div>
            </div>
        </div>

        <div class="tw-section-header">
            <h2 class="tw-section-title">
                <i class="fa fa-database" aria-hidden="true"></i>
                <{$smarty.const._MA_TCW_DISK_TOTAL_SPACE}>
            </h2>
            <span class="tw-count-badge">
                <i class="fa fa-layer-group" aria-hidden="true"></i>
                <{$total_count|default:0}>
            </span>
        </div>

        <{$bar|default:''}>

        <form action="disk.php" method="post" id="myForm" enctype="multipart/form-data">
            <div class="tw-table-wrap" tabindex="0" role="region" aria-label="<{$smarty.const._MA_TCW_DISK_TOTAL_SPACE_STATUS}>">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th scope="col"><{$smarty.const._MA_TCW_TEAMNAME}></th>
                            <th scope="col"><{$smarty.const._MA_TCW_TEAMTITLE}></th>
                            <th scope="col"><{$smarty.const._MA_TCW_TEAMLEADER}></th>
                            <th scope="col" class="text-center"><{$smarty.const._MA_TCW_MEM_AMOUNT}></th>
                            <th scope="col" class="text-center"><{$smarty.const._MA_TCW_TEAMCOUNTER}></th>
                            <th scope="col" style="min-width: 190px;"><{$smarty.const._MA_TCW_DISK_TOTAL_SPACE}></th>
                            <th scope="col"><{$smarty.const._MA_TCW_DISK_PATH}></th>
                            <th scope="col" style="min-width: 180px;"><{$smarty.const._MA_TCW_DISK_TOTAL_SPACE}></th>
                        </tr>
                    </thead>
                    <tbody>
                        <{foreach from=$space key=WebID item=web_space}>
                            <{assign var="class" value=$data.$WebID}>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <{if $class.WebEnable=='1'}>
                                            <span class="tw-status-toggle tw-status-on">
                                                <i class="fa fa-circle-check" aria-hidden="true"></i>
                                            </span>
                                        <{else}>
                                            <span class="tw-status-toggle tw-status-off">
                                                <i class="fa fa-circle-xmark" aria-hidden="true"></i>
                                            </span>
                                        <{/if}>
                                        <a href="../index.php?WebID=<{$WebID|default:''}>" target="_blank" class="fw-semibold">
                                            <{$class.WebName|escape:'html'}>
                                        </a>
                                    </div>
                                </td>
                                <td>
                                    <a href="../index.php?WebID=<{$WebID|default:''}>" target="_blank"><{$class.WebTitle|escape:'html'}></a>
                                </td>
                                <td>
                                    <{$class.WebOwner|escape:'html'}> <span class="text-muted">(<{$class.uname|escape:'html'}>)</span>
                                </td>
                                <td class="text-center"><{$class.memAmount}></td>
                                <td class="text-center"><{$class.WebCounter}></td>
                                <td>
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="text-nowrap"><{$class.disk_used_space}> MB /</span>
                                        <input type="text" name="space_quota[<{$class.WebID}>]" value="<{$class.space_quota}>" class="form-control form-control-sm" style="width: 80px;" aria-label="<{$class.WebName|escape:'html'}> quota MB">
                                        <span>MB</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="disk.php?op=view_file&WebID=<{$class.WebID}>" class="small text-break"><{$class.disk_space|escape:'html'}></a>
                                        <a href="disk.php?op=check_quota&WebID=<{$class.WebID}>" class="btn btn-sm btn-outline-dark" title="Refresh" aria-label="Refresh <{$class.WebName|escape:'html'}>">
                                            <i class="fa fa-rotate" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </td>
                                <td>
                                    <div class="progress tw-progress">
                                        <div class="progress-bar bg-<{$class.progress_color|default:'success'}>" role="progressbar" data-transitiongoal="<{$class.quota|default:0}>" style="width: <{if $class.quota|default:0 > 100}>100<{else}><{$class.quota|default:0}><{/if}>%;" aria-valuenow="<{$class.quota|default:0}>" aria-valuemin="0" aria-valuemax="100">
                                            <{$class.quota|default:0}>%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <{/foreach}>
                    </tbody>
                </table>
            </div>

            <div class="tw-form-footer">
                <input type="hidden" name="g2p" value="<{$smarty.get.g2p|default:0|string_format:'%d'}>">
                <button type="submit" class="btn btn-primary" name="op" value="save_disk_setup">
                    <i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}>
                </button>
            </div>
        </form>

        <{$bar|default:''}>
    <{/if}>
</div>
