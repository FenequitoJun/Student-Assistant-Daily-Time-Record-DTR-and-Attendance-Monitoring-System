<?php
require_once __DIR__.'/includes/bootstrap.php';
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $username=trim($_POST['username']??'');$password=$_POST['password']??'';$confirm=$_POST['confirm_password']??'';
 $sn=trim($_POST['student_number']??'');$first=trim($_POST['first_name']??'');$last=trim($_POST['last_name']??'');
 $email=trim($_POST['email']??'');$dept=trim($_POST['department']??'');$contact=trim($_POST['contact_number']??'');
 if(!preg_match('/^[A-Za-z0-9_.-]{4,50}$/',$username))$errors[]='Username must be 4–50 characters (letters, numbers, dot, underscore, hyphen).';
 if(strlen($password)<10)$errors[]='Password must be at least 10 characters.';
 if($password!==$confirm)$errors[]='Passwords do not match.';
 if(!$sn||!$first||!$last||!$dept)$errors[]='Complete all required student information.';
 if(!filter_var($email,FILTER_VALIDATE_EMAIL))$errors[]='Enter a valid email.';
 $uploads=['Registration Form'=>$_FILES['registration_form']??null,'Student ID'=>$_FILES['student_id']??null];
 foreach($uploads as $label=>$f){if(!$f||$f['error']!==UPLOAD_ERR_OK)$errors[]="Upload your $label.";elseif($f['size']>MAX_UPLOAD_BYTES)$errors[]="$label must be 5 MB or smaller.";}
 if(!$errors){
  try{
   $pdo=getPDO();$q=$pdo->prepare('SELECT user_id FROM users WHERE username=?');$q->execute([$username]);if($q->fetch())$errors[]='Username already exists.';
   $q=$pdo->prepare("SELECT application_id FROM registration_applications WHERE student_number=? AND status='Pending'");$q->execute([$sn]);if($q->fetch())$errors[]='A pending application already exists for this student number.';
   $saved=[];$finfo=new finfo(FILEINFO_MIME_TYPE);$types=['image/jpeg'=>'jpg','image/png'=>'png','application/pdf'=>'pdf'];
   if(!$errors){
    if(!is_dir(DOCUMENT_STORAGE_PATH)&&!mkdir(DOCUMENT_STORAGE_PATH,0700,true)&&!is_dir(DOCUMENT_STORAGE_PATH))throw new RuntimeException('Cannot create private upload folder. Check config/app.php and permissions.');
    foreach($uploads as $label=>$f){$mime=$finfo->file($f['tmp_name']);if(!isset($types[$mime])){$errors[]="$label must be JPG, PNG, or PDF.";break;}
     $saved[$label]=['tmp'=>$f['tmp_name'],'path'=>DOCUMENT_STORAGE_PATH.DIRECTORY_SEPARATOR.bin2hex(random_bytes(18)).'.'.$types[$mime],'name'=>basename($f['name']),'mime'=>$mime,'size'=>(int)$f['size']];}
   }
   if(!$errors){
    $pdo->beginTransaction();
    $q=$pdo->prepare("INSERT INTO users(username,password_hash,role,account_status) VALUES(?,?,'student_assistant','pending')");
    $q->execute([$username,password_hash($password,PASSWORD_DEFAULT)]);$uid=(int)$pdo->lastInsertId();
    $q=$pdo->prepare('INSERT INTO registration_applications(user_id,student_number,first_name,last_name,email,department,contact_number) VALUES(?,?,?,?,?,?,?)');
    $q->execute([$uid,$sn,$first,$last,$email,$dept,$contact?:null]);$aid=(int)$pdo->lastInsertId();
    $q=$pdo->prepare('INSERT INTO application_documents(application_id,document_type,file_path,original_filename,mime_type,file_size) VALUES(?,?,?,?,?,?)');
    foreach($saved as $label=>$d){if(!move_uploaded_file($d['tmp'],$d['path']))throw new RuntimeException('Could not save uploaded document. Check folder permissions.');$q->execute([$aid,$label,$d['path'],$d['name'],$d['mime'],$d['size']]);}
    log_action($pdo,$uid,"Submitted registration application #$aid");$pdo->commit();
    header('Location: '.APP_BASE_URL.'/login.php?registered=1');exit;
   }
  }catch(Throwable $x){if(isset($pdo)&&$pdo->inTransaction())$pdo->rollBack();foreach(($saved??[]) as $d)if(is_file($d['path']))@unlink($d['path']);$errors[]=$x instanceof RuntimeException?$x->getMessage():'Registration failed. Check database setup.';error_log((string)$x);}
 }
}
page_start('Student Registration');
?>
<section class="card"><h1>Student Registration</h1><p class="muted">Submit your details and both documents. Your account remains pending until administrator review.</p>
<?php foreach($errors as $er):?><div class="notice error"><?=e($er)?></div><?php endforeach;?>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<div class="grid">
<div><label>Username *</label><input name="username" required minlength="4" maxlength="50" value="<?=e($_POST['username']??'')?>"></div>
<div><label>Student Number *</label><input name="student_number" required value="<?=e($_POST['student_number']??'')?>"></div>
<div><label>First Name *</label><input name="first_name" required value="<?=e($_POST['first_name']??'')?>"></div>
<div><label>Last Name *</label><input name="last_name" required value="<?=e($_POST['last_name']??'')?>"></div>
<div><label>Email *</label><input type="email" name="email" required value="<?=e($_POST['email']??'')?>"></div>
<div><label>Department *</label><input name="department" required value="<?=e($_POST['department']??'')?>"></div>
<div><label>Contact Number</label><input name="contact_number" value="<?=e($_POST['contact_number']??'')?>"></div>
<div><label>Password * (10+ characters)</label><input type="password" name="password" required minlength="10"></div></div>
<label>Confirm Password *</label><input type="password" name="confirm_password" required minlength="10">
<label>School Registration Form * (JPG, PNG, PDF; max 5 MB)</label><input type="file" name="registration_form" accept=".jpg,.jpeg,.png,.pdf" required>
<label>Student ID * (JPG, PNG, PDF; max 5 MB)</label><input type="file" name="student_id" accept=".jpg,.jpeg,.png,.pdf" required>
<p class="muted">By submitting, you confirm the information is accurate and consent to administrator review. Use sample documents while testing.</p><button>Submit Registration</button></form><p><a href="login.php">Already registered? Log in to check status.</a></p></section>
<?php page_end(); ?>
