<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Our Members 👥</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      min-height: 100vh;
      font-family: 'Nunito', sans-serif;
      background: linear-gradient(135deg, #4D96FF, #6BCB77, #FFD93D, #FF6B9D, #C77DFF);
      background-size: 400% 400%;
      animation: bgShift 10s ease infinite;
      padding: 30px 16px 60px;
    }
    @keyframes bgShift {
      0%   { background-position: 0% 50%; }
      50%  { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .page-header {
      text-align: center;
      margin-bottom: 32px;
    }
    .page-header h1 {
      font-family: 'Fredoka One', cursive;
      font-size: clamp(2rem, 7vw, 3.5rem);
      color: #fff;
      text-shadow: 4px 4px 0 rgba(0,0,0,.15);
      letter-spacing: 2px;
    }
    .page-header .subtitle {
      color: #fff;
      font-weight: 700;
      font-size: 1.1rem;
      margin-top: 8px;
      text-shadow: 1px 1px 4px rgba(0,0,0,.2);
    }

    .back-btn {
      display: inline-block;
      margin-bottom: 28px;
      padding: 10px 24px;
      background: #fff;
      border-radius: 50px;
      font-family: 'Fredoka One', cursive;
      font-size: 1.1rem;
      color: #FF6B9D;
      text-decoration: none;
      box-shadow: 0 4px 16px rgba(0,0,0,.15);
      transition: transform .2s;
    }
    .back-btn:hover { transform: scale(1.05); }

    /* Stats bar */
    .stats-bar {
      display: flex;
      justify-content: center;
      gap: 16px;
      flex-wrap: wrap;
      margin-bottom: 28px;
    }
    .stat-chip {
      background: rgba(255,255,255,.92);
      border-radius: 50px;
      padding: 8px 22px;
      font-weight: 800;
      font-size: 1rem;
      color: #555;
      box-shadow: 0 4px 12px rgba(0,0,0,.12);
    }
    .stat-chip span { color: #FF6B9D; font-size: 1.3rem; }

    /* Grid of member cards */
    .members-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 20px;
      max-width: 1100px;
      margin: 0 auto;
    }

    .member-card {
      background: rgba(255,255,255,.95);
      border-radius: 24px;
      padding: 24px 20px;
      text-align: center;
      box-shadow: 0 8px 24px rgba(0,0,0,.14);
      transition: transform .25s, box-shadow .25s;
      position: relative;
      overflow: hidden;
    }
    .member-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 6px;
      background: var(--accent, #FF6B9D);
    }
    .member-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 16px 40px rgba(0,0,0,.18);
    }

    .member-avatar {
      font-size: 3.5rem;
      line-height: 1;
      margin-bottom: 12px;
      display: block;
    }
    .member-username {
      font-family: 'Fredoka One', cursive;
      font-size: 1.3rem;
      color: #333;
      margin-bottom: 2px;
    }
    .member-fullname {
      font-size: 0.88rem;
      color: #777;
      font-weight: 700;
      margin-bottom: 10px;
    }
    .color-dot {
      display: inline-block;
      width: 18px; height: 18px;
      border-radius: 50%;
      border: 2px solid rgba(0,0,0,.1);
      vertical-align: middle;
      margin-right: 5px;
    }
    .member-meta {
      font-size: 0.82rem;
      color: #999;
      font-weight: 600;
      margin-top: 10px;
      border-top: 1px dashed #eee;
      padding-top: 10px;
    }
    .badge {
      display: inline-block;
      padding: 3px 10px;
      border-radius: 50px;
      font-size: 0.75rem;
      font-weight: 800;
      margin-top: 6px;
    }
    .badge-boy   { background: #e8f4ff; color: #4D96FF; }
    .badge-girl  { background: #ffe8f4; color: #FF6B9D; }
    .badge-other { background: #f3e8ff; color: #C77DFF; }

    /* Game button on each card */
    .game-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      margin-top: 14px;
      padding: 9px 0;
      border-radius: 50px;
      background: linear-gradient(90deg, #C77DFF, #FF6B9D);
      color: #fff;
      font-family: 'Fredoka One', cursive;
      font-size: 1rem;
      text-decoration: none;
      box-shadow: 0 4px 12px rgba(199,125,255,.35);
      transition: transform .2s, box-shadow .2s, opacity .2s;
      letter-spacing: .5px;
    }
    .game-btn:hover {
      transform: translateY(-2px) scale(1.03);
      box-shadow: 0 8px 20px rgba(199,125,255,.45);
    }
    .game-btn:active { transform: translateY(1px); opacity: .9; }

    /* Empty state */
    .empty-state {
      text-align: center;
      color: #fff;
      padding: 60px 20px;
    }
    .empty-state .emoji { font-size: 5rem; display: block; margin-bottom: 16px; }
    .empty-state p { font-size: 1.3rem; font-weight: 800; text-shadow: 1px 1px 4px rgba(0,0,0,.2); }

    /* Error state */
    .error-box {
      background: rgba(255,255,255,.95);
      border-radius: 20px;
      padding: 28px;
      text-align: center;
      max-width: 480px;
      margin: 0 auto;
      box-shadow: 0 8px 24px rgba(0,0,0,.12);
    }
    .error-box h3 { font-family: 'Fredoka One', cursive; color: #FF6B6B; font-size: 1.5rem; margin-bottom: 8px; }
    .error-box p  { color: #666; font-size: 0.95rem; line-height: 1.6; }
    .error-box code { background: #f5f5f5; padding: 2px 8px; border-radius: 6px; font-size: 0.88rem; }
  </style>
</head>
<body>

<?php
$host   = 'localhost';
$user   = 'root';
$pass   = '';
$dbname = 'members_db';

$conn = new mysqli($host, $user, $pass, $dbname);
$db_ok = !$conn->connect_error;
if ($db_ok) $conn->set_charset('utf8mb4');

$members = [];
$total   = 0;

if ($db_ok) {
    $result = $conn->query(
        "SELECT id, username, full_name, email, birthday, gender, fav_color, avatar, created_at
         FROM members ORDER BY created_at DESC"
    );
    if ($result) {
        while ($row = $result->fetch_assoc()) $members[] = $row;
        $total = count($members);
    }
    $conn->close();
}

function age($birthday) {
    if (!$birthday) return '?';
    $diff = (new DateTime($birthday))->diff(new DateTime());
    return $diff->y;
}

function badge($gender) {
    $map = ['boy' => ['🚀 Boy','boy'], 'girl' => ['🌸 Girl','girl'], 'other' => ['🦄 Other','other']];
    $g = $map[$gender] ?? ['🌈 Other','other'];
    return "<span class='badge badge-{$g[1]}'>{$g[0]}</span>";
}
?>

<header class="page-header">
  <h1>👥 Our Members</h1>
  <p class="subtitle">Meet all the awesome kids in the club!</p>
</header>

<div style="text-align:center;">
  <a href="register.html" class="back-btn">➕ Register New Member</a>
  <a href="game.html"    class="back-btn" style="margin-left:10px;color:var(--purple,#C77DFF);">🎮 Word Match Game</a>
  <a href="dashboard.php" class="back-btn" style="margin-left:10px;color:var(--blue,#4D96FF);">📊 Dashboard</a>
</div>

<?php if (!$db_ok): ?>
<div class="error-box">
  <h3>⚠️ Database Not Connected</h3>
  <p>Make sure XAMPP is running and you've imported <code>members_schema.sql</code> into phpMyAdmin.</p>
</div>

<?php elseif ($total === 0): ?>
<div class="empty-state">
  <span class="emoji">😢</span>
  <p>No members yet! Be the first to <a href="register.html" style="color:#FFD93D;">join the club</a>!</p>
</div>

<?php else: ?>
<div class="stats-bar">
  <div class="stat-chip">Total Members: <span><?= $total ?></span></div>
  <div class="stat-chip">Boys: <span><?= count(array_filter($members, fn($m) => $m['gender']==='boy')) ?></span></div>
  <div class="stat-chip">Girls: <span><?= count(array_filter($members, fn($m) => $m['gender']==='girl')) ?></span></div>
</div>

<div class="members-grid">
<?php foreach ($members as $m):
  $accent = htmlspecialchars($m['fav_color']);
  $joined = date('d M Y', strtotime($m['created_at']));
?>
  <div class="member-card" style="--accent:<?= $accent ?>">
    <span class="member-avatar"><?= htmlspecialchars($m['avatar']) ?></span>
    <div class="member-username"><?= htmlspecialchars($m['username']) ?></div>
    <div class="member-fullname"><?= htmlspecialchars($m['full_name']) ?></div>
    <div>
      <span class="color-dot" style="background:<?= $accent ?>"></span>
      <small style="color:#aaa;font-weight:700"><?= $accent ?></small>
    </div>
    <?= badge($m['gender']) ?>
    <div class="member-meta">
      🎂 Age <?= age($m['birthday']) ?><br>
      📅 Joined <?= $joined ?>
    </div>
    <a href="game.html?player=<?= urlencode($m['username']) ?>" class="game-btn">
      🎮 Play Game!
    </a>
  </div>
<?php endforeach; ?>
</div>
<?php endif; ?>

</body>
</html>
