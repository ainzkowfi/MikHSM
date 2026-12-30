<?php if (!defined('MIKHMON_ROOT')) { require_once __DIR__ . '/../bootstrap.php'; }

/*
 *  Copyright (C) 2018 Laksamadi Guko.
 *
 *  This program is free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 2 of the License, or
 *  (at your option) any later version.
 *
 *  This program is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  You should have received a copy of the GNU General Public License
 *  along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */
if (!isset($_SESSION["mikhmon"])) {
  header("Location:../admin.php?id=login");
  exit;
}

$configStore = $configStore ?? new ConfigStore();

// Deterministic accent color per router card.
$color = ['bg-blue', 'bg-indigo', 'bg-purple', 'bg-pink', 'bg-red', 'bg-orange', 'bg-green', 'bg-teal', 'bg-cyan', 'bg-grey', 'bg-light-blue'];

if (isset($_POST['save'])) {
  if (!csrf_verify($_POST['_csrf'] ?? null)) {
    die('Invalid CSRF token.');
  }
  $suseradm = trim((string) ($_POST['useradm'] ?? ''));
  $spassPlain = (string) ($_POST['passadm'] ?? '');
  $qrbt = (string) ($_POST['qrbt'] ?? 'disable');
  if ($suseradm === '' || $spassPlain === '') {
    die('Username and password are required.');
  }
  if (!in_array($qrbt, ['enable', 'disable'], true)) {
    $qrbt = 'disable';
  }
  $spassadm = encrypt($spassPlain);

  $configStore->setAdmin($suseradm, $spassadm, $qrbt);

  $gen = '<?php $qrbt="' . preg_replace('/[^a-z]/', '', $qrbt) . '";?>';
  $key = './include/quickbt.php';
  $handle = fopen($key, 'w');
  if ($handle) {
    fwrite($handle, $gen);
    fclose($handle);
  }
  echo "<script>window.location='./admin.php?id=sessions'</script>";
  exit;
}

$sessionNames = $configStore->allSessionNames();
$routerCount = count(array_filter($sessionNames, static fn($v) => $v !== ''));
?>
<script>
  function Pass(id){
    var x = document.getElementById(id);
    if (x.type === 'password') {
    x.type = 'text';
    } else {
    x.type = 'password';
    }
  }
</script>

