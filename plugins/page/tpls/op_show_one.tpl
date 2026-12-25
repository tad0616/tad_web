<script type="text/javascript">
    $(document).ready(function(){
        $('#list_page img').css('width','').css('height','').addClass('img-fluid');
    });
</script>

<div class="tw-front-header">
    <h2 class="tw-front-title"><{$PageTitle|default:''|escape:'html'}></h2>
</div>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="page.php?WebID=<{$WebID|default:''}>"><{$smarty.const._MD_TCW_PAGE}></a></li>
        <{if isset($cate.CateID)}>
            <li class="breadcrumb-item">
                <{if $cate.CateName|default:false}><a href="page.php?WebID=<{$WebID|default:''}>&CateID=<{$cate.CateID}>"><{$cate.CateName|escape:'html'}></a><{/if}>
            </li>
        <{/if}>
        <li class="breadcrumb-item"><{$PageInfo|default:''}></li>
        <{if $tags|default:false}>
            <li class="breadcrumb-item"><{$tags|default:''}></li>
        <{/if}>
    </ol>
</nav>

<{if $PageContent|default:false}>
    <article id="list_page" class="my-border" style="min-height: 100px; overflow: auto;<{if $PageCSS|default:false}><{$PageCSS|default:''|escape:'html'}><{else}>line-height: 1.9; font-size: 1.0625rem;<{/if}>">
        <{$PageContent|default:''}>
    </article>
<{/if}>

<{$files|default:''}>

<div class="row g-2 my-3" id="page_tool">
    <{if $prev_next.prev.PageID|default:false}>
        <div class="col-md-6 d-grid">
            <a href="page.php?WebID=<{$WebID|default:''}>&PageID=<{$prev_next.prev.PageID}>" class="btn btn-outline-dark justify-content-start">
                <i class="fa fa-chevron-left" aria-hidden="true"></i> <{$prev_next.prev.PageTitle|escape:'html'}>
            </a>
        </div>
    <{/if}>
    <{if $prev_next.next.PageID|default:false}>
        <div class="col-md-6 d-grid ms-auto">
            <a href="page.php?WebID=<{$WebID|default:''}>&PageID=<{$prev_next.next.PageID}>" class="btn btn-outline-dark justify-content-end">
                <{$prev_next.next.PageTitle|escape:'html'}> <i class="fa fa-chevron-right" aria-hidden="true"></i>
            </a>
        </div>
    <{/if}>
</div>

<div id="adm_bar" class="tw-footer-actions mt-4">
    <{if $isMyWeb or $isCanEdit}>
        <a href="page.php?WebID=<{$WebID|default:''}>&op=edit_form" class="btn btn-info"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ADD}><{$smarty.const._MD_TCW_PAGE_SHORT}></a>
        <a href="page.php?WebID=<{$WebID|default:''}>&op=edit_form&PageID=<{$PageID|default:''}>" class="btn btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}><{$smarty.const._MD_TCW_PAGE_SHORT}></a>
        <a href="javascript:delete_page_func(<{$PageID|default:''}>);" class="btn btn-danger"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}><{$smarty.const._MD_TCW_PAGE_SHORT}></a>
    <{/if}>
    <a class="btn btn-success print-preview" role="button" tabindex="0"><i class="fa fa-print" aria-hidden="true"></i> <{$smarty.const._MD_TCW_PRINT}></a>
</div>
