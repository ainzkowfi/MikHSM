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
?>

<main class="auth-page">
  <section class="auth-card" aria-labelledby="loginTitle">
    <div class="auth-brand">
      <img src="img/favicon.png" alt="">
      <span>MIKHMON</span>
    </div>
    <h1 id="loginTitle"><?= e($_please_login ?? 'Please login'); ?></h1>
    <p class="auth-sub">Sign in to manage your hotspot routers.</p>

    <form class="auth-form" autocomplete="off" action="" method="post">
      <?= csrf_field(); ?>
      <div class="field">
        <label for="_username">Username</label>
        <input class="form-control" type="text" name="user" id="_username" placeholder="Username" required="1" autofocus autocomplete="username" autocapitalize="none" autocorrect="off" spellcheck="false" enterkeyhint="next">
      </div>
      <div class="field">
        <label for="_password">Password</label>
        <input class="form-control" type="password" name="pass" id="_password" placeholder="Password" required="1" autocomplete="current-password" enterkeyhint="go">
      </div>
      <?php if (!empty($error)) { ?>
      <div class="alert alert-error" role="alert"><?= $error; ?></div>
      <?php } ?>
      <button class="btn btn-primary btn-block btn-lg" type="submit" name="login" value="Login"><i class="fa fa-sign-in"></i> Login</button>
    </form>
  </section>
</main>
