<{if $WebID|default:false}>
    <div class="row">
        <div class="col-md-8">
            <{$cate_menu|default:''}>
        </div>
        <div class="col-md-4 text-right text-end">
            <{if $isMyWeb|default:false and $WebID|default:false}>
                <a href="cate.php?WebID=<{$WebID|default:''}>&ColName=works&table=tad_web_works" class="btn btn-warning <{if $web_display_mode=='index'}>btn-sm btn-xs<{/if}>"><i class="fa fa-folder-open"></i> <{$smarty.const._MD_TCW_CATE_TOOLS}></a>
                <a href="works.php?WebID=<{$WebID|default:''}>&op=edit_form" class="btn btn-info <{if $web_display_mode=='index'}>btn-sm btn-xs<{/if}>"><i class="fa fa-plus"></i> <{$smarty.const._MD_TCW_ADD}><{$smarty.const._MD_TCW_WORKS_SHORT}></a>
            <{/if}>
        </div>
    </div>
<{/if}>

<{if $works_data|default:false}>
    <{include file="$xoops_rootpath/modules/tad_web/plugins/works/tpls/tad_web_common_works.tpl"}>
<{else}>
    <h2><a href="index.php?WebID=<{$WebID|default:''}>"><i class="fa fa-home"></i></a> <{$works.PluginTitle|default:''|escape:'html'}></h2>
    <div class="alert alert-info"><{$smarty.const._MD_TCW_EMPTY}></div>
<{/if}>