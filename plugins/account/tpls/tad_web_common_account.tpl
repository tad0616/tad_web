<{if $web_display_mode=='home_plugin'}>
    <div class="tw-front-header">
        <h2 class="tw-front-title">
            <a href="index.php?WebID=<{$WebID|default:''}>" aria-label="Home"><i class="fa fa-home" aria-hidden="true"></i></a>
            <{if $cate.CateName|default:false}><a href="account.php?WebID=<{$WebID|default:''}>&CateID=<{$cate.CateID}>"><{$cate.CateName|escape:'html'}></a><{/if}>
            <{$account.PluginTitle|default:''|escape:'html'}>
        </h2>
    </div>
<{/if}>

<{if $account_data|default:false}>
    <div class="table-responsive">
        <table class="footable table common_table">
            <thead>
                <tr>
                    <th scope="col" style="width:110px;" class="text-center">
                        <{$smarty.const._MD_TCW_ACCOUNT_DATE}>
                    </th>
                    <th scope="col" data-class="expand">
                        <{$smarty.const._MD_TCW_ACCOUNT_TITLE}>
                    </th>
                    <th scope="col" data-hide="phone" class="text-end">
                        <{$smarty.const._MD_TCW_ACCOUNT_MONEY}>
                    </th>
                </tr>
            </thead>
            <tbody>
                <{foreach from=$account_data item=account}>
                    <tr>
                        <td class="text-center text-nowrap">
                            <{$account.AccountDate}>
                        </td>
                        <td>
                            <a href="account.php?WebID=<{$account.WebID}>&AccountID=<{$account.AccountID}>" class="fw-semibold"><{$account.AccountTitle|escape:'html'}></a>
                            <{if $account.hide|default:false}><span class="badge rounded-pill bg-danger ms-1"><{$account.hide}></span><{/if}>
                            <{if ($WebID|default:false && $isMyWeb|default:false) || $smarty.session.tad_web_adm|default:false || (isset($account.cate.CateID) && isset($smarty.session.isAssistant.account) && $account.cate.CateID == $smarty.session.isAssistant.account)}>
                                <span class="tw-inline-tools">
                                    <a href="account.php?WebID=<{$WebID|default:''}>&op=edit_form&AccountID=<{$account.AccountID}>" class="text-warning" title="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i><span class="visually-hidden">edit</span></a>
                                    <a href="javascript:delete_account_func(<{$account.AccountID}>);" class="text-danger" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-trash" aria-hidden="true"></i><span class="visually-hidden">delete</span></a>
                                </span>
                            <{/if}>
                        </td>
                        <td class="text-end fw-semibold">
                            <{$account.Money}>
                        </td>
                    </tr>
                <{/foreach}>
                <tr class="table-light fw-bold">
                    <td class="text-center">
                        <{$smarty.const._MD_TCW_ACCOUNT_TOTAL}>
                    </td>
                    <td></td>
                    <td class="text-end">
                        <{$AccountTotal|default:''}>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <{if $web_display_mode=='index_plugin' or $web_display_mode=='home_plugin'}>
        <{$bar|default:''}>
    <{/if}>

    <div class="tw-footer-actions">
        <{if $web_display_mode=='index'}>
            <a href="account.php" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_ACCOUNT_SHORT}></a>
        <{elseif $web_display_mode=='home' or $AccountDefCateID|default:false}>
            <a href="account.php?WebID=<{$WebID|default:''}>" class="btn btn-primary btn-sm"><i class="fa fa-info-circle" aria-hidden="true"></i> <{$smarty.const._MD_TCW_MORE}><{$smarty.const._MD_TCW_ACCOUNT_SHORT}></a>
        <{/if}>

        <{if $isMyWeb|default:false and $WebID|default:false}>
            <a href="account.php?WebID=<{$WebID|default:''}>&op=edit_form" class="btn btn-info btn-sm"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ADD}><{$smarty.const._MD_TCW_ACCOUNT_SHORT}></a>
        <{/if}>
    </div>
<{/if}>
