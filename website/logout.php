<?php
require_once 'components/core.php';


session_destroy();


header('Location: index.php');
exit;
?>