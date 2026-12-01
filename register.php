<?php require 'functions.php';
$errors=[]; $name=$email='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name=trim($_POST['name']??''); $email=trim($_POST['email']??'');
  $pass=$_POST['password']??''; $confirm=$_POST['confirm']??'';
  if ($name==='') $errors['name']='Full name is required.';
  if ($email==='') $errors['email']='Email is required.';
  elseif ($m=email_error($email)) $errors['email']=$m;
  elseif (find_user($email)) $errors['email']='This email is already registered.';
  if ($pass==='') $errors['password']='Password is required.';
  elseif (strlen($pass)<8 || !preg_match('/[A-Za-z]/',$pass) || !preg_match('/\d/',$pass))
    $errors['password']='Use at least 8 characters with a letter and a number.';
  if ($confirm==='') $errors['confirm']='Please confirm your password.';
  elseif ($pass!==$confirm) $errors['confirm']='Passwords do not match.';
  if (!$errors) {
    $users=load_users();
    $users[]=['name'=>$name,'email'=>$email,'password'=>password_hash($pass,PASSWORD_DEFAULT)];
    save_users($users);
    $_SESSION['flash']='Registration successful! You can now log in.';
    header('Location: login.php'); exit;
  }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register</title><link rel="stylesheet" href="style.css"></head><body>
<form class="card" method="post" novalidate>
  <h1>Register</h1>
  <?php foreach (['name'=>'full name','email'=>'email account'] as $k=>$ph): ?>
  <div class="field"><input type="<?= $k==='email'?'email':'text' ?>" name="<?= $k ?>" placeholder="<?= $ph ?>" value="<?= clean($$k) ?>">
    <?php if(isset($errors[$k])): ?><span class="error"><?= $errors[$k] ?></span><?php endif; ?></div>
  <?php endforeach; ?>
  <div class="field"><input type="password" name="password" placeholder="password">
    <?php if(isset($errors['password'])): ?><span class="error"><?= $errors['password'] ?></span><?php endif; ?></div>
  <div class="field"><input type="password" name="confirm" placeholder="confirm password">
    <?php if(isset($errors['confirm'])): ?><span class="error"><?= $errors['confirm'] ?></span><?php endif; ?></div>
  <p class="small center">Already have an account? <a href="login.php">Login</a></p>
  <button type="submit">Register</button>
</form></body></html>
