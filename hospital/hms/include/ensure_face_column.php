<?php
if (!isset($con)) {
    return;
}
$chk = mysqli_query($con, "SHOW COLUMNS FROM users LIKE 'face_descriptor'");
if ($chk && mysqli_num_rows($chk) === 0) {
    @mysqli_query($con, "ALTER TABLE users ADD COLUMN face_descriptor LONGTEXT NULL");
}
