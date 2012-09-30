<?php

define("PATH_PUBLIC", "public");
define("MOBILE_RESOLUTION", "320,1");

$request = parse_url(urldecode($_SERVER['REQUEST_URI']), PHP_URL_PATH);

// WHEN MOBILE
//
// function is_mobile() {
//   $userAgent = strtolower($_SERVER['HTTP_USER_AGENT']);
//   return strpos($userAgent, 'mobile');
// }

//  Does the UA string indicate this is a mobile?
// if(!is_mobile()){
//   $is_mobile = FALSE;
// } else {
//   $is_mobile = TRUE;
// }

function showMe($request, $resolution)
{
    $pathToRequestedFile = $_SERVER['DOCUMENT_ROOT'] . DIRECTORY_SEPARATOR . PATH_PUBLIC . $request;
    $requestedFileInfo = pathinfo($pathToRequestedFile);
    $fileType = $requestedFileInfo["extension"];
    $fileName = $requestedFileInfo["filename"];
    $dirName  = $requestedFileInfo["dirname"];

    switch ($fileType) {
        case "jpg":
        case "jpeg":
            $mime = "image/jpeg";
            break;
        case "png":
            $mime = "image/png";
            break;
        case "gif":
            $mime = "image/gif";
            break;
        default:
            $mime = "application/octet-stream";
    }

    list($screenWidth, $pixelRatio) = explode(",", $resolution);

    if (intval($screenWidth) < 481) {
        $fileName .= "_320";
    }
    if (intval($pixelRatio) > 1) {
        $fileName .= "_2x";
    }

    $path = $dirName . DIRECTORY_SEPARATOR . $fileName . "." . $fileType;
    if (file_exists($path)) {
        header("Content-Type: $mime");
        header('Content-Length: '.filesize($path));
        readfile($path);
        exit;
    } else {
        header("Content-Type: $mime");
        header('Content-Length: '.filesize($pathToRequestedFile));
        readfile($pathToRequestedFile);
    }
}

$resolution = MOBILE_RESOLUTION;
if (isset($_COOKIE["resolution"])) {
    $cookieValue = $_COOKIE["resolution"];
    if (!preg_match("/^[0-9]+[,]*[0-9\.]+$/", $cookieValue)) {
        setcookie("resolution", $cookieValue, time() - 100); // Destroy cookie!
    } else {
        $resolution = $cookieValue;
    }
}

showMe($request, $resolution);
