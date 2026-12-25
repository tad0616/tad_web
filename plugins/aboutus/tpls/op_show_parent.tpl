<h2>
    <{if $cate.CateName|default:false}><a href="aboutus.php?WebID=<{$WebID|default:''}>&CateID=<{$cate.CateID}>"><{$cate.CateName|escape:'html'}></a><{/if}>
</h2>

<div style="font-size: 2em; margin: 30px auto;">
    <{if isset($mem_column_map.MemNum)}>
        <label class="badge badge-primary bg-primary"><{$class_mem.MemNum}></label>
    <{/if}>
    <{$mem.MemName|escape:'html'}>
    <{if isset($mem_column_map.MemUnicode)}>
        (<{$mem.MemUnicode|escape:'html'}>)
    <{/if}>
    <{$smarty.const._MD_TCW_ABOUTUS_S}><{$parent.Reationship|escape:'html'}>
</div>

<form action="aboutus.php?WebID=<{$WebID|default:''}>" method="post" enctype="multipart/form-data" role="form" class="form-horizontal">
    <div class="row">
        <div class="col-md-3">
            <img src="<{$pic|default:''}>" alt="<{$mem.MemName|escape:'html'}><{$smarty.const._MD_TCW_ABOUTUS_S}><{$parent.Reationship|escape:'html'}>" class="img-fluid img-rounded">
            <br>
            <input type="file" name="upfile[]"  maxlength="1" accept="image/*">
        </div>
        <div class="col-md-6">
            <div class="form-group row mb-3">
                <label class="col-md-4 col-form-label text-sm-right text-sm-end control-label">
                    <{$smarty.const._MD_TCW_ABOUTUS_PARENT_EMAIL}>
                </label>
                <div class="col-md-8">
                    <input type="text" name="ParentEmail"  class="form-control" value="<{$parent.ParentEmail|escape:'html'}>">
                </div>
            </div>

            <div class="form-group row mb-3">
                <label class="col-md-4 col-form-label text-sm-right text-sm-end control-label">
                    <{$smarty.const._MD_TCW_ABOUTUS_YOUR_ARE}><{$mem.MemName|escape:'html'}><{$smarty.const._MD_TCW_ABOUTUS_S}>
                </label>
                <div class="col-md-8">
                    <input type="text" name="Reationship"  class="form-control" value="<{$parent.Reationship|escape:'html'}>">
                </div>
            </div>

            <div class="form-group row mb-3">
                <label class="col-md-4 col-form-label text-sm-right text-sm-end control-label">
                    <{$smarty.const._MD_TCW_ABOUTUS_PARENT_MODIFY_PASSWD}>
                </label>
                <div class="col-md-8">
                    <input type="text" name="ParentPasswd"  class="form-control" title="<{$smarty.const._MD_TCW_ABOUTUS_PARENT_MODIFY_PASSWD_DESC}>" placeholder="<{$smarty.const._MD_TCW_ABOUTUS_PARENT_MODIFY_PASSWD_DESC}>">
                </div>
            </div>

            <div class="text-center">
                <input type="hidden" name="ParentID" value="<{$ParentID|default:''}>">
                <input type="hidden" name="op" value="save_parent">
                <input type="hidden" name="WebID" value="<{$WebID|default:''}>">
                <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i>  <{$smarty.const._TAD_SAVE}></button>
            </div>
        </div>
        <div class="col-md-3">
            <{include file="$xoops_rootpath/modules/tad_web/plugins/aboutus/tpls/parent_toolbar.tpl"}>
        </div>
    </div>
</form>

<{if $stud_scores.main_data|default:false}>
    <h2><{$mem.MemName|escape:'html'}><{$smarty.const._MD_TCW_ABOUTUS_UPLOADED_WORKS}></h2>
    <table class="table">
        <tr>
            <th><{$smarty.const._MD_TCW_WORKS_NAME}></th>
            <th><{$smarty.const._MD_TCW_WORKS_WORKS_SCORE}></th>
            <th><{$smarty.const._MD_TCW_WORKS_WORKS_JUDGMENT}></th>
        </tr>
        <{foreach from=$stud_scores.main_data item=work}>
            <tr>
                <td><a href="works.php?WebID=<{$WebID|default:''}>&WorksID=<{$work.WorksID}>" target="_blank"><{$work.WorkName|escape:'html'}></a></td>
                <td><{$work.mem_upload_content.WorkScore|default:''|escape:'html'}></td>
                <td><{$work.mem_upload_content.WorkJudgment|default:''|escape:'html'}></td>
            </tr>
        <{/foreach}>
    </table>
<{/if}>