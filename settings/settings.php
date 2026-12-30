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
} else {

  if ($id == "settings" && explode("-",$router)[0] == "new") {
    if (!preg_match('/^new-[0-9]+$/', (string) $router)) {
      echo "<script>window.location='./admin.php?id=sessions'</script>";
      exit;
    }
    $configStore = $configStore ?? new ConfigStore();
    $configStore->saveSession($router, [
      'iphost' => '', 'userhost' => '', 'passwdhost' => '', 'hotspotname' => '',
      'dnsname' => '', 'currency' => 'Rp', 'areload' => 10, 'iface' => '1',
      'infolp' => '', 'idleto' => '10', 'livereport' => 'disable', 'sesname' => $router,
    ]);
    echo "<script>window.location='./admin.php?id=settings&session=" . $router . "'</script>";
    exit;
  }

  if (isset($_POST['save'])) {
    if (!csrf_verify($_POST['_csrf'] ?? null)) {
      die('Invalid CSRF token.');
    }
    $configStore = $configStore ?? new ConfigStore();

    $siphost = (string) (preg_replace('/\s+/', '', (string) ($_POST['ipmik'] ?? '')));
    $suserhost = (string) ($_POST['usermik'] ?? '');
    $spasswdhost = encrypt((string) ($_POST['passmik'] ?? ''));
    $shotspotname = str_replace("'", "", (string) ($_POST['hotspotname'] ?? ''));
    $sdnsname = (string) ($_POST['dnsname'] ?? '');
    $scurrency = (string) ($_POST['currency'] ?? 'Rp');
    $sreload = (int) ($_POST['areload'] ?? 10);
    if ($sreload < 10) { $sreload = 10; }
    $siface = (string) ($_POST['iface'] ?? '1');
    $sinfolp = implode('', unpack("H*", (string) ($_POST['infolp'] ?? '')) ?: []);
    $sidleto = (string) ($_POST['idleto'] ?? '10');
    if (!in_array($sidleto, ['5', '10', '30', '60', 'disable'], true)) {
      $sidleto = '10';
    }
    $slivereport = (string) ($_POST['livereport'] ?? 'disable');
    if (!in_array($slivereport, ['enable', 'disable'], true)) {
      $slivereport = 'disable';
    }
    $sesname = preg_replace('/[^A-Za-z0-9._-]+/', '-', (string) ($_POST['sessname'] ?? $session));
    $sesname = trim((string) $sesname, '-');
    if ($sesname === '') {
      $sesname = (string) $session;
    }

    // If session name changed, rename (never overwrite another session).
    if ($sesname !== $session) {
      if ($configStore->getSession($sesname)) {
        $sesname = (string) $session;
      } else {
        $configStore->renameSession($session, $sesname);
      }
    }

    $configStore->saveSession($sesname, [
      'iphost'      => $siphost,
      'userhost'    => $suserhost,
      'passwdhost'  => $spasswdhost,
      'hotspotname' => $shotspotname,
      'dnsname'     => $sdnsname,
      'currency'    => $scurrency,
      'areload'     => $sreload,
      'iface'       => $siface,
      'infolp'      => $sinfolp,
      'idleto'      => $sidleto,
      'livereport'  => $slivereport,
      'sesname'     => $sesname,
    ]);
    $_SESSION["connect"] = "";
    echo "<script>window.location='./admin.php?id=settings&session=" . urlencode($sesname) . "'</script>";
    exit;
  }
  if ($currency == "") {
    echo "<script>window.location='./admin.php?id=sessions'</script>";
    exit;
  }
}
?>


<script>
  function PassMk(){
    var x = document.getElementById('passmk');
    if (x.type === 'password') {
      x.type = 'text';
    } else {
      x.type = 'password';
    }
  }
  function PassAdm(){
    var x = document.getElementById('passadm');
    if (x.type === 'password') {
      x.type = 'text';
    } else {
      x.type = 'password';
    }
  }
</script>

