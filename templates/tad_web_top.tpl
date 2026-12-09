<div class="mod-tad-web">
    <div class="tw-section-heading mt-0">
        <h2>
            <i class="fa fa-trophy" aria-hidden="true"></i>
            <{$smarty.const._MD_TCW_LEADERBOARD_RANK}>
        </h2>
    </div>

    <{assign var="i" value=1}>
    <ul class="tw-rank-list">
        <{foreach from=$king_rank key=WebID item=rank}>
            <{if $i <= 10}>
                <li class="tw-rank-item">
                    <div class="tw-rank-left">
                        <span class="tw-rank-num"><{$i|default:''}></span>
                        <a href="<{$xoops_url}>/modules/tad_web/index.php?WebID=<{$WebID|default:''}>" target="_blank" class="fw-semibold text-decoration-none">
                            <{$WebNames.$WebID|escape:'html'}>
                            <span class="text-muted fw-normal">(<{$WebTitles.$WebID|escape:'html'}>)</span>
                        </a>
                    </div>
                    <span class="tw-rank-score"><{$rank|default:''}></span>
                </li>
            <{/if}>
            <{assign var="i" value=$i+1}>
        <{/foreach}>
    </ul>

    <{foreach from=$all_top item=plugin}>
        <div class="tw-section-heading">
            <h2>
                <i class="fa fa-award" aria-hidden="true"></i>
                <{$plugin.pluginName|escape:'html'}> <{$smarty.const._MD_TCW_LEADERBOARD}>
            </h2>
        </div>
        <ul class="tw-rank-list">
            <{foreach from=$plugin.top key=rank item=top}>
                <li class="tw-rank-item">
                    <div class="tw-rank-left">
                        <span class="tw-rank-num"><{$rank|default:''}></span>
                        <a href="<{$xoops_url}>/modules/tad_web/<{$plugin.dirname}>.php?WebID=<{$top.WebID}>" target="_blank" class="fw-semibold text-decoration-none">
                            <{$top.WebName|escape:'html'}>
                            <span class="text-muted fw-normal">(<{$top.WebTitle|escape:'html'}>)</span>
                        </a>
                    </div>
                    <span class="tw-rank-score"><{$top.count}></span>
                </li>
            <{/foreach}>
        </ul>
    <{/foreach}>
</div>
