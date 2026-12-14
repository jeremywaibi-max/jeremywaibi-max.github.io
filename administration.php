<?php
require_once __DIR__ . '/includes.php';
start_session();
$notice=''; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  $action=$_POST['action'] ?? '';
  if ($action==='setup' && !admin_exists()) {
    $username=trim($_POST['username'] ?? ''); $password=$_POST['password'] ?? '';
    if (strlen($username)<3 || strlen($password)<10) $error='Use a username of at least 3 characters and a password of at least 10 characters.';
    else { save_admin(['username'=>$username,'password'=>password_hash($password,PASSWORD_DEFAULT)]); $_SESSION['admin']=$username; }
  } elseif ($action==='login') {
    $a=load_admin();
    if ($a && hash_equals($a['username'],trim($_POST['username'] ?? '')) && password_verify($_POST['password'] ?? '',$a['password'])) { session_regenerate_id(true); $_SESSION['admin']=$a['username']; }
    else $error='Incorrect username or password.';
  } elseif ($action==='logout') { session_destroy(); header('Location: administration.php'); exit; }
  elseif ($action==='publish' && logged_in()) {
    $title=trim($_POST['title'] ?? ''); $body=trim($_POST['body'] ?? ''); $type=trim($_POST['type'] ?? 'Announcement');
    if ($title==='' || $body==='') $error='Please enter both a title and a message.';
    else {
      $media=store_upload($_FILES['media'] ?? null);
      if (isset($media['error'])) $error=$media['error'];
      else { $items=read_json('updates.json'); array_unshift($items,['id'=>bin2hex(random_bytes(8)),'title'=>$title,'body'=>$body,'type'=>$type,'media'=>$media,'created'=>date('c'),'date'=>date('M j, Y')]); write_json('updates.json',$items); $notice='Your update has been published and is now visible on Daily Updates.'; }
    }
  } elseif ($action==='delete' && logged_in()) {
    $id=$_POST['id'] ?? ''; $items=read_json('updates.json'); $kept=[];
    foreach($items as $item){ if(($item['id'] ?? '')===$id){ if(!empty($item['media']['path'])) { $f=__DIR__.'/'.$item['media']['path']; if(is_file($f)) @unlink($f); } } else $kept[]=$item; }
    write_json('updates.json',$kept); $notice='Update deleted.';
  }
}
$logged=logged_in(); $items=read_json('updates.json');
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Administration | Our Church</title><link rel="stylesheet" href="styles.css"><link rel="stylesheet" href="admin.css"></head><body>
<header><div class="container nav-wrap"><a class="brand" href="index.html"><span class="brand-mark">✝</span><span>OUR CHURCH</span></a><button class="menu-toggle" aria-label="Toggle navigation">☰</button><nav class="nav-links"><a href="index.html">Home</a><a href="about.html">About</a><a href="donations.html">Donations</a><a href="administration.php">Administration</a><a href="daily-updates.php">Daily Updates</a><a href="subscription.html">Subscribe</a></nav></div></header>
<main><section class="page-hero"><div class="container"><div class="eyebrow">Secure church office</div><h1>Administration Control Panel</h1><p>Manage church announcements and publish photos or videos for visitors.</p></div></section><section><div class="container admin-wrap">
<?php if($notice): ?><div class="notice success"><?=h($notice)?></div><?php endif; ?><?php if($error): ?><div class="notice error"><?=h($error)?></div><?php endif; ?>
<?php if(!admin_exists()): ?>
<div class="card auth-card"><h2>Create the first administrator</h2><p class="muted">Set up your private administrator account. Use a strong password and keep it confidential.</p><form method="post"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><input type="hidden" name="action" value="setup"><div class="field"><label>Administrator username</label><input name="username" required minlength="3" autocomplete="username"></div><div class="field"><label>Password (at least 10 characters)</label><input type="password" name="password" required minlength="10" autocomplete="new-password"></div><button class="btn" type="submit">Create administrator account</button></form></div>
<?php elseif(!$logged): ?>
<div class="card auth-card"><h2>Administrator sign in</h2><p class="muted">Sign in to access the central control panel.</p><form method="post"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><input type="hidden" name="action" value="login"><div class="field"><label>Username</label><input name="username" required autocomplete="username"></div><div class="field"><label>Password</label><input type="password" name="password" required autocomplete="current-password"></div><button class="btn" type="submit">Sign in</button></form></div>
<?php else: ?>
<div class="dashboard-top"><div><h2>Welcome, <?=h($_SESSION['admin'])?></h2><p class="muted">All website publishing tools are managed here.</p></div><form method="post"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><input type="hidden" name="action" value="logout"><button class="small-btn" type="submit">Sign out</button></form></div>
<div class="stats"><div class="stat card"><strong><?=count($items)?></strong><span>Published updates</span></div><div class="stat card"><strong><?=count(array_filter($items,fn($x)=>!empty($x['media'])))?></strong><span>Posts with media</span></div><div class="stat card"><strong><?=count(array_filter($items,fn($x)=>!empty($x['media']['kind'])&&$x['media']['kind']==='video'))?></strong><span>Video posts</span></div></div>
<div class="admin-grid"><div class="card"><h2>Publish a new update</h2><p class="muted">The title, message and selected media will appear automatically on the Daily Updates page.</p><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><input type="hidden" name="action" value="publish"><div class="field"><label for="title">Update title</label><input id="title" name="title" required maxlength="140" placeholder="e.g. Sunday worship service"></div><div class="field"><label for="type">Category</label><select id="type" name="type"><option>Announcement</option><option>Event</option><option>Sermon</option><option>Daily devotion</option><option>Church activity</option></select></div><div class="field"><label for="body">Message / description</label><textarea id="body" name="body" rows="5" required placeholder="Write the update for church members and visitors..."></textarea></div><div class="field"><label for="media">Add a picture or video (optional)</label><input id="media" type="file" name="media" accept="image/jpeg,image/png,image/webp,image/gif,video/mp4,video/webm,video/quicktime"><small>Images: JPG, PNG, WEBP, GIF. Videos: MP4, WEBM, MOV. Maximum file size: 25 MB.</small></div><button class="btn" type="submit">Publish update</button></form></div>
<div class="card"><h2>Website management</h2><p>Use this panel to publish and remove updates. Your existing Home, About and Donations pages remain available through the main navigation.</p><a class="btn secondary" href="daily-updates.php">View public Daily Updates</a><p class="muted small-note">For security, sign out when you finish using a shared computer.</p></div></div>
<div class="card published"><h2>Published updates</h2><?php if(!$items): ?><div class="empty">No updates have been published yet.</div><?php else: foreach($items as $u): ?><div class="published-row"><div class="published-info"><strong><?=h($u['title'] ?? '')?></strong><span><?=h($u['type'] ?? 'Update')?> · <?=h($u['date'] ?? '')?></span><?php if(!empty($u['media']['path'])): ?><span>Media: <?=h($u['media']['kind'])?></span><?php endif; ?></div><form method="post" onsubmit="return confirm('Delete this update and its uploaded media?')"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=h($u['id'])?>"><button class="small-btn delete" type="submit">Delete</button></form></div><?php endforeach; endif; ?></div>
<?php endif; ?></div></section></main><footer><div class="container"><div class="footer-bottom"><span>© <?=date('Y')?> Our Church. All rights reserved.</span><a href="index.html">Return to website</a></div></div></footer><script src="script.js"></script></body></html>
