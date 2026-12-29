<?php
    //hello
    function lastCharPrint($str){
        $lastChar = substr($str, strlen($str)-1);

        echo $lastChar.$str.$lastChar;
    }

    lastCharPrint("Red");
?>
