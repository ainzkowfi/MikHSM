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

  $galat = '';
  if (isset($_POST["submit"]) && isset($_FILES["UploadLogo"])) {
    if (!csrf_verify($_POST['_csrf'] ?? null)) {
      die('Invalid CSRF token.');
    }
    $logo_dir = "./img/";
    $uploadName = (string) ($_FILES["UploadLogo"]["name"] ?? '');
    $logo_file = $logo_dir . basename($uploadName);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($logo_file, PATHINFO_EXTENSION));

// Check if image file is a actual image or fake image

    $check = is_uploaded_file($_FILES["UploadLogo"]["tmp_name"] ?? '') ? getimagesize($_FILES["UploadLogo"]["tmp_name"]) : false;
    if ($check !== false) {
      if (in_array($currency, $cekindo['indo'])) {
        $galat = '<div class="box bg-danger"></i> Alert!<br> File name is : ' . e(basename((string) ($_FILES["UploadLogo"]["name"] ?? ''))) . '. </div>';
      } else {
        $galat = '<div class="box bg-danger"></i> Alert!<br> File name is : ' . e(basename((string) ($_FILES["UploadLogo"]["name"] ?? ''))) . '. </div>';
      }
      $uploadOk = 1;
    } else {
      if (in_array($currency, $cekindo['indo'])) {
        $galat = '<div class="box bg-danger"></i> Alert!<br>  File is not an image. </div>';
      } else {
        $galat = '<div class="box bg-danger"></i> Alert!<br>  File is not an image. </div>';
      }
      $uploadOk = 0;
    }


// Check file size
    if ($_FILES["UploadLogo"]["size"] > 2000000) {
      if (in_array($currency, $cekindo['indo'])) {
        $galat = '<div class="box bg-danger"></i> Alert!<br>  File is too large. </div>';
      } else {
        $galat = '<div class="box bg-danger"></i> Alert!<br> File is too large. </div>';
      }
      $uploadOk = 0;
    }
// Allow certain file formats
    if (basename($uploadName) !== "logo-" . $session . ".png") {
      if (in_array($currency, $cekindo['indo'])) {
        $galat = '<div class="box bg-danger"></i> Alert!<br>  Only logo-' . e($session) . '.png are allowed. </div>';
      } else {
        $galat = '<div class="box bg-danger"></i> Alert!<br>  Only logo-' . $session . '.png are allowed. </div>';
      }
      $uploadOk = 0;
    }
// Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
      if (in_array($currency, $cekindo['indo'])) {
        $galat = '<div class="box bg-danger"></i> Alert!<br>  File not uploaded. File name must be logo-'.$session.'.png</div>';
      } else {
        $galat = '<div class="box bg-danger"></i> Alert!<br>  File was not uploaded. File name must be  logo-'.$session.'.png</div>';
      }
    
// if everything is ok, try to upload file
    } else {
      if (move_uploaded_file($_FILES["UploadLogo"]["tmp_name"], $logo_file)) {
        if (in_array($currency, $cekindo['indo'])) {
          $galat = '<div class="box bg-success"></i> Alert!<br>  Success!</h5> The File ' . e(basename((string) ($_FILES["UploadLogo"]["name"] ?? ''))) . ' has been uploaded. </div>';
        } else {
          $galat = '<div class="box bg-success"></i> Alert!<br>  Success!</h5> The File ' . e(basename((string) ($_FILES["UploadLogo"]["name"] ?? ''))) . ' has been uploaded. </div>';
        }

      } else {
        if (in_array($currency, $cekindo['indo'])) {
          $galat = '<div class="box bg-danger"></i> Alert!<br>  There was an error uploading your file. File name must be logo-'.e($session).'.png </div>';
        } else {
          $galat = '<div class="box bg-danger"></i> Alert!<br>  There was an error uploading your file. File name must be  logo-'.$session.'.png </div>';
        }

      }
    }
//echo "<script>window.location='./admin.php?id=uplogo&session=".$session."'</script>";
  }
}
?>
<div class="row">
<div class="col-12">
  <div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa fa-upload"></i> <?= $_upload_logo ?></h3>
    </div>
    <div class="card-body">
      <div>
    <?= $galat; ?>
      <form class="stack-form" action="" method="post" enctype="multipart/form-data">
        <?= csrf_field(); ?>
        <div class="field">
          <label for="UploadLogo"><?= $_format_file_name ?> : logo-<?= e($session); ?>.png</label>
          <div class="input-group">
            <input id="UploadLogo" type="file" class="group-item" name="UploadLogo">
            <input class="btn btn-primary" type="submit" value="<?= $_upload ?>" title="Upload logo" name="submit">
          </div>
        </div>
      </form>
    </div>
      <div class="overflow mr-t-10">
      <table class="table table-bordered table-hover">
        <thead>
        <tr>
          <th><?= $_list_logo ?></th>
          <th><?= $_action ?></th>
        </tr>
      </thead>
      <tbody>
        <?php
        $dir = "./img";
      // Open a directory, and read its contents
        if (is_dir($dir)) {
          if ($dh = opendir($dir)) {
            while (($file = readdir($dh)) !== false) {
              if ($file != "." && $file != "..") {
                if (substr($file, 0, 5) != "logo-" ||
                  substr($file, -5) == ".html" ||
                  substr($file, -4) == ".php" ||
                  substr($file, -4) == ".jpg" ||
                  substr($file, -4) == ".bak") {
                } else { ?>
              
              <tr>
                <td><a href="javascript:window.open('./img/<?= $file; ?>','_blank','width=300,height=300')"><img height="30px" src="./img/<?= $file; ?>" title="Open <?= $file; ?>"></a><br><span><?= $file; ?></span></td>
                <td><a class="btn bg-danger" href="javascript:void(0)" onclick="if(confirm('Sure to delete <?= e($file); ?> ?')){window.location='./admin.php?id=remove-logo&logo=<?= urlencode((string)$file); ?>&session=<?= e($session) ?>&<?= csrf_query(); ?>'}else{}"><i class="fa fa-trash"></i> <?= $_delete ?></a>
                </td>
              </tr>
              
          <?php 
        }
      }
    }
    closedir($dh);
  }
}
?>
      </tbody>
    </table>
  </div>
  
  </div>
</div>
</div>
</div>