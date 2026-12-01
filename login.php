<?php require 'functions.php';
if (isset($_SESSION['user'])) { header('Location: dashboard.php'); exit; }
$errors=[]; $email=''; $flash=$_SESSION['flash']??''; unset($_SESSION['flash']);
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
  if ($email==='') $errors['email']='Email is required.';
  elseif ($m=email_error($email)) $errors['email']=$m;
  if ($pass==='') $errors['password']='Password is required.';
  if (!$errors) {
    $u=find_user($email);
    if ($u && password_verify($pass,$u['password'])) {
      session_regenerate_id(true);
      $_SESSION['user']=['name'=>$u['name'],'email'=>$u['email']];
      header('Location: dashboard.php'); exit;
    }
    $errors['general']='Incorrect email or password.';
  }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login</title><link rel="stylesheet" href="style.css"></head><body>
<form class="card" method="post" novalidate>
  <h1>Login</h1>
  <?php if($flash): ?><div class="alert success"><?= clean($flash) ?></div><?php endif; ?>
  <?php if(isset($errors['general'])): ?><div class="alert danger"><?= $errors['general'] ?></div><?php endif; ?>
  <div class="field"><input type="email" name="email" placeholder="email account" value="<?= clean($email) ?>">
    <?php if(isset($errors['email'])): ?><span class="error"><?= $errors['email'] ?></span><?php endif; ?></div>
  <div class="field"><input type="password" name="password" placeholder="password">
    <?php if(isset($errors['password'])): ?><span class="error"><?= $errors['password'] ?></span><?php endif; ?></div>
  <p class="small forgot">forgot <a href="#">password?</a></p>
  <p class="small center">Don't have an account? <a href="register.php">Sign up</a></p>
  <button type="submit">Login</button>
</form></body></html>
