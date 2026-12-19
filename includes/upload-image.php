<?php
// Saves an uploaded feature photo for an event.
// Returns the saved path (e.g. "uploads/events/event_ab12cd.jpg"),
// '' when no file was chosen, or false when the file is not allowed ($message explains why).
function saveEventImage($field, &$message)
{
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] == UPLOAD_ERR_NO_FILE) {
        return '';
    }
    $file = $_FILES[$field];

    if ($file['error'] != UPLOAD_ERR_OK) {
        $message = 'The photo could not be uploaded. Please try again.';
        return false;
    }

    // Check the real file type, not just the name the browser sent.
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $info = getimagesize($file['tmp_name']);
    if (!$info || !isset($allowed[$info['mime']])) {
        $message = 'The photo must be a JPG, PNG, WEBP or GIF image.';
        return false;
    }

    // Give the file a new random name so uploads never overwrite each other.
    $path = 'uploads/events/event_' . bin2hex(random_bytes(8)) . '.' . $allowed[$info['mime']];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../' . $path)) {
        $message = 'The photo could not be saved on the server.';
        return false;
    }
    return $path;
}
