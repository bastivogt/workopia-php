<?php

require_once "../helpers.php";



$uri = $_SERVER["REQUEST_URI"];
// dd($uri);

require basePath("router.php");