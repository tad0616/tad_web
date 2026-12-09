<{assign var="bc" value=$block.BlockContent}>
<{include file="$xoops_rootpath/modules/tad_web/templates/tad_web_block_title.tpl"}>
<script type="text/javascript">
    $(document).ready(function(){
        // 直接以 $.colorbox() 開啟，不依賴區塊函式另外輸出的綁定（區塊快取時不會輸出）
        function open_dreye() {
            $.colorbox({
                href: "https://yun.dreye.com/dict_new/dict_min.php?w=" + encodeURIComponent($('#search_dreyedict').val()),
                iframe: true,
                width: '640',
                height: '90%'
            });
        }

        $("#get_dreyedict").on('click', function(event) {
            event.preventDefault();
            open_dreye();
        });

        $("#search_dreyedict").on('keypress', function(e) {
            if ('Enter' === e.key || 13 == e.which) {
                e.preventDefault();
                open_dreye();
            }
        });
    });
</script>
<div class="input-group">
    <label for="search_dreyedict" class="sr-only visually-hidden"><{$smarty.const._MD_TCW_SEARCH_DREYEDICT_KEYWORD}></label>
    <input type="text" id="search_dreyedict" class="form-control" placeholder="<{$smarty.const._MD_TCW_SEARCH_DREYEDICT_KEYWORD}>">
    <a href="#" class="btn btn-primary" id="get_dreyedict"><{$smarty.const._MD_TCW_SEARCH_DREYEDICT}></a>
</div>