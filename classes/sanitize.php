<?php

function sanitize($evilstr){
    $cleanstr=htmlentities(addslashes($evilstr));
    return $cleanstr;
}

?>