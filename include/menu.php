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
$activeHome = $activeUsers = $activeAddUser = $activeGenUser = $activeUserProfile = $activeAddProfile = $activeProfiles = $activeQuick = $activeVouchers = $activeHotspotActive = $activeHosts = $activeBindings = $activeCookies = $activeLease = $activeTraffic = $activeLog = $activeUserLog = $activeSel = $activeSett = $activeSettList = $activeAddRouter = $activeAbout = $activeUpload = $activeEditor = $activeSch = $mpage = '';

if (!isset($_SESSION["mikhmon"])) {
  header("Location:../admin.php?id=login");
} else {

  include('./include/version.php');

  $urlParts = explode("/", $url ?? '');
  $urlTail = end($urlParts);
  $isDashboard = ($hotspot ?? '') == "dashboard" || substr($urlTail, 0, 8) == "?session";

  if ($isDashboard) {
    $mpage = $_dashboard;
    $activeHome = "active";
  } elseif (($hotspot ?? '') == "quick-print" || ($hotspot ?? '') == "list-quick-print") {
    $mpage = $_quick_print;
    $activeQuick = "active";
  } elseif (($hotspot ?? '') == "users" || ($userbyprofile ?? '') != "" || ($hotspot ?? '') == "export-users" || ($removehotspotuserbycomment ?? '') != "" || ($removehotspotuser ?? '') != "" || ($removehotspotusers ?? '') != "" || ($disablehotspotuser ?? '') != "" || ($enablehotspotuser ?? '') != "") {
    $mpage = $_users;
    $activeUsers = "active";
  } elseif (($hotspotuser ?? '') == "add") {
    $mpage = $_users;
    $activeAddUser = "active";
  } elseif (($hotspotuser ?? '') == "generate") {
    $mpage = $_users;
    $activeGenUser = "active";
  } elseif (($userbyname ?? '') != "" || ($resethotspotuser ?? '') != "") {
    $mpage = $_users;
  } elseif (($hotspot ?? '') == "user-profiles") {
    $mpage = $_user_profile;
    $activeProfiles = "active";
  } elseif (($hotspot ?? '') == "active" || ($removeuseractive ?? '') != "") {
    $mpage = $_hotspot_active;
    $activeHotspotActive = "active";
  } elseif (($hotspot ?? '') == "hosts" || ($hotspot ?? '') == "hostp" || ($hotspot ?? '') == "hosta" || ($removehost ?? '') != "") {
    $mpage = $_hosts;
    $activeHosts = "active";
  } elseif (($hotspot ?? '') == "dhcp-leases") {
    $mpage = $_dhcp_leases;
    $activeLease = "active";
  } elseif (($minterface ?? '') == "traffic-monitor") {
    $mpage = $_traffic_monitor;
    $activeTraffic = "active";
  } elseif (($hotspot ?? '') == "ipbinding" || ($hotspot ?? '') == "binding" || ($removeipbinding ?? '') != "" || ($enableipbinding ?? '') != "" || ($disableipbinding ?? '') != "") {
    $mpage = $_ip_bindings;
    $activeBindings = "active";
  } elseif (($hotspot ?? '') == "template-editor") {
    $mpage = $_template_editor;
    $activeEditor = "active";
  } elseif (($hotspot ?? '') == "uplogo") {
    $mpage = $_upload_logo;
    $activeUpload = "active";
  } elseif (($hotspot ?? '') == "cookies" || ($removecookie ?? '') != "") {
    $mpage = $_hotspot_cookies;
    $activeCookies = "active";
  } elseif (($hotspot ?? '') == "log") {
    $mpage = $_hotspot_log;
    $activeLog = "active";
  } elseif (($report ?? '') == "userlog") {
    $mpage = $_user_log;
    $activeUserLog = "active";
  } elseif (($ppp ?? '') == "secrets" || ($ppp ?? '') == "addsecret" || ($enablesecr ?? '') != "" || ($disablesecr ?? '') != "" || ($removesecr ?? '') != "" || ($secretbyname ?? '') != "") {
    $mpage = $_ppp_secrets;
  } elseif (($ppp ?? '') == "profiles" || ($removepprofile ?? '') != "" || ($ppp ?? '') == "add-profile" || ($ppp ?? '') == "edit-profile") {
    $mpage = $_ppp_profiles;
  } elseif (($ppp ?? '') == "active" || ($removepactive ?? '') != "") {
    $mpage = $_ppp_active;
  } elseif (($sys ?? '') == "scheduler" || ($enablesch ?? '') != "" || ($disablesch ?? '') != "" || ($removesch ?? '') != "") {
    $mpage = $_system_scheduler;
    $activeSch = "active";
  } elseif (($report ?? '') == "selling" || ($report ?? '') == "resume-report") {
    $mpage = $_report;
    $activeSel = "active";
  } elseif (($userprofile ?? '') == "add") {
    $mpage = $_user_profile;
    $activeAddProfile = "active";
  } elseif (($userprofilebyname ?? '') != "") {
    $mpage = $_user_profile;
    $activeProfiles = "active";
  } elseif (($hotspot ?? '') == "users-by-profile") {
    $mpage = $_vouchers;
    $activeVouchers = "active";
  } elseif (($hotspot ?? '') == "about") {
    $mpage = $_about;
    $activeAbout = "active";
  } elseif (($id ?? '') == "sessions" || ($id ?? '') == "remove" || ($router ?? '') == "new") {
    $mpage = $_admin_settings;
    $activeSettList = "active";
  } elseif (($id ?? '') == "settings" && strpos((string) ($router ?? ''), 'new-') === 0) {
    $mpage = $_add_router;
    $activeAddRouter = "active";
  } elseif (($id ?? '') == "settings" || ($id ?? '') == "connect") {
    $mpage = $_session_settings;
    $activeSett = "active";
  } elseif (($id ?? '') == "about") {
    $mpage = $_about;
    $activeAbout = "active";
  } elseif (($id ?? '') == "uplogo") {
    $mpage = $_upload_logo;
    $activeUpload = "active";
  } elseif (($id ?? '') == "editor") {
    $mpage = $_template_editor;
    $activeEditor = "active";
  }
}

