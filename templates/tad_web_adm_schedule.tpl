<div class="container-fluid mod-tad-web-adm">
    <div class="tw-page-header">
        <div class="tw-page-title-group">
            <h1 class="tw-page-title">
                <i class="fa fa-calendar-week" aria-hidden="true"></i>
                <{$smarty.const._MA_TCW_WEB_SCHEDULE_TEMPLATE}>
            </h1>
        </div>
    </div>

    <div class="tw-panel-white">
        <form action="schedule.php" method="post">
            <{$schedule_template|default:''}>
            <div class="tw-form-footer">
                <input type="hidden" name="op" value="save_schedule_template">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SUBMIT}>
                </button>
            </div>
        </form>
        <div class="alert alert-info mt-3 mb-0">
            <{$smarty.const._MA_TCW_WEB_SCHEDULE_TEMPLATE_DESC}>
        </div>
    </div>

    <div class="tw-section-header">
        <h2 class="tw-section-title">
            <i class="fa fa-book" aria-hidden="true"></i>
            <{$smarty.const._MA_TCW_WEB_SCHEDULE_SUBJECT}>
        </h2>
    </div>

    <div class="tw-panel-white">
        <form action="schedule.php" method="post">
            <label for="schedule_subjects" class="visually-hidden"><{$smarty.const._MA_TCW_WEB_SCHEDULE_SUBJECT}></label>
            <textarea name="schedule_subjects" id="schedule_subjects" cols="30" rows="3" class="form-control"><{$schedule_subjects|default:''}></textarea>
            <div class="tw-form-footer">
                <input type="hidden" name="op" value="save_schedule_subjects">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SUBMIT}>
                </button>
            </div>
            <div class="alert alert-info mt-3 mb-0">
                <{$smarty.const._MA_TCW_WEB_SCHEDULE_SUBJECT_DESC}>
            </div>
        </form>
    </div>
</div>