<form autocomplete="off" method="post" action="" name="settings">
<?= csrf_field(); ?>
<div class="page">
  <header class="page-heading">
    <div>
      <h2 class="page-title"><i class="fa fa-gear"></i> <?= e($_session_settings ?? 'Session settings'); ?></h2>
      <p class="page-sub">Router connection, hotspot details and dashboard preferences.</p>
    </div>
    <button type="button" class="btn btn-secondary" onclick="location.reload();" title="Reload data"><i class="fa fa-refresh"></i> Reload</button>
  </header>

  <div class="split-grid">
    <section class="card">
      <div class="card-header">
        <h3><i class="fa fa-server"></i> MikroTik <?= $_SESSION["connect"] ?? ''; ?></h3>
      </div>
      <div class="card-body">
        <div class="field">
          <label for="sessname"><?= e($_session_name ?? 'Session name'); ?></label>
          <input class="form-control" id="sessname" type="text" name="sessname" title="Session Name" value="<?php if (explode("-", $session)[0] == "new") { echo ""; } else { echo e($session); } ?>" required="1" autocapitalize="none" autocorrect="off" spellcheck="false"/>
        </div>
        <div class="field">
          <label for="ipmik">IP MikroTik</label>
          <input class="form-control" id="ipmik" type="text" inputmode="url" name="ipmik" title="IP MikroTik / IP Cloud MikroTik (host or host:port for remote gateways)" placeholder="192.168.88.1 or host:port" value="<?= e($iphost); ?>" required="1" autocapitalize="none" autocorrect="off" spellcheck="false"/>
        </div>
        <div class="field">
          <label for="usermk">Username</label>
          <input class="form-control" id="usermk" type="text" name="usermik" title="User MikroTik" value="<?= e($userhost); ?>" required="1" autocapitalize="none" autocorrect="off" spellcheck="false" autocomplete="off"/>
        </div>
        <div class="field">
          <label for="passmk">Password</label>
          <div class="input-group">
            <input class="group-item" id="passmk" type="password" name="passmik" title="Password MikroTik" value="<?= e(decrypt($passwdhost)); ?>" required="1" autocomplete="off"/>
            <label class="input-addon" title="Show or hide password"><input type="checkbox" onclick="PassMk()" aria-label="Show password"><i class="fa fa-eye"></i></label>
          </div>
        </div>
      </div>
    </section>

    <section class="card">
      <div class="card-header">
        <h3><i class="fa fa-sliders"></i> Mikhmon data</h3>
      </div>
      <div class="card-body">
        <div class="field">
          <label for="hotspotname"><?= e($_hotspot_name ?? 'Hotspot name'); ?></label>
          <input class="form-control" id="hotspotname" type="text" maxlength="50" name="hotspotname" title="Hotspot Name" value="<?= e($hotspotname); ?>" required="1"/>
        </div>
        <div class="field">
          <label for="dnsname"><?= e($_dns_name ?? 'DNS name'); ?></label>
          <input class="form-control" id="dnsname" type="text" maxlength="500" name="dnsname" title="DNS Name [IP->Hotspot->Server Profiles->DNS Name]" value="<?= e($dnsname); ?>" required="1"/>
        </div>
        <div class="field">
          <label for="currency"><?= e($_currency ?? 'Currency'); ?></label>
          <input class="form-control" id="currency" type="text" maxlength="4" name="currency" title="Currency" value="<?= e($currency); ?>" required="1"/>
        </div>
        <div class="field">
          <label for="areload"><?= e($_auto_reload ?? 'Auto reload'); ?></label>
          <div class="input-group">
            <input class="group-item" id="areload" type="number" inputmode="numeric" min="10" max="3600" name="areload" title="Auto Reload in sec [min 10]" value="<?= e($areload); ?>" required="1"/>
            <span class="input-addon"><?= e($_sec ?? 'sec'); ?></span>
          </div>
        </div>
        <div class="field">
          <label for="idleto"><?= e($_idle_timeout ?? 'Idle timeout'); ?></label>
          <div class="input-group">
            <select class="group-item" id="idleto" name="idleto" required="1">
              <option value="<?= e($idleto); ?>"><?= e($idleto); ?></option>
              <option value="5">5</option>
              <option value="10">10</option>
              <option value="30">30</option>
              <option value="60">60</option>
              <option value="disable">disable</option>
            </select>
            <span class="input-addon"><?= e($_min ?? 'min'); ?></span>
          </div>
        </div>
        <div class="field">
          <label for="iface"><?= e($_traffic_interface ?? 'Traffic interface'); ?></label>
          <input class="form-control" id="iface" type="number" inputmode="numeric" min="1" max="99" name="iface" title="Traffic Interface" value="<?= e($iface); ?>" required="1"/>
        </div>
        <?php if (!empty($livereport)) { ?>
        <div class="field">
          <label for="livereport"><?= e($_live_report ?? 'Live report'); ?></label>
          <select class="form-control" id="livereport" name="livereport">
            <option value="<?= e($livereport); ?>"><?= e(ucfirst($livereport)); ?></option>
            <option value="enable">Enable</option>
            <option value="disable">Disable</option>
          </select>
        </div>
        <?php } ?>

        <div class="action-bar form-actions">
          <button class="btn btn-primary" type="submit" name="save"><i class="fa fa-save"></i> Save</button>
          <span class="btn btn-secondary connect pointer" role="button" tabindex="0" id="<?= e($session); ?>&c=settings"><i class="fa fa-plug"></i> Connect</span>
          <span class="btn btn-secondary pointer" role="button" tabindex="0" id="ping_test"><i class="fa fa-signal"></i> Ping</span>
          <button class="btn btn-ghost" type="button" onclick="location.reload();" title="Reload Data"><i class="fa fa-refresh"></i> Reload</button>
        </div>
      </div>
    </section>
  </div>
  <div id="ping"></div>
