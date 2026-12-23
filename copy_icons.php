<?php
$src = 'C:/Users/user/.gemini/antigravity/brain/46658b57-f0ef-4c38-835f-7a935ad6507c/vms_app_launcher_icon_1785535343404.png';
$base = 'c:/Users/user/Desktop/complaints/Vehicle Management System/Vehicle Management System/Vehicle Management System/driver_app';

copy($src, "$base/web/favicon.png");
copy($src, "$base/web/icons/Icon-192.png");
copy($src, "$base/web/icons/Icon-512.png");

$mipmaps = ['hdpi','mdpi','xhdpi','xxhdpi','xxxhdpi'];
foreach ($mipmaps as $m) {
    copy($src, "$base/android/app/src/main/res/mipmap-$m/ic_launcher.png");
}
echo "Icons copied successfully!";
