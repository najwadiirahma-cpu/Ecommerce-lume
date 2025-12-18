<?php
// pages/returns/view_video.php

// 1. Secure Access Check
// Ensure only logged-in users (or admins) can view.
session_start();
if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_logged_in'])) {
    die("Unauthorized Access");
}

if (!isset($_GET['file'])) {
    die("No file specified.");
}

// 2. Define Secure Storage Path
// This MUST match the path used in upload_return.php
$storage_dir = 'C:/xampp/lume_secure_uploads/videos/';

// 3. Sanitize Filename
// Prevent directory traversal attacks (e.g. ../../windows/system32)
$filename = basename($_GET['file']); 
$filepath = $storage_dir . $filename;

// 4. Serve File
if (file_exists($filepath)) {
    // Get Request Headers (for Range support)
    $size = filesize($filepath);
    $length = $size;
    $start = 0;
    $end = $size - 1;

    header('Content-Type: video/mp4');
    header('Accept-Ranges: bytes');

    if (isset($_SERVER['HTTP_RANGE'])) {
        $c_start = $start;
        $c_end   = $end;

        list(, $range) = explode('=', $_SERVER['HTTP_RANGE'], 2);
        if (strpos($range, ',') !== false) {
            header('HTTP/1.1 416 Requested Range Not Satisfiable');
            header("Content-Range: bytes $start-$end/$size");
            exit;
        }

        if ($range == '-') {
            $c_start = $size - substr($range, 1);
        } else {
            $range  = explode('-', $range);
            $c_start = $range[0];
            $c_end   = (isset($range[1]) && is_numeric($range[1])) ? $range[1] : $end;
        }

        $c_end = ($c_end > $end) ? $end : $c_end;

        if ($c_start > $c_end || $c_start > $size - 1 || $c_end >= $size) {
            header('HTTP/1.1 416 Requested Range Not Satisfiable');
            header("Content-Range: bytes $start-$end/$size");
            exit;
        }

        $start  = $c_start;
        $end    = $c_end;
        $length = $end - $start + 1;
        
        fseek($fp = fopen($filepath, 'rb'), $start);
        header('HTTP/1.1 206 Partial Content');
        header("Content-Range: bytes $start-$end/$size");
        header("Content-Length: $length");

        while (!feof($fp) && ($p = ftell($fp)) <= $end) {
            if ($p + 1024 > $end) {
                echo fread($fp, $end - $p + 1);
            } else {
                echo fread($fp, 1024);
            }
            flush();
        }
        fclose($fp);
        exit;
    }

    header("Content-Length: " . $size);
    readfile($filepath);
} else {
    // Fallback: Check if it's a legacy file in the project folder
    // This supports old uploads before this change
    $legacy_path = '../../uploads/videos/' . $filename;
    if (file_exists($legacy_path)) {
        header('Content-Type: video/mp4');
        header("Content-Length: " . filesize($legacy_path));
        readfile($legacy_path);
        exit;
    }

    http_response_code(404);
    die("Video not found.");
}
?>