$didleto = ($idleto ?? '') != "disable" ? 'display:inline-flex;' : 'display:none;';
?>
<span style="display:none;" id="idto"><?= e($idleto ?? ''); ?></span>

<?php if (($id ?? '') != "") { ?>

<header id="navbar" class="navbar">
  <div class="navbar-left">
    <button id="openNav" class="icon-btn nav-toggle" type="button" aria-label="Open navigation" aria-controls="sidenav" aria-expanded="false"><i class="fa fa-bars"></i></button>
    <a id="brand" class="brand" href="./admin.php?id=sessions">MIKHMON</a>
    <span id="cpage" class="navbar-title"><?= e($mpage ?: 'MIKHMON'); ?></span>
  </div>
  <div class="navbar-right">
    <span class="navbar-timer" title="Idle timeout" style="<?= $didleto; ?>"><i class="fa fa-clock-o"></i><span id="timer"></span></span>
    <a id="logout" class="btn btn-ghost" href="./admin.php?id=logout"><i class="fa fa-sign-out"></i><span class="btn-label"><?= e($_logout ?? 'Logout'); ?></span></a>
  </div>
</header>

<aside id="sidenav" class="sidenav" aria-label="Navigation">
  <div class="sidenav-head">
    <a class="sidenav-brand" href="./admin.php?id=sessions"><img src="img/favicon.png" alt=""><span>MIKHMON</span></a>
    <button type="button" class="icon-btn" id="navClose" aria-label="Close navigation"><i class="fa fa-times"></i></button>
  </div>

  <div class="nav-identity">
    <span class="nav-identity-label">Router session</span>
    <strong><?= e(($sesname ?? '') !== '' ? $sesname : (($session ?? '') !== '' ? $session : 'Admin console')); ?></strong>
    <?php if (($hotspotname ?? '') !== '') { ?><small><?= e($hotspotname); ?></small><?php } ?>
  </div>

  <?php if (($id == "settings" && ($session ?? '') == "new") || ($id == "settings" && ($router ?? '') == "new")) {
  } else if ($id == "settings" || $id == "editor" || $id == "uplogo" || $id == "connect") { ?>
  <nav class="nav-group">
    <a class="connect <?= $activeHome; ?>" id="<?= e($session ?? ''); ?>&c=settings"><i class="fa fa-tachometer"></i> <?= e($_dashboard ?? ''); ?></a>
    <a href="./admin.php?id=settings&session=<?= e($session ?? ''); ?>" class="<?= $activeSett; ?>" title="Session settings"><i class="fa fa-gear"></i> <?= e($_session_settings ?? ''); ?></a>
    <a href="./admin.php?id=uplogo&session=<?= e($session ?? ''); ?>" class="<?= $activeUpload; ?>"><i class="fa fa-upload"></i> <?= e($_upload_logo ?? ''); ?></a>
    <a href="./admin.php?id=editor&template=default&session=<?= e($session ?? ''); ?>" class="<?= $activeEditor; ?>"><i class="fa fa-edit"></i> <?= e($_template_editor ?? ''); ?></a>
  </nav>
  <?php } ?>

  <nav class="nav-group">
    <div class="nav-label">Admin</div>
    <a href="./admin.php?id=sessions" class="<?= $activeSettList; ?>"><i class="fa fa-gear"></i> <?= e($_admin_settings ?? ''); ?></a>
    <a href="./admin.php?id=settings&router=new-<?= rand(1111, 9999); ?>" class="<?= $activeAddRouter; ?>"><i class="fa fa-plus"></i> <?= e($_add_router ?? ''); ?></a>
    <a href="./admin.php?id=about" class="<?= $activeAbout; ?>"><i class="fa fa-info-circle"></i> <?= e($_about ?? ''); ?></a>
  </nav>

  <nav class="nav-group nav-preferences">
    <div class="nav-label">Appearance</div>
    <label class="nav-field" for="themeSelect"><span>Theme</span>
      <select id="themeSelect" class="stheme">
        <option value=""><?= e($_theme ?? 'Theme'); ?></option>
        <?php for ($i = 0; $i < count($mtheme); $i++) { ?>
        <option value="<?= e($url ?? ''); ?>&set-theme=<?= e($mtheme[$i]); ?>"><?= e(ucfirst($mtheme[$i])); ?></option>
        <?php } ?>
      </select>
    </label>
    <label class="nav-field" for="langSelect"><span>Language</span>
      <select id="langSelect" class="slang">
        <option value=""><?= e($language ?? 'Language'); ?></option>
        <?php
        $fileList = glob('lang/*');
        foreach ($fileList as $filename) {
          if (is_file($filename)) {
            $code = substr(explode("/", $filename)[1], 0, -4);
            if ($code != "isocodelang") {
              echo '<option value="' . e($url ?? '') . '&setlang=' . e($code) . '">' . e($isocodelang[$code] ?? $code) . '</option>';
            }
          }
        }
        ?>
      </select>
    </label>
  </nav>

  <a class="nav-logout" href="./admin.php?id=logout"><i class="fa fa-sign-out"></i> <?= e($_logout ?? 'Logout'); ?></a>
</aside>

<div id="navScrim" class="nav-scrim" hidden></div>
<div id="notify"><div class="message"></div></div>
<div id="temp"></div>

<script>
$(document).ready(function(){
  $(".connect").click(function(){
    notify("<?= e($_connecting ?? ''); ?>");
    connect(this.id)
  });
  $(".stheme").change(function(){
    notify("<?= e($_loading_theme ?? ''); ?>");
    stheme(this.value)
  });
  $(".slang").change(function(){
    notify("<?= e($_loading ?? ''); ?>");
    stheme(this.value)
  });
});
</script>

<?php } else { ?>

<header id="navbar" class="navbar">
  <div class="navbar-left">
    <button id="openNav" class="icon-btn nav-toggle" type="button" aria-label="Open navigation" aria-controls="sidenav" aria-expanded="false"><i class="fa fa-bars"></i></button>
    <a id="brand" class="brand" href="./?session=<?= e($session ?? ''); ?>">MIKHMON</a>
    <span id="cpage" class="navbar-title"><?= e($mpage ?: 'MIKHMON'); ?></span>
  </div>
  <div class="navbar-right">
    <label class="navbar-router" title="Switch router">
      <i class="fa fa-server"></i>
      <select class="connect ses" aria-label="Router session">
        <option id="MikhmonSession" value="<?= e($session ?? ''); ?>"><?= e(($hotspotname ?? '') !== '' ? $hotspotname : ($session ?? '')); ?></option>
        <?php
        $configStore = $configStore ?? new ConfigStore();
        foreach ($configStore->allSessionNames() as $sesnameOpt) {
          if ($sesnameOpt === ($session ?? '')) { continue; }
          echo '<option value="' . e($sesnameOpt) . '">' . e($sesnameOpt) . '</option>';
        }
        ?>
      </select>
    </label>
    <span class="navbar-timer" title="Idle timeout" style="<?= $didleto; ?>"><i class="fa fa-clock-o"></i><span id="timer"></span></span>
    <a id="logout" class="btn btn-ghost" href="./?hotspot=logout&session=<?= e($session ?? ''); ?>"><i class="fa fa-sign-out"></i><span class="btn-label"><?= e($_logout ?? 'Logout'); ?></span></a>
  </div>
</header>

<aside id="sidenav" class="sidenav" aria-label="Navigation">
  <div class="sidenav-head">
    <a class="sidenav-brand" href="./?session=<?= e($session ?? ''); ?>"><img src="img/favicon.png" alt=""><span>MIKHMON</span></a>
    <button type="button" class="icon-btn" id="navClose" aria-label="Close navigation"><i class="fa fa-times"></i></button>
  </div>

  <div class="nav-identity">
    <span class="nav-identity-label">Hotspot</span>
    <strong><?= e(($identity ?? '') !== '' ? $identity : (($hotspotname ?? '') !== '' ? $hotspotname : ($session ?? ''))); ?></strong>
    <small><?= e($session ?? ''); ?></small>
  </div>

  <nav class="nav-group">
    <a href="./?session=<?= e($session ?? ''); ?>" class="<?= $activeHome; ?>"><i class="fa fa-dashboard"></i> <?= e($_dashboard ?? ''); ?></a>
  </nav>

  <nav class="nav-group">
    <div class="nav-label">Users</div>
    <a href="./?hotspot=users&profile=all&session=<?= e($session ?? ''); ?>" class="<?= $activeUsers; ?>"><i class="fa fa-list"></i> <?= e($_user_list ?? ''); ?></a>
    <a href="./?hotspot-user=add&session=<?= e($session ?? ''); ?>" class="<?= $activeAddUser; ?>"><i class="fa fa-user-plus"></i> <?= e($_add_user ?? ''); ?></a>
    <a href="./?hotspot-user=generate&session=<?= e($session ?? ''); ?>" class="<?= $activeGenUser; ?>"><i class="fa fa-users"></i> <?= e($_generate ?? ''); ?></a>
    <a href="./?hotspot=user-profiles&session=<?= e($session ?? ''); ?>" class="<?= $activeProfiles; ?>"><i class="fa fa-pie-chart"></i> <?= e($_user_profile ?? ''); ?></a>
    <a href="./?user-profile=add&session=<?= e($session ?? ''); ?>" class="<?= $activeAddProfile; ?>"><i class="fa fa-plus-square"></i> <?= e($_add_user_profile ?? ''); ?></a>
    <a href="./?hotspot=users-by-profile&session=<?= e($session ?? ''); ?>" class="<?= $activeVouchers; ?>"><i class="fa fa-ticket"></i> <?= e($_vouchers ?? ''); ?></a>
    <a href="./?hotspot=quick-print&session=<?= e($session ?? ''); ?>" class="<?= $activeQuick; ?>"><i class="fa fa-print"></i> <?= e($_quick_print ?? ''); ?></a>
  </nav>

  <nav class="nav-group">
    <div class="nav-label">Network</div>
    <a href="./?hotspot=active&session=<?= e($session ?? ''); ?>" class="<?= $activeHotspotActive; ?>"><i class="fa fa-wifi"></i> <?= e($_hotspot_active ?? ''); ?></a>
    <a href="./?hotspot=hosts&session=<?= e($session ?? ''); ?>" class="<?= $activeHosts; ?>"><i class="fa fa-laptop"></i> <?= e($_hosts ?? ''); ?></a>
    <a href="./?hotspot=ipbinding&session=<?= e($session ?? ''); ?>" class="<?= $activeBindings; ?>"><i class="fa fa-address-book"></i> <?= e($_ip_bindings ?? ''); ?></a>
    <a href="./?hotspot=cookies&session=<?= e($session ?? ''); ?>" class="<?= $activeCookies; ?>"><i class="fa fa-hourglass"></i> <?= e($_hotspot_cookies ?? ''); ?></a>
    <a href="./?hotspot=dhcp-leases&session=<?= e($session ?? ''); ?>" class="<?= $activeLease; ?>"><i class="fa fa-sitemap"></i> <?= e($_dhcp_leases ?? ''); ?></a>
    <a href="./?interface=traffic-monitor&session=<?= e($session ?? ''); ?>" class="<?= $activeTraffic; ?>"><i class="fa fa-area-chart"></i> <?= e($_traffic_monitor ?? ''); ?></a>
  </nav>

  <nav class="nav-group">
    <div class="nav-label">Logs and reports</div>
    <a href="./?hotspot=log&session=<?= e($session ?? ''); ?>" class="<?= $activeLog; ?>"><i class="fa fa-align-justify"></i> <?= e($_hotspot_log ?? ''); ?></a>
    <a href="./?report=userlog&idbl=<?= strtolower(date("M")) . date("Y"); ?>&session=<?= e($session ?? ''); ?>" class="<?= $activeUserLog; ?>"><i class="fa fa-users"></i> <?= e($_user_log ?? ''); ?></a>
    <a href="./?report=selling&idbl=<?= strtolower(date("M")) . date("Y"); ?>&session=<?= e($session ?? ''); ?>" class="<?= $activeSel; ?>"><i class="fa fa-money"></i> <?= e($_report ?? ''); ?></a>
  </nav>

  <nav class="nav-group">
    <div class="nav-label">System</div>
    <a href="./?system=scheduler&session=<?= e($session ?? ''); ?>" class="<?= $activeSch; ?>"><i class="fa fa-clock-o"></i> <?= e($_system_scheduler ?? ''); ?></a>
    <a href="./admin.php?id=reboot&session=<?= e($session ?? ''); ?>"><i class="fa fa-power-off"></i> <?= e($_system_reboot ?? ''); ?></a>
    <a href="./admin.php?id=shutdown&session=<?= e($session ?? ''); ?>"><i class="fa fa-power-off"></i> <?= e($_system_off ?? ''); ?></a>
  </nav>

  <nav class="nav-group">
    <div class="nav-label">Settings</div>
    <a href="./admin.php?id=settings&session=<?= e($session ?? ''); ?>"><i class="fa fa-gear"></i> <?= e($_session_settings ?? ''); ?></a>
    <a href="./admin.php?id=sessions"><i class="fa fa-gear"></i> <?= e($_admin_settings ?? ''); ?></a>
    <a href="./?hotspot=uplogo&session=<?= e($session ?? ''); ?>" class="<?= $activeUpload; ?>"><i class="fa fa-upload"></i> <?= e($_upload_logo ?? ''); ?></a>
    <a href="./?hotspot=template-editor&template=default&session=<?= e($session ?? ''); ?>" class="<?= $activeEditor; ?>"><i class="fa fa-edit"></i> <?= e($_template_editor ?? ''); ?></a>
    <a href="./?hotspot=about&session=<?= e($session ?? ''); ?>" class="<?= $activeAbout; ?>"><i class="fa fa-info-circle"></i> <?= e($_about ?? ''); ?></a>
  </nav>

  <nav class="nav-group nav-preferences">
    <div class="nav-label">Appearance</div>
    <label class="nav-field" for="themeSelect"><span>Theme</span>
      <select id="themeSelect" class="stheme">
        <option value=""><?= e($_theme ?? 'Theme'); ?></option>
        <?php for ($i = 0; $i < count($mtheme); $i++) { ?>
        <option value="<?= e($url ?? ''); ?>&set-theme=<?= e($mtheme[$i]); ?>"><?= e(ucfirst($mtheme[$i])); ?></option>
        <?php } ?>
      </select>
    </label>
    <label class="nav-field" for="langSelect"><span>Language</span>
      <select id="langSelect" class="slang">
        <option value=""><?= e($language ?? 'Language'); ?></option>
        <?php
        $fileList = glob('lang/*');
        foreach ($fileList as $filename) {
          if (is_file($filename)) {
            $code = substr(explode("/", $filename)[1], 0, -4);
            if ($code != "isocodelang") {
              echo '<option value="' . e($url ?? '') . '&setlang=' . e($code) . '">' . e($isocodelang[$code] ?? $code) . '</option>';
            }
          }
        }
        ?>
      </select>
    </label>
  </nav>

  <a class="nav-logout" href="./?hotspot=logout&session=<?= e($session ?? ''); ?>"><i class="fa fa-sign-out"></i> <?= e($_logout ?? 'Logout'); ?></a>
</aside>

<div id="navScrim" class="nav-scrim" hidden></div>
<div id="notify"><div class="message"></div></div>
<div id="temp"></div>

<script>
$(document).ready(function(){
  $(".connect").change(function(){
    notify("<?= e($_connecting ?? ''); ?>");
    connect(this.value)
  });
  $(".stheme").change(function(){
    notify("<?= e($_loading_theme ?? ''); ?>");
    stheme(this.value)
  });
  $(".slang").change(function(){
    notify("<?= e($_loading ?? ''); ?>");
    stheme(this.value)
  });
});
</script>

<?php } ?>

<div id="main">
<div id="loading" class="lds-dual-ring"></div>
<?php if (($hotspot ?? '') == 'template-editor' || ($id ?? '') == 'editor') {
echo '<div class="main-container">';
} else {
  echo '<div class="main-container" style="display:none">';
}
?>
