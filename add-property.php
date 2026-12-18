<?php
require 'includes/db.php'; require 'includes/functions.php'; require_login();
if(current_user()['role']!=='landlord'){ http_response_code(403); exit('Landlord account required.'); }
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $title=trim($_POST['title']??''); $desc=trim($_POST['description']??''); $loc=trim($_POST['location']??'');
  $price=$_POST['monthly_price']??''; $type=$_POST['property_type']??''; $beds=$_POST['bedrooms']??1;
  if(!$title||!$desc||!$loc||!is_numeric($price)||(float)$price<=0||!in_array($type,['house','apartment','room'],true)) $error='Please complete all required fields with valid values.';
  else {
    $imagePath=null;
    if(isset($_FILES['photo']) && $_FILES['photo']['error']===UPLOAD_ERR_OK){
      $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
      $mime=(new finfo(FILEINFO_MIME_TYPE))->file($_FILES['photo']['tmp_name']);
      if(!isset($allowed[$mime]) || $_FILES['photo']['size']>3*1024*1024) $error='Use a JPG, PNG or WEBP image under 3 MB.';
      else { $name=bin2hex(random_bytes(12)).'.'.$allowed[$mime]; if(move_uploaded_file($_FILES['photo']['tmp_name'],__DIR__.'/uploads/'.$name)) $imagePath='uploads/'.$name; }
    }
    if(!$error){ $s=$pdo->prepare('INSERT INTO properties(landlord_id,title,description,location,monthly_price,property_type,bedrooms,image_path) VALUES(?,?,?,?,?,?,?,?)');
      $s->execute([current_user()['id'],$title,$desc,$loc,$price,$type,max(1,(int)$beds),$imagePath]); header('Location: dashboard.php'); exit; }
  }
}
$pageTitle='Add property'; require 'includes/header.php';
?>
<section class="form-wrap"><form class="panel" method="post" enctype="multipart/form-data"><h1>List a property</h1>
<?php if($error): ?><p class="alert"><?= e($error) ?></p><?php endif; ?>
<label>Property title<input name="title" required></label><label>Description<textarea name="description" rows="4" required></textarea></label>
<label>Location<input name="location" required></label><label>Monthly price<input type="number" name="monthly_price" min="1" step="0.01" required></label>
<label>Property type<select name="property_type"><option value="house">House</option><option value="apartment">Apartment</option><option value="room">Room</option></select></label>
<label>Bedrooms<input type="number" name="bedrooms" min="1" max="30" value="1"></label><label>Photo (optional)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
<button class="button full">Publish property</button></form></section>
<?php require 'includes/footer.php'; ?>
