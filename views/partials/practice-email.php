<?php
use App\Services\SeoService;
$home = SeoService::publicUrl('/');
$contact = SeoService::publicUrl('/contact');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="x-apple-disable-message-reformatting">
<title><?= e($title ?: $profile['name']) ?></title>
<style>
@media only screen and (max-width:480px) {
  .mail-inset {padding:22px 20px!important}
  .mail-title {font-size:31px!important}
  .mail-frame {padding:10px 6px!important}
}
</style>
</head>
<body style="margin:0;padding:0;background:#f5f3ec;font-family:Arial,Helvetica,sans-serif;color:#193f3b">
<div style="display:none;max-height:0;overflow:hidden;mso-hide:all"><?= e($preview) ?></div>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" bgcolor="#f5f3ec">
<tr><td align="center" class="mail-frame" style="padding:32px 12px">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ffffff" style="max-width:600px;border:1px solid #dbe3de;border-radius:16px;overflow:hidden;table-layout:fixed">
<tr><td align="center" style="padding:21px 12px">
<a href="<?= e($home) ?>" style="color:#103b37;text-decoration:none;font:bold 18px Arial,sans-serif">
<?php if ($logo !== ''): ?>
<img src="<?= e($logo) ?>" alt="<?= e($profile['name']) ?>" width="206" style="display:block;width:206px;max-width:100%;height:auto;border:0">
<?php else: ?>
<?= e($profile['name']) ?>
<?php endif; ?>
</a>
</td></tr>
<tr><td bgcolor="#103b37" class="mail-inset" style="padding:30px 36px;border-bottom:4px solid #c87954">
<div style="font:bold 12px/1.5 Arial,sans-serif;color:#bce5d9;letter-spacing:2px;text-transform:uppercase"><?= e($section) ?></div>
<?php if ($title !== ''): ?>
<h1 class="mail-title" style="margin:8px 0 0;font:normal 38px/1.16 Georgia,serif;color:#ffffff"><?= e($title) ?></h1>
<?php endif; ?>
</td></tr>
<tr><td class="mail-inset" style="padding:28px 36px;font:16px/1.6 Arial,sans-serif;color:#193f3b;overflow-wrap:anywhere;word-break:break-word">
<?= $content ?>
</td></tr>
<tr><td class="mail-inset" bgcolor="#fbfaf6" style="padding:22px 36px;border-top:1px solid #e2e7e1;color:#45605b;font:14px/1.6 Arial,sans-serif">
<strong style="color:#103b37;font-size:16px"><?= e($profile['name']) ?></strong><br>
<?= e($profile['address']) ?>
<div style="margin-top:8px">
<?php if ($phone !== ''): ?>
<a style="color:#00645e;font-weight:bold;display:inline-block;padding:10px 0" href="tel:<?= e($phone) ?>">Call <?= e($phone) ?></a> &nbsp; · &nbsp;
<?php endif; ?>
<a style="color:#00645e;font-weight:bold;display:inline-block;padding:10px 0" href="<?= e($contact) ?>">Clinic details</a>
</div>
<?php foreach ($legal as $line): ?><div><?= e((string)$line) ?></div><?php endforeach; ?>
</td></tr>
</table>
</td></tr>
</table>
</body></html>
