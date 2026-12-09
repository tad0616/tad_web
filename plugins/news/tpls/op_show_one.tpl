<script type="text/javascript">
    $(document).ready(function(){
        $('#list_new img').css('width','').css('height','').addClass('img-fluid');
    });
</script>

<div class="tw-front-header">
    <h2 class="tw-front-title">
        <{$NewsTitle|default:''|escape:'html'}>
        <{if $NewsEnable!=1}><span class="badge rounded-pill bg-secondary fs-6"><{$smarty.const._MD_TCW_NEWS_DRAFT}></span><{/if}>
    </h2>
</div>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="news.php?WebID=<{$WebID|default:''}>"><{$smarty.const._MD_TCW_NEWS}></a></li>
        <{if isset($cate.CateID)}>
            <li class="breadcrumb-item">
                <{if $cate.CateName|default:false}><a href="news.php?WebID=<{$WebID|default:''}>&CateID=<{$cate.CateID}>"><{$cate.CateName|escape:'html'}></a><{/if}>
            </li>
        <{/if}>
        <li class="breadcrumb-item"><{$NewsInfo|default:''}></li>
        <{if $tags|default:false}>
            <li class="breadcrumb-item"><{$tags|default:''}></li>
        <{/if}>
    </ol>
</nav>

<{if $NewsContent|default:false}>
    <article id="list_new" class="my-border" style="line-height: 1.9; font-size: 1.0625rem;">
        <{$NewsContent|default:''}>
    </article>
<{/if}>

<{if $NewsContent==''}>
    <div class="my-border fs-4">
        <{$NewsUrlTxt|default:''}>
    </div>
<{else}>
    <{$NewsUrlTxt|default:''}>
<{/if}>

<{$NewsFiles|default:''}>

<div class="row g-2 my-3" id="News_tool">
    <{if $prev_next.prev.NewsID|default:false}>
        <div class="col-md-6 d-grid">
            <a href="news.php?WebID=<{$WebID|default:''}>&NewsID=<{$prev_next.prev.NewsID}>" class="btn btn-outline-dark justify-content-start">
                <i class="fa fa-chevron-left" aria-hidden="true"></i> <{$prev_next.prev.NewsTitle|escape:'html'}>
            </a>
        </div>
    <{/if}>
    <{if $prev_next.next.NewsID|default:false}>
        <div class="col-md-6 d-grid ms-auto">
            <a href="news.php?WebID=<{$WebID|default:''}>&NewsID=<{$prev_next.next.NewsID}>" class="btn btn-outline-dark justify-content-end">
                <{$prev_next.next.NewsTitle|escape:'html'}> <i class="fa fa-chevron-right" aria-hidden="true"></i>
            </a>
        </div>
    <{/if}>
</div>

<div id="adm_bar" class="tw-footer-actions mt-4">
    <{if $isMyWeb or $isCanEdit}>
        <a href="news.php?WebID=<{$WebID|default:''}>&op=edit_form" class="btn btn-info"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ADD}><{$smarty.const._MD_TCW_NEWS_SHORT}></a>
        <a href="news.php?WebID=<{$WebID|default:''}>&op=edit_form&NewsID=<{$NewsID|default:''}>" class="btn btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}><{$smarty.const._MD_TCW_NEWS_SHORT}></a>
        <a href="javascript:delete_news_func(<{$NewsID|default:''}>);" class="btn btn-danger"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}><{$smarty.const._MD_TCW_NEWS_SHORT}></a>
    <{/if}>
    <a class="btn btn-success print-preview" role="button" tabindex="0"><i class="fa fa-print" aria-hidden="true"></i> <{$smarty.const._MD_TCW_PRINT}></a>
</div>
