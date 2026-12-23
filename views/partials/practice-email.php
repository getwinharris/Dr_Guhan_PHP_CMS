<?php
use App\Services\SeoService;
$home = SeoService::publicUrl('/');
$contact = SeoService::publicUrl('/contact');
$primary = $colors['palette_primary'];
$link = $colors['palette_link'];
$ink = $colors['palette_text'];
$paper = $theme['paper'];
$pine = $theme['pine'];
$clay = $theme['clay'];
// The final word carries the same italic accent as the practice page titles.
$break = strrpos($title, ' ');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="color-scheme" content="light">
<meta name="supported-color-schemes" content="light">
<meta name="x-apple-disable-message-reformatting">
<title><?= e($title ?: $profile['name']) ?></title>
<style>
@media only screen and (max-width:480px) {
  .mail-inset {padding:24px 20px!important}
  .mail-title {font-size:34px!important}
  .mail-frame {padding:8px 4px!important}
  .mail-logo {width:192px!important}
}
</style>
</head>
<body style="margin:0;padding:0;background:<?= e($colors['palette_canvas']) ?>;font-family:Arial,Helvetica,sans-serif;color:<?= e($ink) ?>">
<div style="display:none;max-height:0;overflow:hidden;mso-hide:all"><?= e($preview) ?></div>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" bgcolor="<?= e($colors['palette_canvas']) ?>">
<tr><td align="center" class="mail-frame" style="padding:32px 12px">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ffffff" style="max-width:600px;border:1px solid #d5e5de;border-top:5px solid <?= e($primary) ?>;table-layout:fixed">
<tr><td align="center" bgcolor="#ffffff" style="padding:24px 12px;background-color:#ffffff;background-image:linear-gradient(#ffffff,#ffffff)">
<a href="<?= e($home) ?>" style="color:<?= e($pine) ?>;text-decoration:none;font:bold 18px Arial,sans-serif">
<?php if ($logo !== ''): ?>
<img class="mail-logo" src="<?= e($logo) ?>" alt="<?= e($profile['name']) ?>" width="220" style="display:block;width:220px;max-width:100%;height:auto;border:0;border-radius:0;background-color:#ffffff">
<?php else: ?>
<?= e($profile['name']) ?>
<?php endif; ?>
</a>
</td></tr>
<tr><td bgcolor="<?= e($paper) ?>" class="mail-inset" style="padding:30px 36px;border-bottom:1px solid #e3e8e4">
<div style="font:bold 12px/1.5 Arial,sans-serif;color:<?= e($clay) ?>;letter-spacing:2px;text-transform:uppercase">
<span style="display:inline-block;vertical-align:middle;width:30px;border-top:1px solid <?= e($clay) ?>;margin-right:10px"></span><?= e($section) ?></div>
<?php if ($title !== ''): ?>
<h1 class="mail-title" style="margin:9px 0 0;font:normal 43px/1.1 Georgia,serif;letter-spacing:-1px;color:<?= e($pine) ?>"><?php if ($break !== false): ?><?= e(substr($title, 0, $break)) ?> <em style="color:<?= e($link) ?>"><?= e(substr($title, $break+1)) ?></em><?php else: ?><?= e($title) ?><?php endif; ?></h1>
<?php endif; ?>
</td></tr>
<tr><td class="mail-inset" style="padding:28px 36px;font:16px/1.6 Arial,sans-serif;color:<?= e($ink) ?>;overflow-wrap:anywhere;word-break:break-word">
<?= $content ?>
</td></tr>
<tr><td class="mail-inset" bgcolor="<?= e($paper) ?>" style="padding:22px 36px;border-top:1px solid #e2e7e1;color:<?= e($ink) ?>;font:14px/1.6 Arial,sans-serif">
<strong style="color:<?= e($pine) ?>;font:normal 23px/1.4 Georgia,serif"><?= e($profile['name']) ?></strong><br>
<?= e($profile['address']) ?>
<div style="margin-top:8px">
<?php if ($phone !== ''): ?>
<a style="color:<?= e($link) ?>;font-weight:bold;display:inline-block;padding:10px 0" href="tel:<?= e($phone) ?>">Call <?= e($phone) ?></a> &nbsp; · &nbsp;
<?php endif; ?>
<a style="color:<?= e($link) ?>;font-weight:bold;display:inline-block;padding:10px 0" href="<?= e($contact) ?>">Clinic details</a>
</div>
<?php foreach ($legal as $line): ?><div><?= e((string)$line) ?></div><?php endforeach; ?>
</td></tr>
</table>
</td></tr>
</table>
</body></html>
