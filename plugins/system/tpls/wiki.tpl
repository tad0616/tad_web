<{assign var="bc" value=$block.BlockContent}>
<{include file="$xoops_rootpath/modules/tad_web/templates/tad_web_block_title.tpl"}>
<script type="text/javascript">
    $(document).ready(function(){
        // 直接以 $.colorbox() 開啟，不依賴區塊函式另外輸出的綁定（區塊快取時不會輸出）
        function open_wiki() {
            $.colorbox({
                href: "https://zh.m.wikipedia.org/wiki/" + encodeURIComponent($('#search_wiki').val()),
                iframe: true,
                width: '80%',
                height: '90%'
            });
        }

        $("#get_wiki").on('click', function(event) {
            event.preventDefault();
            open_wiki();
        });

        $("#search_wiki").on('keypress', function(e) {
            if ('Enter' === e.key || 13 == e.which) {
                e.preventDefault();
                open_wiki();
            }
        });
    });
</script>
<div class="input-group">
    <label for="search_wiki" class="sr-only visually-hidden"><{$smarty.const._MD_TCW_SEARCH_WIKI_KEYWORD}></label>
    <input type="text" id="search_wiki" class="form-control" placeholder="<{$smarty.const._MD_TCW_SEARCH_WIKI_KEYWORD}>">
    <a href="#" class="btn btn-primary" id="get_wiki"><{$smarty.const._MD_TCW_SEARCH_WIKI}></a>
</div>