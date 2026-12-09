<div class="tw-panel-white">
    <form action="<{$action|default:''}>" method="post" id="myForm" enctype="multipart/form-data">
        <!--通知標題-->
        <div class="row mb-3 align-items-center">
            <label for="NoticeTitle" class="col-md-2 col-form-label text-md-end">
                <{$smarty.const._MA_TADWEB_NOTICETITLE}>
            </label>
            <div class="col-md-8">
                <input type="text" name="NoticeTitle" id="NoticeTitle" class="form-control validate[required]" value="<{$NoticeTitle|default:''|escape:'html'}>" placeholder="<{$smarty.const._MA_TADWEB_NOTICETITLE}>">
            </div>
        </div>

        <!--通知內容-->
        <div class="row mb-3">
            <label class="col-md-2 col-form-label text-md-end">
                <{$smarty.const._MA_TADWEB_NOTICECONTENT}>
            </label>
            <div class="col-md-10">
                <{$NoticeContent_editor|default:''}>
            </div>
        </div>

        <!--通知對象-->
        <div class="row mb-3 align-items-center">
            <span class="col-md-2 col-form-label text-md-end">
                <{$smarty.const._MA_TADWEB_NOTICEWHO}>
            </span>
            <div class="col-md-10">
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="NoticeWho[]" id="NoticeWho_def0" value="master" <{if isset($NoticeWho_map.master)}>checked<{/if}>>
                    <label class="form-check-label" for="NoticeWho_def0">
                        <{$smarty.const._MA_TADWEB_NOTICEWHO_DEF0}>
                    </label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="NoticeWho[]" id="NoticeWho_def1" value="mem" <{if isset($NoticeWho_map.mem)}>checked<{/if}>>
                    <label class="form-check-label" for="NoticeWho_def1">
                        <{$smarty.const._MA_TADWEB_NOTICEWHO_DEF1}>
                    </label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="NoticeWho[]" id="NoticeWho_def2" value="parent" <{if isset($NoticeWho_map.parent)}>checked<{/if}>>
                    <label class="form-check-label" for="NoticeWho_def2">
                        <{$smarty.const._MA_TADWEB_NOTICEWHO_DEF2}>
                    </label>
                </div>
            </div>
        </div>

        <div class="tw-form-footer">
            <input type="hidden" name="NoticeID" value="<{$NoticeID|default:''}>">
            <{$token_form|default:''}>
            <input type="hidden" name="op" value="<{$next_op|default:''}>">
            <button type="submit" class="btn btn-primary">
                <i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}>
            </button>
        </div>
    </form>
</div>
