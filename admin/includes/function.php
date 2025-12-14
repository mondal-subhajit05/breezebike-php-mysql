<?php
function upload_image($fileField, $destDir, &$error, $allowedExts = ['jpg','jpeg','png','gif','webp'], $maxBytes = 2_000_000) {
    if (!isset($_FILES[$fileField]) || empty($_FILES[$fileField]['name'])) return null;

    if (!is_dir($destDir)) {
        if (!mkdir($destDir, 0777, true)) {
            $error = "Failed to create directory: $destDir";
            return false;
        }
    }

    if ($_FILES[$fileField]['error'] !== UPLOAD_ERR_OK) {
        $error = "Upload error code: " . $_FILES[$fileField]['error'];
        return false;
    }

    if ($_FILES[$fileField]['size'] > $maxBytes) {
        $error = "Image too large. Max " . ($maxBytes/1000000) . " MB.";
        return false;
    }

    $ext = strtolower(pathinfo($_FILES[$fileField]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts)) {
        $error = "Invalid image type. Allowed: " . implode(', ', $allowedExts);
        return false;
    }

    // Extra MIME check
    $finfo = @getimagesize($_FILES[$fileField]['tmp_name']);
    if ($finfo === false) {
        $error = "Uploaded file is not a valid image.";
        return false;
    }

    $unique = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $target = rtrim($destDir, '/').'/'.$unique;

    if (!move_uploaded_file($_FILES[$fileField]['tmp_name'], $target)) {
        $error = "Failed to move uploaded file.";
        return false;
    }

    return $unique; // return filename only (store in DB)
}

function delete_image_if_exists($dir, $filename) {
    if (!$filename) return;
    $path = rtrim($dir, '/').'/'.$filename;
    if (is_file($path)) @unlink($path);
}
