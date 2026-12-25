<{assign var="bc" value=$block.BlockContent}>
<{if $bc.main_data|default:false}>
    <{include file="$xoops_rootpath/modules/tad_web/templates/tad_web_block_title.tpl"}>

    <select size=5 title="Select Web" onChange="location.href=this.value" class="form-control form-select">
        <{foreach from=$bc.webs item=web}>
            <option value="<{$smarty.server.SCRIPT_NAME|escape}>?WebID=<{$web.WebID}>" <{if $bc.DefWebID == $web.WebID}>selected="selected"<{/if}>><{if $web.name|default:false}><{$web.name|escape:'html'}><{else}><{$web.title|escape:'html'}><{/if}> <{if $web.title!==$web.name and $web.name!=''}>(<{$web.title|escape:'html'}>)<{/if}></option>
        <{/foreach}>
    </select>
<{/if}>