<div class="page">
  <header class="page-heading">
    <div>
      <h2 class="page-title"><i class="fa fa-gear"></i> <?= e($_admin_settings ?? ''); ?></h2>
      <p class="page-sub">Manage router sessions and your admin account.</p>
    </div>
    <button class="btn btn-secondary" onclick="location.reload();" title="Reload data"><i class="fa fa-refresh"></i> Reload</button>
  </header>

  <div class="split-grid">
    <section class="card">
      <div class="card-header">
        <h3><i class="fa fa-server"></i> <?= e($_router_list ?? 'Router list'); ?> <span class="count-badge"><?= (int) $routerCount; ?></span></h3>
        <a class="btn btn-primary btn-sm" href="./admin.php?id=settings&router=new-<?= rand(1111, 9999); ?>"><i class="fa fa-plus"></i> <?= e($_add_router ?? 'Add router'); ?></a>
      </div>
      <div class="card-body">
        <?php if ($routerCount === 0) { ?>
        <div class="empty-state">
          <div class="empty-icon"><i class="fa fa-server"></i></div>
          <h4>No routers yet</h4>
          <p>Add a MikroTik router to start monitoring hotspot users, traffic and sales.</p>
          <a class="btn btn-primary" href="./admin.php?id=settings&router=new-<?= rand(1111, 9999); ?>"><i class="fa fa-plus"></i> Add your first router</a>
        </div>
        <?php } else { ?>
        <div class="router-list">
          <?php
          $ci = 0;
          foreach ($sessionNames as $value) {
            if ($value === '') { continue; }
            $row = $configStore->getSession($value);
            $hsName = (string) ($row['hotspotname'] ?? '');
            $ipHost = (string) ($row['iphost'] ?? '');
            $colorClass = $color[$ci % count($color)];
            $ci++;
            ?>
          <article class="router-card">
            <div class="router-main">
              <div class="router-icon <?= e($colorClass); ?>"><i class="fa fa-server"></i></div>
              <div class="router-info">
                <h4><?= e($hsName !== '' ? $hsName : (string) $value); ?></h4>
                <p><span class="tag"><?= e($_session_name ?? 'Session'); ?></span> <?= e($value); ?></p>
                <?php if ($ipHost !== '') { ?><p class="router-ip"><i class="fa fa-globe"></i> <?= e($ipHost); ?></p><?php } ?>
              </div>
            </div>
            <div class="router-actions action-bar">
              <span class="btn btn-primary btn-sm connect pointer" role="button" tabindex="0" id="<?= e($value); ?>"><i class="fa fa-external-link"></i> <?= e($_open ?? 'Open'); ?></span>
              <a class="btn btn-secondary btn-sm" href="./admin.php?id=settings&amp;session=<?= urlencode($value); ?>"><i class="fa fa-edit"></i> <?= e($_edit ?? 'Edit'); ?></a>
              <a class="btn btn-danger-ghost btn-sm" href="javascript:void(0)" onclick="if(confirm('Delete router session <?= e(addslashes($value)); ?> (<?= e(addslashes($hsName)); ?>)?')){loadpage('./admin.php?id=remove-session&amp;session=<?= urlencode($value); ?>&amp;_csrf=<?= urlencode(csrf_token()); ?>')}else{}"><i class="fa fa-trash"></i> <?= e($_delete ?? 'Delete'); ?></a>
            </div>
          </article>
          <?php } ?>
        </div>
        <?php } ?>
      </div>
    </section>

    <section class="card">
      <div class="card-header">
        <h3><i class="fa fa-user-circle"></i> <?= e($_admin ?? 'Admin'); ?></h3>
      </div>
      <div class="card-body">
        <form class="stack-form" autocomplete="off" method="post" action="">
          <?= csrf_field(); ?>
          <div class="field">
            <label for="useradm"><?= e($_user_name ?? 'Username'); ?></label>
            <input class="form-control" id="useradm" type="text" name="useradm" title="Admin username" value="<?= e($useradm); ?>" required="1" autocapitalize="none" autocorrect="off" spellcheck="false" autocomplete="username"/>
          </div>
          <div class="field">
            <label for="passadm"><?= e($_password ?? 'Password'); ?></label>
            <div class="input-group">
              <input class="group-item" id="passadm" type="password" name="passadm" title="Admin password" value="<?= e(decrypt($passadm)); ?>" required="1" autocomplete="new-password"/>
              <label class="input-addon" title="Show or hide password"><input type="checkbox" onclick="Pass('passadm')" aria-label="Show password"><i class="fa fa-eye"></i></label>
            </div>
          </div>
          <div class="field">
            <label for="qrbtsel"><?= e($_quick_print ?? 'Quick print'); ?> QR</label>
            <select class="form-control" id="qrbtsel" name="qrbt">
              <option><?= e($qrbt); ?></option>
              <option>enable</option>
              <option>disable</option>
            </select>
          </div>
          <div class="action-bar form-actions">
            <button class="btn btn-primary" type="submit" name="save"><i class="fa fa-save"></i> <?= e($_save ?? 'Save'); ?></button>
            <button class="btn btn-secondary" type="button" onclick="location.reload();" title="Reload data"><i class="fa fa-refresh"></i> Reload</button>
          </div>
        </form>
        <div class="form-meta">
          <span id="loadV">v<?= e($_SESSION['v'] ?? ''); ?></span>
          <b id="newVer" class="text-green"></b>
        </div>
      </div>
    </section>
  </div>
</div>

