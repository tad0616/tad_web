<div class="tw-front-header">
    <h2 class="tw-front-title"><{$WorkName|default:''|escape:'html'}></h2>
</div>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="works.php?WebID=<{$WebID|default:''}>"><{$smarty.const._MD_TCW_WORKS}></a></li>
        <{if isset($cate.CateID)}>
            <li class="breadcrumb-item">
                <{if $cate.CateName|default:false}><a href="works.php?WebID=<{$WebID|default:''}>&CateID=<{$cate.CateID}>"><{$cate.CateName|escape:'html'}></a><{/if}>
            </li>
        <{/if}>
        <li class="breadcrumb-item"><{$WorksInfo|default:''}></li>
        <{if $tags|default:false}><li class="breadcrumb-item"><{$tags|default:''}></li><{/if}>
        <{if $hide|default:false}><li class="breadcrumb-item"><span class="badge rounded-pill bg-danger"><{$hide|default:''}></span></li><{/if}>
    </ol>
</nav>

<{if $WorkDesc|default:false}>
    <div class="my-border"><{$WorkDesc|default:''}></div>
<{/if}>

<{$pics|default:''}>

<{if $show_mem_upload_form|default:false}>
    <div class="tw-card mt-3">
        <form action="works.php" method="post" id="myForm" enctype="multipart/form-data">
            <!--上傳檔案-->
            <div class="row mb-3 align-items-center">
                <label class="col-md-2 col-form-label text-md-end">
                    <{$smarty.const._MD_TCW_WORKS_ADD}>
                </label>
                <div class="col-md-10">
                    <{$upform|default:''}>
                </div>
            </div>

            <div class="row mb-3">
                <label for="WorkDesc" class="col-md-2 col-form-label text-md-end">
                    <{$smarty.const._MD_TCW_WORKS_DESCRIPTION}>
                </label>
                <div class="col-md-10">
                    <textarea name="WorkDesc" id="WorkDesc" cols="30" rows="3" class="form-control"><{$mem_upload_content.WorkDesc|default:''|escape:'html'}></textarea>
                </div>
            </div>

            <div class="row mb-3 align-items-center">
                <label class="col-md-2 col-form-label text-md-end">
                    <{$smarty.const._MD_TCW_WORKS_UPLOADED_WORKS}>
                </label>
                <div class="col-md-10">
                    <{$mem_upload_content.list_del_file|default:''}>
                </div>
            </div>

            <div class="row mb-3 align-items-center">
                <span class="col-md-2 col-form-label text-md-end">
                    <{$smarty.const._MD_TCW_WORKS_AUTHOR}>
                </span>
                <div class="col-md-10">
                    <span class="tw-pill"><{$LoginMemName|default:''|escape:'html'}></span>
                </div>
            </div>

            <div class="text-center mt-3">
                <input type="hidden" name="LoginMemName" value="<{$LoginMemName|default:''|escape:'html'}>">
                <input type="hidden" name="LoginMemID" value="<{$LoginMemID|default:''}>">
                <input type="hidden" name="WorksID" value="<{$WorksID|default:''}>">
                <input type="hidden" name="WebID" value="<{$WebID|default:''}>">
                <input type="hidden" name="op" value="mem_upload">
                <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}></button>
            </div>
        </form>
    </div>
<{/if}>

<{if $isMyWeb|default:false}>
    <div class="tw-footer-actions mt-4">
        <{if $WorksKind!==''}>
            <a href="works.php?WebID=<{$WebID|default:''}>&op=score_form&WorksID=<{$WorksID|default:''}>" class="btn btn-primary"><i class="fa fa-star-half-stroke" aria-hidden="true"></i> <{$smarty.const._MD_TCW_WORKS_WORKS_SCORE_FORM}></a>
        <{/if}>
        <a href="works.php?WebID=<{$WebID|default:''}>&op=edit_form" class="btn btn-info"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ADD}><{$smarty.const._MD_TCW_WORKS_SHORT}></a>
        <a href="works.php?WebID=<{$WebID|default:''}>&op=edit_form&WorksID=<{$WorksID|default:''}>" class="btn btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}><{$smarty.const._MD_TCW_WORKS_SHORT}></a>
        <a href="javascript:delete_works_func(<{$WorksID|default:''}>);" class="btn btn-danger"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}><{$smarty.const._MD_TCW_WORKS_SHORT}></a>
    </div>
<{/if}>
