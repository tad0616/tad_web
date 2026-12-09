<div class="tw-front-header">
    <h2 class="tw-front-title"><{$VideoName|default:''|escape:'html'}></h2>
</div>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="video.php?WebID=<{$WebID|default:''}>"><{$smarty.const._MD_TCW_VIDEO}></a></li>
        <{if isset($cate.CateID)}>
            <li class="breadcrumb-item">
                <{if $cate.CateName|default:false}><a href="video.php?WebID=<{$WebID|default:''}>&CateID=<{$cate.CateID}>"><{$cate.CateName|escape:'html'}></a><{/if}>
            </li>
        <{/if}>
        <li class="breadcrumb-item"><{$VideoInfo|default:''}></li>
        <{if $tags|default:false}>
            <li class="breadcrumb-item"><{$tags|default:''}></li>
        <{/if}>
    </ol>
</nav>

<div class="ratio ratio-16x9 rounded overflow-hidden shadow-sm mb-3">
    <iframe title="<{$VideoName|default:'show_one_video'|escape:'html'}>" src="https://www.youtube.com/embed/<{$VideoPlace|default:''|escape:'url'}>?feature=oembed" allowfullscreen></iframe>
</div>

<{if $VideoDesc|default:false}>
    <div class="my-border" style="line-height: 1.8;">
        <{$VideoDesc|default:''}>
    </div>
<{/if}>

<{if $isMyWeb or $isAssistant|default:false}>
    <div class="tw-footer-actions mt-4">
        <a href="video.php?WebID=<{$WebID|default:''}>&op=edit_form" class="btn btn-info"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ADD}><{$smarty.const._MD_TCW_VIDEO_SHORT}></a>
        <a href="video.php?WebID=<{$WebID|default:''}>&op=edit_form&VideoID=<{$VideoID|default:''}>" class="btn btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}><{$smarty.const._MD_TCW_VIDEO_SHORT}></a>
        <a href="javascript:delete_video_func(<{$VideoID|default:''}>);" class="btn btn-danger"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}><{$smarty.const._MD_TCW_VIDEO_SHORT}></a>
    </div>
<{/if}>
