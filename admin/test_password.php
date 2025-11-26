<?php
$hash = '$2y$10$abcdefghijklmnopqrstuv1234567890abcdefghiJK..'; // paste your hash here

if (password_verify('admin123', $hash)) {
    echo "✅ Password matches!";
} else {
    echo "❌ Password does not match!";
}