<script>
  var _0x7470=["\x68\x6f\x73\x74\x6e\x61\x6d\x65","\x6c\x6f\x63\x61\x74\x69\x6f\x6e","\x2e","\x73\x70\x6c\x69\x74","\x6d\x69\x6b\x68\x6d\x6f\x6e\x2e\x6f\x6e\x6c\x69\x6e\x65","\x78\x62\x61\x6e\x2e\x78\x79\x7a","\x6c\x6f\x67\x61\x6d\x2e\x69\x64","\x6d\x69\x6e\x69\x73\x2e\x69\x64","\x69\x6e\x64\x65\x78\x4f\x66","\x3c\x73\x70\x61\x6e\x20\x3e\x3c\x69\x20\x63\x6c\x61\x73\x73\x3d\x22\x74\x65\x78\x74\x2d\x77\x68\x69\x74\x65\x20\x66\x61\x20\x66\x61\x2d\x69\x6e\x66\x6f\x2d\x63\x69\x72\x63\x6c\x65\x22\x3e\x3c\x2f\x69\x3e\x20\x3c\x61\x20\x63\x6c\x61\x73\x73\x3d\x22\x74\x65\x78\x74\x2d\x62\x6c\x75\x65\x22\x20\x68\x72\x65\x66\x3d\x22\x2e\x2f\x61\x64\x6d\x69\x6e\x2e\x70\x68\x70\x3f\x69\x64\x3d\x61\x62\x6f\x75\x74\x22\x3e\x43\x68\x65\x63\x6b\x20\x55\x70\x64\x61\x74\x65\x3c\x2f\x61\x3e\x3c\x2f\x73\x70\x61\x6e\x3e","\x68\x74\x6d\x6c","\x23\x6e\x65\x77\x56\x65\x72","\x68\x74\x74\x70\x73\x3a\x2f\x2f\x72\x61\x77\x2e\x67\x69\x74\x68\x75\x62\x75\x73\x65\x72\x63\x6f\x6e\x74\x65\x6e\x74\x2e\x63\x6f\x6d\x2f\x6c\x61\x6b\x73\x61\x31\x39\x2f\x6d\x69\x6b\x68\x6d\x6f\x6e\x76\x33\x2f\x6d\x61\x73\x74\x65\x72\x2f\x76\x65\x72\x73\x6f\x6e\x2e\x74\x78\x74\x3f\x74\x3d","\x72\x61\x6e\x64\x6f\x6d","\x66\x6c\x6f\x6f\x72","\x76","\x76\x65\x72\x73\x69\x6f\x6e","","\x72\x65\x70\x6c\x61\x63\x65","\x69\x6e\x6e\x65\x72\x48\x54\x4d\x4c","\x6c\x6f\x61\x64\x56","\x67\x65\x74\x45\x6c\x65\x6d\x65\x6e\x74\x42\x79\x49\x64","\x20","\x75\x70\x64\x61\x74\x65\x64","\x2d","\x4e\x65\x77\x20\x56\x65\x72\x73\x69\x6f\x6e\x20","\x3c\x62\x72\x3e\x3c\x73\x70\x61\x6e\x20\x3e\x3c\x69\x20\x63\x6c\x61\x73\x73\x3d\x22\x74\x65\x78\x74\x2d\x77\x68\x69\x74\x65\x20\x66\x61\x20\x66\x61\x2d\x69\x6e\x66\x6f\x2d\x63\x69\x72\x63\x6c\x65\x22\x3e\x3c\x2f\x69\x3e\x20\x3c\x61\x20\x63\x6c\x61\x73\x73\x3d\x22\x74\x65\x78\x74\x2d\x62\x6c\x75\x65\x22\x20\x68\x72\x65\x66\x3d\x22\x2e\x2f\x61\x64\x6d\x69\x6e\x2e\x70\x68\x70\x3f\x69\x64\x3d\x61\x62\x6f\x75\x74\x22\x3e\x43\x68\x65\x63\x6b\x20\x55\x70\x64\x61\x74\x65\x3c\x2f\x61\x3e\x3c\x2f\x73\x70\x61\x6e\x3e","\x3c\x73\x70\x61\x6e\x20\x3e\x3c\x69\x20\x63\x6c\x61\x73\x73\x3d\x22\x74\x65\x78\x74\x2d\x77\x68\x69\x74\x65\x20\x66\x61\x20\x66\x61\x2d\x69\x6e\x66\x6f\x2d\x63\x69\x72\x63\x6c\x65\x22\x3e\x3c\x2f\x69\x3e\x20\x3c\x61\x20\x63\x6c\x61\x73\x73\x3d\x22\x74\x65\x78\x74\x2d\x62\x6c\x75\x65\x22\x20\x68\x72\x65\x66\x3d\x22\x2e\x2f\x61\x64\x6d\x69\x6e\x2e\x70\x68\x70\x3f\x69\x64\xx3d\x61\x62\x6f\x75\x74\x22\x3e\x43\x68\x65\x63\x6b\x20\x55\x70\x64\x61\x74\x65\x3c\x2f\x61\x3e\x3c\x2f\x73\x70\x61\x6e\x3e","\x6c\x6f\x67","\x67\x65\x74\x4a\x53\x4f\x4e"];var hname=window[_0x7470[1]][_0x7470[0]];var dom=hname[_0x7470[3]](_0x7470[2])[1]+ _0x7470[2]+ hname[_0x7470[3]](_0x7470[2])[2];var domArray=[_0x7470[4],_0x7470[5],_0x7470[6],_0x7470[7]];var a=domArray[_0x7470[8]](hname);var b=domArray[_0x7470[8]](dom);if(a>  -1|| b>  -1){}else{$(_0x7470[12])[_0x7470[11]](_0x7470[10])};$[_0x7470[31]](_0x7470[13]+ Math[_0x7470[15]](Math[_0x7470[14]]()* 999999999)+ _0x7470[2]+ Math[_0x7470[15]](Math[_0x7470[14]]()* 999999999),function(_0xc7b4x7){var _0xc7b4x8=_0xc7b4x7[_0x7470[16]];var _0xc7b4x9=_0xc7b4x8[_0x7470[17]];var _0xc7b4xa=document[_0x7470[22]](_0x7470[21])[_0x7470[20]][_0x7470[19]](_0x7470[16],_0x7470[18]);var _0xc7b4xb=_0xc7b4xa[_0x7470[3]](_0x7470[23])[1];var _0xc7b4xc=_0xc7b4xa[_0x7470[3]](_0x7470[23])[0];var _0xc7b4xd=_0xc7b4x9[_0x7470[3]](_0x7470[23])[1];var _0xc7b4xe=_0xc7b4x9[_0x7470[3]](_0x7470[23])[0];var _0xc7b4xf=_0xc7b4xa[_0x7470[3]](_0x7470[23])[2];var _0xc7b4x10=_0xc7b4x9[_0x7470[3]](_0x7470[23])[2];var _0xc7b4x11=_0xc7b4x10[_0x7470[3]](_0x7470[2])[0];var _0xc7b4x12=_0xc7b4x10[_0x7470[3]](_0x7470[2])[1];var _0xc7b4x13=_0xc7b4x10[_0x7470[3]](_0x7470[2])[2];var _0xc7b4x14=_0xc7b4xf[_0x7470[3]](_0x7470[2])[0];var _0xc7b4x15=_0xc7b4xf[_0x7470[3]](_0x7470[2])[1];var _0xc7b4x16=_0xc7b4xf[_0x7470[3]](_0x7470[2])[2];var _0xc7b4x17=(_0xc7b4x11+ _0xc7b4x12+ _0xc7b4x13);var _0xc7b4x18=(_0xc7b4x14+ _0xc7b4x15+ _0xc7b4x16);console[_0x7470[30]](_0xc7b4x18+ _0x7470[23]+ _0xc7b4x17);if(parseInt(_0xc7b4xe)> parseInt(_0xc7b4xc)){$(_0x7470[12])[_0x7470[11]](_0x7470[27]+ _0xc7b4x9+ _0x7470[28])}else {if(parseInt(_0xc7b4xe)== parseInt(_0xc7b4xc)){if(parseInt(_0xc7b4xd)> parseInt(_0xc7b4xb)){$(_0x7470[12])[_0x7470[11]](_0x7470[27]+ _0xc7b4x9+ _0x7470[28])}else {if(parseInt(_0xc7b4x17)> parseInt(_0xc7b4x18)){$(_0x7470[12])[_0x7470[11]](_0x7470[27]+ _0xc7b4x9+ _0x7470[28])}else {$(_0x7470[12])[_0x7470[11]](_0x7470[29])}}}else {$(_0x7470[12])[_0x7470[11]](_0x7470[29])}}})
</script>