<{if $news_data|default:false}>
    <{if $WebID|default:false}>
        <script type="text/javascript">
            $(document).ready(function(){
                $('.list_new img').css('width','').css('height','').addClass('img-fluid');
            });
        </script>
        <{foreach from=$news_data key=i item=news}>
            <article class="my-border list_new">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <h3 class="h5 mb-0 fw-bold">
                        <span class="tw-pill tw-pill-muted me-2"><{$news.Date}></span>
                        <{if isset($news.cate.CateID)}>
                            <a href="news.php?WebID=<{$WebID|default:''}>&CateID=<{$news.cate.CateID}>" class="tw-pill me-1"><{$news.cate.CateName|escape:'html'}></a>
                        <{/if}>
                        <a href="news.php?WebID=<{$WebID|default:''}>&NewsID=<{$news.NewsID}>" class="text-decoration-none"><{$news.NewsTitle|escape:'html'}></a>
                        <{if $news.NewsEnable!=1}><span class="badge rounded-pill bg-secondary ms-1"><{$smarty.const._MD_TCW_NEWS_DRAFT}></span><{/if}>
                    </h3>
                    <{if ($WebID|default:false && $isMyWeb|default:false) || $smarty.session.tad_web_adm|default:false || (isset($news.cate.CateID) && isset($smarty.session.isAssistant.news) && $news.cate.CateID == $smarty.session.isAssistant.news)}>
                        <span class="tw-inline-tools">
                            <a href="news.php?WebID=<{$WebID|default:''}>&op=edit_form&NewsID=<{$news.NewsID}>" class="text-warning" title="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i><span class="visually-hidden">edit</span></a>
                            <a href="javascript:delete_news_func(<{$news.NewsID}>);" class="text-danger" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-trash" aria-hidden="true"></i><span class="visually-hidden">delete</span></a>
                        </span>
                    <{/if}>
                </div>
                <{if $news.NewsContent|default:false}>
                    <div class="mt-2" style="overflow: auto; line-height: 1.8;">
                        <{$news.NewsContent}>
                        <{if $news.more|default:false}>
                            <div class="mt-2 text-end">
                                <a href="news.php?WebID=<{$WebID|default:''}>&NewsID=<{$news.NewsID}>" class="tw-pill"><{$smarty.const._MD_TCW_READ_MORE}></a>
                            </div>
                        <{/if}>
                    </div>
                <{/if}>
            </article>
        <{/foreach}>
    <{else}>
        <{if $web_display_mode=='index' and $news_data|default:false}>
            <div class="tw-section-heading">
                <{if "$xoops_rootpath/uploads/tad_web/0/image/`$dirname`.png"|file_exists}>
                    <a href="<{$xoops_url}>/modules/tad_web/<{$dirname|default:''}>.php"><img src="<{$xoops_url}>/uploads/tad_web/0/image/<{$dirname|default:''}>.png" alt="<{$news.PluginTitle|default:''|escape:'html'}>"></a>
                <{else}>
                    <h3><a href="<{$xoops_url}>/modules/tad_web/news.php" class="text-decoration-none"><{$news.PluginTitle|default:''|escape:'html'}></a></h3>
                <{/if}>
            </div>
        <{elseif $web_display_mode=='index_plugin'}>
            <div class="tw-front-header">
                <h2 class="tw-front-title"><a href="<{$xoops_url}>/modules/tad_web/" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a> <{$news.PluginTitle|default:''|escape:'html'}></h2>
            </div>
        <{/if}>

        <div class="table-responsive">
            <table class="footable table common_table">
                <thead>
                    <tr>
                        <th scope="col" data-hide="phone" style="width:110px;" class="text-center">
                            <{$smarty.const._MD_TCW_NEWSDATE}>
                        </th>
                        <th scope="col" data-class="expand">
                            <{$smarty.const._MD_TCW_NEWS}>
                        </th>
                        <th scope="col" data-hide="phone" class="common_counter text-center">
                            <{$smarty.const._MD_TCW_NEWSCOUNTER}>
                        </th>
                        <{if $web_display_mode=="index" or $web_display_mode=="index_plugin"}>
                            <th scope="col" data-hide="phone" class="common_team text-center">
                                <{$smarty.const._MD_TCW_TEAMID}>
                            </th>
                        <{/if}>
                    </tr>
                </thead>
                <tbody>
                    <{foreach from=$news_data item=news}>
                        <tr>
                            <td class="text-center text-nowrap"><{$news.Date}></td>
                            <td>
                                <{if isset($news.cate.CateID)}>
                                    <a href="news.php?WebID=<{$news.WebID}>&CateID=<{$news.cate.CateID}>" class="tw-pill me-1"><{$news.cate.CateName|escape:'html'}></a>
                                <{/if}>
                                <a href="news.php?WebID=<{$news.WebID}>&NewsID=<{$news.NewsID}>" class="fw-semibold"><{$news.NewsTitle|escape:'html'}></a>
                                <{if $news.NewsEnable!=1}><span class="badge rounded-pill bg-secondary ms-1"><{$smarty.const._MD_TCW_NEWS_DRAFT}></span><{/if}>

                                <{if ($WebID|default:false && $isMyWeb|default:false) || $smarty.session.tad_web_adm|default:false || (isset($news.cate.CateID) && isset($smarty.session.isAssistant.news) && $news.cate.CateID == $smarty.session.isAssistant.news)}>
                                    <span class="tw-inline-tools">
                                        <a href="news.php?WebID=<{$news.WebID}>&op=edit_form&NewsID=<{$news.NewsID}>" class="text-warning" title="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i><span class="visually-hidden">edit</span></a>
                                        <a href="javascript:delete_news_func(<{$news.NewsID}>);" class="text-danger" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-trash" aria-hidden="true"></i><span class="visually-hidden">delete</span></a>
                                    </span>
                                <{/if}>
                            </td>
                            <td class="text-center">
                                <{$news.NewsCounter}>
                            </td>
                            <{if $web_display_mode=="index" or $web_display_mode=="index_plugin"}>
                                <td class="text-center common_team_content">
                                    <{$news.WebTitle}>
                                </td>
                            <{/if}>
                        </tr>
                    <{/foreach}>
                </tbody>
            </table>
        </div>
    <{/if}>

    <{if $web_display_mode=='index_plugin' or $web_display_mode=='home_plugin'}>
        <{$bar|default:''}>
    <{/if}>

    <div class="tw-footer-actions">
        <{if $web_display_mode=='index'}>
            <a href="news.php" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_NEWS_SHORT}></a>
        <{elseif $web_display_mode=='home' or $NewsDefCateID|default:false}>
            <a href="news.php?WebID=<{$WebID|default:''}>" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_NEWS_SHORT}></a>
        <{/if}>

        <{if $isMyWeb|default:false and $WebID|default:false}>
            <a href="news.php?WebID=<{$WebID|default:''}>&op=edit_form" class="btn btn-info btn-sm"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ADD}><{$smarty.const._MD_TCW_NEWS_SHORT}></a>
        <{/if}>
    </div>
<{/if}>
