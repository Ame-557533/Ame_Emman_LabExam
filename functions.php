<?php
session_start();
define('USERS_FILE', __DIR__ . '/data/users.json');
function load_users(){ return file_exists(USERS_FILE) ? (json_decode(file_get_contents(USERS_FILE), true) ?: []) : []; }
function save_users($u){ file_put_contents(USERS_FILE, json_encode($u, JSON_PRETTY_PRINT), LOCK_EX); }
function clean($v){ return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8'); }
function find_user($email){ foreach (load_users() as $u) if (strcasecmp($u['email'],$email)===0) return $u; return null; }

// Returns an error message if the email is invalid, or null if it is valid.
function email_error($email){
  $msg = 'Please enter a valid email address.';
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return $msg;
  // Stricter format: letters/numbers before @, a proper domain, and a 2+ letter ending
  if (!preg_match('/^[A-Za-z0-9._%+-]+@([A-Za-z0-9-]+\.)+[A-Za-z]{2,}$/', $email)) return $msg;
  // Catch common typos of popular providers
  $domain = strtolower(substr(strrchr($email, '@'), 1));
  $typos = [
    'gmail.co'=>'gmail.com','gmail.con'=>'gmail.com','gmial.com'=>'gmail.com','gmai.com'=>'gmail.com',
    'gmail.cm'=>'gmail.com','gmil.com'=>'gmail.com','yahoo.co'=>'yahoo.com','yahoo.con'=>'yahoo.com',
    'yaho.com'=>'yahoo.com','hotmail.co'=>'hotmail.com','hotmail.con'=>'hotmail.com',
    'outlook.co'=>'outlook.com','outlook.con'=>'outlook.com'
  ];
  if (isset($typos[$domain])) return 'Did you mean @' . $typos[$domain] . '?';
  return null;
}
