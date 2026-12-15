<?php
    $ori_pwd = "staff";

    echo $ori_pwd;

    //after encryption

    $enc_pwd = crypt($ori_pwd,"0");
    echo "<hr />";
    echo $enc_pwd
?>