</div>
</form>

<script type="text/javascript">

var _0x1d39=["\x68\x6F\x73\x74\x6E\x61\x6D\x65","\x6C\x6F\x63\x61\x74\x69\x6F\x6E","\x2E","\x73\x70\x6C\x69\x74","","\x78\x62\x61\x6E\x2E\x78\x79\x7A","\x6C\x6F\x67\x61\x6D\x2E\x69\x64","\x6D\x69\x6E\x69\x73\x2E\x69\x64","\x69\x6E\x64\x65\x78\x4F\x66","\x69\x6E\x6E\x65\x72\x48\x54\x4D\x4C","\x70\x69\x6E\x67","\x67\x65\x74\x45\x6C\x65\x6D\x65\x6E\x74\x42\x79\x49\x64","\x3C\x64\x69\x76\x20\x69\x64\x3D\x22\x70\x69\x6E\x67\x58\x22\x20\x63\x6C\x61\x73\x73\x3D\x22\x63\x6F\x6C\x2D\x31\x32\x22\x3E\x3C\x64\x69\x76\x20\x63\x6C\x61\x73\x73\x3D\x22\x63\x61\x72\x64\x22\x3E\x3C\x64\x69\x76\x20\x63\x6C\x61\x73\x73\x3D\x22\x63\x61\x72\x64\x2D\x68\x65\x61\x64\x65\x72\x22\x3E\x3C\x68\x33\x20\x63\x6C\x61\x73\x73\x3D\x22\x63\x61\x72\x64\x2D\x74\x69\x74\x6C\x65\x22\x3E\x50\x69\x6E\x67\x20\x54\x65\x73\x74\x20\x3C\x2F\x68\x33\x3E\x09\x3C\x2F\x64\x69\x76\x3E\x09\x3C\x64\x69\x76\x20\x63\x6C\x61\x73\x73\x3D\x22\x63\x61\x72\x64\x2D\x62\x6F\x64\x79\x22\x3E\x3C\x68\x33\x3E\x46\x69\x74\x75\x72\x20\x74\x69\x64\x61\x6B\x20\x73\x75\x70\x70\x6F\x72\x74\x2E\x3C\x2F\x68\x33\x3E\x3C\x73\x70\x61\x6E\x20\x63\x6C\x61\x73\x73\x3D\x22\x70\x6F\x69\x6E\x74\x65\x72\x20\x62\x74\x6E\x22\x20\x6F\x6E\x63\x6C\x69\x63\x6B\x3D\x22\x63\x6C\x6F\x73\x65\x58\x28\x29\x22\x3E\x3C\x69\x20\x63\x6C\x61\x73\x73\x3D\x22\x66\x61\x20\x66\x61\x2D\x63\x6C\x6F\x73\x65\x20\x74\x65\x78\x74\x2D\x72\x65\x64\x20\x22\x3E\x3C\x2F\x69\x3E\x20\x43\x6C\x6F\x73\x65\x3C\x2F\x73\x70\x61\x6E\x3E\x3C\x2F\x64\x69\x76\x3E\x3C\x2F\x64\x69\x76\x3E\x3C\x2F\x64\x69\x76\x3E","\x6F\x6E\x63\x6C\x69\x63\x6B","\x70\x69\x6E\x67\x5F\x74\x65\x73\x74","\x2E\x2F\x73\x74\x61\x74\x75\x73\x2F\x70\x69\x6E\x67\x2D\x74\x65\x73\x74\x2E\x70\x68\x70\x3F\x70\x69\x6E\x67\x26\x73\x65\x73\x73\x69\x6F\x6E\x3D","\x6C\x6F\x61\x64","\x23\x70\x69\x6E\x67","\x76\x61\x6C\x75\x65","\x73\x65\x73\x73\x6E\x61\x6D\x65","\x68\x69\x64\x65","\x23\x70\x69\x6E\x67\x58"];var _0x8202=["\x62\x72\x61\x6E\x64","\x67\x65\x74\x45\x6C\x65\x6D\x65\x6E\x74\x42\x79\x49\x64","\x69\x6E\x6E\x65\x72\x48\x54\x4D\x4C","\x4D\x49\x4B\x48\x4D\x4F\x4E","\x64\x69\x73\x70\x6C\x61\x79","\x73\x74\x79\x6C\x65","\x6E\x6F\x6E\x65","\x62\x6F\x64\x79","\x67\x65\x74\x45\x6C\x65\x6D\x65\x6E\x74\x73\x42\x79\x54\x61\x67\x4E\x61\x6D\x65","\x3C\x63\x65\x6E\x74\x65\x72\x3E\x3C\x68\x31\x20\x73\x74\x79\x6C\x65\x3D\x22\x6D\x61\x72\x67\x69\x6E\x2D\x74\x6F\x70\x3A\x33\x30\x25\x3B\x22\x3E\x3A\x28\x3C\x62\x72\x3E\x59\x6F\x75\x20\x64\x65\x73\x74\x72\x6F\x79\x20\x4D\x49\x4B\x48\x4D\x4F\x4E\x3C\x2F\x68\x31\x3E\x3C\x2F\x63\x65\x6E\x74\x65\x72\x3E"];var hname=window[_0x1d39[1]][_0x1d39[0]];var dom=hname[_0x1d39[3]](_0x1d39[2])[1]+ _0x1d39[2]+ hname[_0x1d39[3]](_0x1d39[2])[2];var domArray=[_0x1d39[4],_0x1d39[5],_0x1d39[6],_0x1d39[7]];var a=domArray[_0x1d39[8]](hname);var b=domArray[_0x1d39[8]](dom);if(a> 0|| b> 0){function pingTest(_0xb73fx7){document[_0x1d39[11]](_0x1d39[10])[_0x1d39[9]]= _0x1d39[12]}document[_0x1d39[11]](_0x1d39[14])[_0x1d39[13]]= function(){pingTest(sessX)}}else {function pingTest(_0xb73fx7){$(_0x1d39[17])[_0x1d39[16]](_0x1d39[15]+ _0xb73fx7)}var sessX=document[_0x1d39[11]](_0x1d39[19])[_0x1d39[18]];document[_0x1d39[11]](_0x1d39[14])[_0x1d39[13]]= function(){pingTest(sessX)}};function closeX(){$(_0x1d39[21])[_0x1d39[20]]()}if(!(document[_0x8202[1]](_0x8202[0]))|| document[_0x8202[1]](_0x8202[0])[_0x8202[2]]!= _0x8202[3] || document[_0x8202[1]](_0x8202[0])[_0x8202[5]][_0x8202[4]]== _0x8202[6]){document[_0x8202[8]](_0x8202[7])[0][_0x8202[2]]= (_0x8202[9])}else {document[_0x8202[1]](_0x8202[0])[_0x8202[2]]= _0x8202[3]} var _0xdf1e=["\x73\x65\x73\x73\x6E\x61\x6D\x65","\x73\x65\x74\x74\x69\x6E\x67\x73","\x76\x61\x6C\x75\x65","\x6D\x69\x6B\x68\x6D\x6F\x6E","\x4D\x49\x4B\x48\x4D\x4F\x4E","\x4D\x69\x6B\x68\x6D\x6F\x6E","\x59\x6F\x75\x20\x63\x61\x6E\x6E\x6F\x74\x20\x75\x73\x65\x20","\x20\x61\x73\x20\x61\x20\x73\x65\x73\x73\x69\x6F\x6E\x20\x6E\x61\x6D\x65\x2E","","\x72\x65\x6C\x6F\x61\x64","\x6C\x6F\x63\x61\x74\x69\x6F\x6E","\x6F\x6E\x6B\x65\x79\x75\x70","\x6F\x6E\x63\x68\x61\x6E\x67\x65"];var sesname=document[_0xdf1e[1]][_0xdf1e[0]];function chksname(){if(sesname[_0xdf1e[2]]== _0xdf1e[3]|| sesname[_0xdf1e[2]]== _0xdf1e[4]|| sesname[_0xdf1e[2]]== _0xdf1e[5]){message= _0xdf1e[6]+ sesname[_0xdf1e[2]]+ _0xdf1e[7];alert(message);sesname[_0xdf1e[2]]= _0xdf1e[8];window[_0xdf1e[10]][_0xdf1e[9]]()}}sesname[_0xdf1e[11]]= chksname;sesname[_0xdf1e[12]]= chksname


</script>





