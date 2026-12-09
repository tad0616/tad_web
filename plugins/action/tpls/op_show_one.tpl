<div class="tw-front-header">
    <h2 class="tw-front-title"><{$ActionName|default:''|escape:'html'}></h2>
</div>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="action.php?WebID=<{$WebID|default:''}>"><{$smarty.const._MD_TCW_ACTION}></a></li>
        <{if isset($cate.CateID)}>
            <li class="breadcrumb-item">
                <{if $cate.CateName|default:false}><a href="action.php?WebID=<{$WebID|default:''}>&CateID=<{$cate.CateID}>"><{$cate.CateName|escape:'html'}></a><{/if}>
            </li>
        <{/if}>
        <li class="breadcrumb-item"><{$ActionInfo|default:''}></li>
        <{if $tags|default:false}>
            <li class="breadcrumb-item"><{$tags|default:''}></li>
        <{/if}>
    </ol>
</nav>

<{if $ActionDate|default:false or $ActionPlace|default:false}>
    <div class="tw-soft-panel">
        <div class="row g-2">
            <{if $ActionDate|default:false}>
                <div class="col-md-6">
                    <i class="fa fa-calendar" aria-hidden="true"></i>
                    <strong><{$smarty.const._MD_TCW_ACTIONDATE}><{$smarty.const._TAD_FOR}></strong><{$ActionDate|default:''}>
                </div>
            <{/if}>
            <{if $ActionPlace|default:false}>
                <div class="col-md-6">
                    <i class="fa fa-location-dot" aria-hidden="true"></i>
                    <strong><{$smarty.const._MD_TCW_ACTIONPLACE}><{$smarty.const._TAD_FOR}></strong><{$ActionPlace|default:''|escape:'html'}>
                </div>
            <{/if}>
        </div>
    </div>
<{/if}>

<{if $gphoto_link!=''}>
    <div class="tw-photo-grid">
        <{foreach from=$pics item=pic}>
            <div class="tw-photo-card">
                <a href="<{$pic.image_url|escape:'html'}>?type=.jpg" class="tw-photo-thumb fancybox_ActionID" rel="fActionID" style="background-image: url('<{$pic.image_url|escape:'html'}>');" aria-label="<{$smarty.const._MD_TCW_ACTION_VIEW_ORIGINAL_IMAGE}>"></a>
                <div class="tw-photo-body text-center">
                    <a href="<{$pic.image_link|escape:'html'}>" target="_blank" class="small"><{$smarty.const._MD_TCW_ACTION_VIEW_ORIGINAL_IMAGE}></a>
                </div>
            </div>
        <{/foreach}>
    </div>
<{else}>
    <{$pics|default:''}>
<{/if}>

<{if $ActionDesc|default:false}>
    <div class="my-border"><{$ActionDesc|default:''}></div>
<{/if}>

<{if $isMyWeb or $isCanEdit}>
    <div class="tw-footer-actions mt-4">
        <a href="action.php?WebID=<{$WebID|default:''}>&op=re_get&<{$tad_web_token_query|default:''}>&ActionID=<{$ActionID|default:''}>" class="btn btn-success"><i class="fa fa-rotate" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ACTION_RE_GET}></a>
        <a href="action.php?WebID=<{$WebID|default:''}>&op=edit_form" class="btn btn-info"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ADD}><{$smarty.const._MD_TCW_ACTION_SHORT}></a>
        <a href="action.php?WebID=<{$WebID|default:''}>&op=edit_form&ActionID=<{$ActionID|default:''}>" class="btn btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}><{$smarty.const._MD_TCW_ACTION_SHORT}></a>
        <a href="javascript:delete_action_func(<{$ActionID|default:''}>);" class="btn btn-danger"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}><{$smarty.const._MD_TCW_ACTION_SHORT}></a>
    </div>
<{/if}>
