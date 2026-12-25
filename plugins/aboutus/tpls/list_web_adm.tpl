<{assign var="bc" value=$block.BlockContent}>
<{if $bc.main_data|default:false}>
    <{include file="$xoops_rootpath/modules/tad_web/templates/tad_web_block_title.tpl"}>
    <{* 沒有設定過是否顯示標題時也要有標題，否則只有姓名看不出是什麼 *}>
    <{if !isset($block.config.show_title)}><h3><{$block.BlockTitle|escape:'html'}></h3><{/if}>
    <ul class="list-group">
        <{foreach from=$bc.main_data item=name}>
            <li class="list-group-item"><{$name|escape:'html'}></li>
        <{/foreach}>
    </ul>
<{/if}>