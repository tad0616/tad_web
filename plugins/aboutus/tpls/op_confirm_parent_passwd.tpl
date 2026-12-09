<h3><{$smarty.const._MD_TCW_FORGET_PARENTS_PASSWD}></h3>

<{if $reset_valid|default:false}>
    <div class="alert alert-info"><{$smarty.const._MD_TCW_ABOUTUS_CONFIRM_PARENT_PASSWD_DESC}></div>
    <form action="aboutus.php" method="post" role="form">
        <input type="hidden" name="op" value="save_parent_passwd">
        <input type="hidden" name="WebID" value="<{$WebID|default:''|escape}>">
        <input type="hidden" name="ParentID" value="<{$reset_ParentID|default:''|escape}>">
        <input type="hidden" name="chk_code" value="<{$reset_code|default:''|escape}>">
        <button type="submit" class="btn btn-primary"><i class="fa fa-check" aria-hidden="true"></i> <{$smarty.const._MD_TCW_ABOUTUS_CONFIRM_PARENT_PASSWD_BTN}></button>
    </form>
<{else}>
    <div class="alert alert-danger"><{$smarty.const._MD_TCW_ABOUTUS_CONFIRM_PARENT_PASSWD_FAILED}></div>
<{/if}>
