<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard 📊</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --pink:   #FF6B9D;
      --yellow: #FFD93D;
      --green:  #6BCB77;
      --blue:   #4D96FF;
      --purple: #C77DFF;
      --orange: #FF9A3C;
      --red:    #FF6B6B;
      --teal:   #00C9C8;
    }

    body {
      min-height: 100vh;
      font-family: 'Nunito', sans-serif;
      background: #f4f6ff;
      color: #333;
    }

    /* ── Sidebar ──────────────────────────────────────────── */
    .sidebar {
      position: fixed;
      left: 0; top: 0;
      width: 220px;
      height: 100vh;
      background: linear-gradient(180deg, #C77DFF 0%, #4D96FF 100%);
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 32px 16px 24px;
      z-index: 10;
      box-shadow: 4px 0 24px rgba(77,150,255,.2);
    }
    .sidebar-logo {
      font-family: 'Fredoka One', cursive;
      font-size: 1.6rem;
      color: #fff;
      text-shadow: 2px 2px 0 rgba(0,0,0,.15);
      margin-bottom: 8px;
      text-align: center;
      line-height: 1.2;
    }
    .sidebar-sub {
      font-size: 0.78rem;
      font-weight: 700;
      color: rgba(255,255,255,.75);
      margin-bottom: 32px;
      letter-spacing: .5px;
    }
    .nav-item {
      width: 100%;
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 11px 16px;
      border-radius: 14px;
      color: rgba(255,255,255,.8);
      font-weight: 700;
      font-size: 0.95rem;
      text-decoration: none;
      margin-bottom: 6px;
      transition: background .2s, color .2s;
    }
    .nav-item .icon { font-size: 1.2rem; }
    .nav-item:hover, .nav-item.active {
      background: rgba(255,255,255,.22);
      color: #fff;
    }
    .nav-item.active { background: rgba(255,255,255,.28); }
    .sidebar-footer {
      margin-top: auto;
      font-size: 0.75rem;
      color: rgba(255,255,255,.5);
      text-align: center;
    }

    /* ── Main content ─────────────────────────────────────── */
    .main {
      margin-left: 220px;
      padding: 32px 28px;
      min-height: 100vh;
    }

    /* ── Top bar ──────────────────────────────────────────── */
    .topbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 28px;
      flex-wrap: wrap;
      gap: 12px;
    }
    .topbar-title {
      font-family: 'Fredoka One', cursive;
      font-size: 2rem;
      background: linear-gradient(90deg, var(--purple), var(--blue));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .topbar-date {
      font-weight: 700;
      font-size: 0.9rem;
      color: #aaa;
    }
    .refresh-btn {
      padding: 8px 20px;
      border: none;
      border-radius: 50px;
      background: linear-gradient(90deg, var(--purple), var(--pink));
      color: #fff;
      font-family: 'Nunito', sans-serif;
      font-weight: 800;
      font-size: 0.9rem;
      cursor: pointer;
      box-shadow: 0 4px 12px rgba(199,125,255,.35);
      transition: transform .2s;
    }
    .refresh-btn:hover { transform: scale(1.05); }

    /* ── Stat cards row ───────────────────────────────────── */
    .stat-cards {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
      gap: 18px;
      margin-bottom: 28px;
    }
    .stat-card {
      background: #fff;
      border-radius: 22px;
      padding: 22px 20px;
      box-shadow: 0 4px 20px rgba(0,0,0,.07);
      border-top: 5px solid var(--accent, var(--purple));
      transition: transform .25s;
      position: relative;
      overflow: hidden;
    }
    .stat-card:hover { transform: translateY(-4px); }
    .stat-card::after {
      content: var(--icon, '📊');
      position: absolute;
      right: 14px;
      bottom: 10px;
      font-size: 2.8rem;
      opacity: .12;
    }
    .stat-card .label {
      font-size: 0.82rem;
      font-weight: 800;
      color: #aaa;
      text-transform: uppercase;
      letter-spacing: .6px;
      margin-bottom: 6px;
    }
    .stat-card .value {
      font-family: 'Fredoka One', cursive;
      font-size: 2.4rem;
      color: #333;
      line-height: 1;
    }
    .stat-card .sub {
      font-size: 0.8rem;
      font-weight: 700;
      color: #bbb;
      margin-top: 4px;
    }

    /* ── Chart grid ───────────────────────────────────────── */
    .chart-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 22px;
      margin-bottom: 22px;
    }
    .chart-grid-3 {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 22px;
      margin-bottom: 22px;
    }
    .chart-card {
      background: #fff;
      border-radius: 22px;
      padding: 24px;
      box-shadow: 0 4px 20px rgba(0,0,0,.07);
    }
    .chart-card.full { grid-column: 1 / -1; }
    .chart-title {
      font-family: 'Fredoka One', cursive;
      font-size: 1.15rem;
      margin-bottom: 18px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .chart-title .dot {
      width: 12px; height: 12px;
      border-radius: 50%;
      background: var(--dot, var(--purple));
      display: inline-block;
    }
    .chart-wrap {
      position: relative;
      height: 240px;
    }
    .chart-wrap.tall { height: 300px; }

    /* ── Colour palette chart ─────────────────────────────── */
    .color-bars { display: flex; flex-direction: column; gap: 10px; }
    .color-bar-row {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .color-bar-swatch {
      width: 28px; height: 28px;
      border-radius: 8px;
      flex-shrink: 0;
      box-shadow: 0 2px 6px rgba(0,0,0,.15);
    }
    .color-bar-track {
      flex: 1;
      height: 20px;
      background: #f0f0f0;
      border-radius: 50px;
      overflow: hidden;
    }
    .color-bar-fill {
      height: 100%;
      border-radius: 50px;
      transition: width .8s cubic-bezier(.34,1.56,.64,1);
    }
    .color-bar-count {
      font-weight: 800;
      font-size: 0.9rem;
      color: #555;
      min-width: 24px;
      text-align: right;
    }

    /* ── Avatar chart ─────────────────────────────────────── */
    .avatar-bars { display: flex; flex-direction: column; gap: 8px; }
    .avatar-bar-row {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .avatar-emoji { font-size: 1.4rem; width: 30px; text-align: center; }
    .avatar-bar-track {
      flex: 1;
      height: 18px;
      background: #f0f0f0;
      border-radius: 50px;
      overflow: hidden;
    }
    .avatar-bar-fill {
      height: 100%;
      background: linear-gradient(90deg, var(--purple), var(--pink));
      border-radius: 50px;
      transition: width .8s cubic-bezier(.34,1.56,.64,1);
    }
    .avatar-bar-count {
      font-weight: 800;
      font-size: 0.85rem;
      color: #555;
      min-width: 20px;
      text-align: right;
    }

    /* ── Recent members table ─────────────────────────────── */
    .table-wrap { overflow-x: auto; }
    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.92rem;
    }
    thead th {
      text-align: left;
      padding: 10px 14px;
      font-size: 0.78rem;
      font-weight: 800;
      color: #aaa;
      text-transform: uppercase;
      letter-spacing: .5px;
      border-bottom: 2px solid #f0f0f0;
    }
    tbody tr {
      border-bottom: 1px solid #f7f7f7;
      transition: background .15s;
    }
    tbody tr:hover { background: #fafbff; }
    tbody td { padding: 12px 14px; font-weight: 600; color: #444; vertical-align: middle; }
    .td-avatar { font-size: 1.5rem; }
    .td-username { font-weight: 800; color: #333; }
    .td-badge {
      display: inline-block;
      padding: 3px 10px;
      border-radius: 50px;
      font-size: 0.78rem;
      font-weight: 800;
    }
    .td-badge.boy   { background: #e8f4ff; color: var(--blue); }
    .td-badge.girl  { background: #ffe8f4; color: var(--pink); }
    .td-badge.other { background: #f3e8ff; color: var(--purple); }
    .color-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 3px 10px 3px 6px;
      border-radius: 50px;
      background: #f5f5f5;
      font-size: 0.82rem;
      font-weight: 700;
    }
    .color-pill-dot {
      width: 14px; height: 14px;
      border-radius: 50%;
      border: 2px solid rgba(0,0,0,.1);
    }

    /* ── No data ──────────────────────────────────────────── */
    .no-data {
      text-align: center;
      padding: 40px 20px;
      color: #ccc;
      font-weight: 700;
      font-size: 1rem;
    }
    .no-data .icon { font-size: 2.5rem; display: block; margin-bottom: 8px; }

    /* ── DB error banner ──────────────────────────────────── */
    .db-error {
      background: #fff3f3;
      border: 2px solid #ffb3b3;
      border-radius: 16px;
      padding: 20px 24px;
      margin-bottom: 24px;
      font-weight: 700;
      color: #cc3333;
      font-size: 0.95rem;
    }

    /* ── Responsive ───────────────────────────────────────── */
    @media (max-width: 900px) {
      .sidebar { width: 64px; padding: 20px 8px; }
      .sidebar-logo, .sidebar-sub, .nav-item span { display: none; }
      .nav-item { justify-content: center; padding: 12px; }
      .main { margin-left: 64px; padding: 20px 16px; }
      .chart-grid, .chart-grid-3 { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
      .stat-cards { grid-template-columns: 1fr 1fr; }
    }
  </style>
</head>
<body>

<?php
/* ── DB + Data aggregation ──────────────────────────────────────────────── */
$host   = 'localhost';
$user   = 'root';
$pass   = '';
$dbname = 'members_db';

$conn   = new mysqli($host, $user, $pass, $dbname);
$db_ok  = !$conn->connect_error;
if ($db_ok) $conn->set_charset('utf8mb4');

$total       = 0;
$total_boys  = 0;
$total_girls = 0;
$avg_age     = 0;
$newest      = null;
$age_groups  = ['Under 8' => 0, '8–10' => 0, '11–13' => 0, '14–17' => 0, '18+' => 0];
$genders     = ['boy' => 0, 'girl' => 0, 'other' => 0];
$colors      = [];
$avatars     = [];
$timeline    = [];   // date => count, last 30 days
$recent      = [];

if ($db_ok) {
    /* totals & gender */
    $r = $conn->query("SELECT COUNT(*) AS total,
                              SUM(gender='boy')   AS boys,
                              SUM(gender='girl')  AS girls,
                              SUM(gender='other') AS others,
                              AVG(TIMESTAMPDIFF(YEAR, birthday, CURDATE())) AS avg_age
                       FROM members");
    if ($row = $r->fetch_assoc()) {
        $total       = (int)$row['total'];
        $total_boys  = (int)$row['boys'];
        $total_girls = (int)$row['girls'];
        $avg_age     = round((float)$row['avg_age'], 1);
        $genders     = ['boy' => (int)$row['boys'], 'girl' => (int)$row['girls'], 'other' => (int)$row['others']];
    }

    /* newest member */
    $r = $conn->query("SELECT username, avatar, created_at FROM members ORDER BY created_at DESC LIMIT 1");
    if ($r && $row = $r->fetch_assoc()) $newest = $row;

    /* age groups */
    $r = $conn->query("SELECT TIMESTAMPDIFF(YEAR, birthday, CURDATE()) AS age FROM members");
    while ($row = $r->fetch_assoc()) {
        $a = (int)$row['age'];
        if      ($a < 8)  $age_groups['Under 8']++;
        elseif  ($a <= 10) $age_groups['8–10']++;
        elseif  ($a <= 13) $age_groups['11–13']++;
        elseif  ($a <= 17) $age_groups['14–17']++;
        else               $age_groups['18+']++;
    }

    /* favourite colours */
    $r = $conn->query("SELECT fav_color, COUNT(*) AS cnt FROM members GROUP BY fav_color ORDER BY cnt DESC LIMIT 8");
    while ($row = $r->fetch_assoc()) $colors[$row['fav_color']] = (int)$row['cnt'];

    /* avatars */
    $r = $conn->query("SELECT avatar, COUNT(*) AS cnt FROM members GROUP BY avatar ORDER BY cnt DESC");
    while ($row = $r->fetch_assoc()) $avatars[$row['avatar']] = (int)$row['cnt'];

    /* registration timeline — last 30 days */
    $r = $conn->query("SELECT DATE(created_at) AS day, COUNT(*) AS cnt
                       FROM members
                       WHERE created_at >= CURDATE() - INTERVAL 29 DAY
                       GROUP BY day ORDER BY day");
    $raw_timeline = [];
    while ($row = $r->fetch_assoc()) $raw_timeline[$row['day']] = (int)$row['cnt'];
    for ($i = 29; $i >= 0; $i--) {
        $d = date('Y-m-d', strtotime("-$i days"));
        $timeline[$d] = $raw_timeline[$d] ?? 0;
    }

    /* recent members — last 10 */
    $r = $conn->query("SELECT username, full_name, avatar, gender, fav_color, birthday, created_at
                       FROM members ORDER BY created_at DESC LIMIT 10");
    while ($row = $r->fetch_assoc()) $recent[] = $row;

    $conn->close();
}

function age($bday) {
    return (new DateTime($bday))->diff(new DateTime())->y;
}
?>

<!-- ── Sidebar ───────────────────────────────────────────── -->
<nav class="sidebar">
  <div class="sidebar-logo">🌟 Vibe<br>Club</div>
  <div class="sidebar-sub">Member System</div>
  <a href="dashboard.php" class="nav-item active">
    <span class="icon">📊</span><span>Dashboard</span>
  </a>
  <a href="members.php" class="nav-item">
    <span class="icon">👥</span><span>Members</span>
  </a>
  <a href="register.html" class="nav-item">
    <span class="icon">➕</span><span>Register</span>
  </a>
  <a href="game.html" class="nav-item">
    <span class="icon">🎮</span><span>Word Match</span>
  </a>
  <a href="sitemap.html" class="nav-item">
    <span class="icon">🗺️</span><span>Site Map</span>
  </a>
  <div class="sidebar-footer">Vibe © <?= date('Y') ?></div>
</nav>

<!-- ── Main ──────────────────────────────────────────────── -->
<main class="main">

  <!-- Top bar -->
  <div class="topbar">
    <h1 class="topbar-title">📊 Dashboard</h1>
    <div style="display:flex;align-items:center;gap:14px;">
      <span class="topbar-date">📅 <?= date('d M Y, H:i') ?></span>
      <button class="refresh-btn" onclick="location.reload()">🔄 Refresh</button>
    </div>
  </div>

  <?php if (!$db_ok): ?>
  <div class="db-error">⚠️ Cannot connect to database. Make sure XAMPP MySQL is running and <code>members_schema.sql</code> is imported.</div>
  <?php endif; ?>

  <!-- ── Stat cards ───────────────────────────────────────── -->
  <div class="stat-cards">
    <div class="stat-card" style="--accent:var(--purple);--icon:'👥'">
      <div class="label">Total Members</div>
      <div class="value"><?= $total ?></div>
      <div class="sub">all time</div>
    </div>
    <div class="stat-card" style="--accent:var(--blue);--icon:'🚀'">
      <div class="label">Boys</div>
      <div class="value"><?= $total_boys ?></div>
      <div class="sub"><?= $total ? round($total_boys/$total*100) : 0 ?>% of total</div>
    </div>
    <div class="stat-card" style="--accent:var(--pink);--icon:'🌸'">
      <div class="label">Girls</div>
      <div class="value"><?= $total_girls ?></div>
      <div class="sub"><?= $total ? round($total_girls/$total*100) : 0 ?>% of total</div>
    </div>
    <div class="stat-card" style="--accent:var(--yellow);--icon:'🎂'">
      <div class="label">Avg Age</div>
      <div class="value"><?= $avg_age ?: '—' ?></div>
      <div class="sub">years old</div>
    </div>
    <div class="stat-card" style="--accent:var(--green);--icon:'🆕'">
      <div class="label">Newest Member</div>
      <div class="value" style="font-size:1.8rem"><?= $newest ? htmlspecialchars($newest['avatar'].' '.$newest['username']) : '—' ?></div>
      <div class="sub"><?= $newest ? date('d M Y', strtotime($newest['created_at'])) : 'no members yet' ?></div>
    </div>
    <div class="stat-card" style="--accent:var(--teal);--icon:'🎨'">
      <div class="label">Unique Colors</div>
      <div class="value"><?= count($colors) ?></div>
      <div class="sub">favourite colours</div>
    </div>
  </div>

  <!-- ── Row 1: Gender + Age ──────────────────────────────── -->
  <div class="chart-grid">

    <div class="chart-card">
      <div class="chart-title">
        <span class="dot" style="--dot:var(--pink)"></span>
        Gender Distribution
      </div>
      <?php if ($total === 0): ?>
      <div class="no-data"><span class="icon">🤷</span>No data yet</div>
      <?php else: ?>
      <div class="chart-wrap">
        <canvas id="genderChart"></canvas>
      </div>
      <?php endif; ?>
    </div>

    <div class="chart-card">
      <div class="chart-title">
        <span class="dot" style="--dot:var(--blue)"></span>
        Age Groups
      </div>
      <?php if ($total === 0): ?>
      <div class="no-data"><span class="icon">🤷</span>No data yet</div>
      <?php else: ?>
      <div class="chart-wrap">
        <canvas id="ageChart"></canvas>
      </div>
      <?php endif; ?>
    </div>

  </div>

  <!-- ── Row 2: Timeline ──────────────────────────────────── -->
  <div class="chart-card" style="margin-bottom:22px;">
    <div class="chart-title">
      <span class="dot" style="--dot:var(--green)"></span>
      New Registrations — Last 30 Days
    </div>
    <?php if (array_sum($timeline) === 0): ?>
    <div class="no-data"><span class="icon">📅</span>No registrations in the last 30 days</div>
    <?php else: ?>
    <div class="chart-wrap tall">
      <canvas id="timelineChart"></canvas>
    </div>
    <?php endif; ?>
  </div>

  <!-- ── Row 3: Colours + Avatars ─────────────────────────── -->
  <div class="chart-grid">

    <div class="chart-card">
      <div class="chart-title">
        <span class="dot" style="--dot:var(--orange)"></span>
        Favourite Colours
      </div>
      <?php if (empty($colors)): ?>
      <div class="no-data"><span class="icon">🎨</span>No data yet</div>
      <?php else:
        $max_c = max($colors); ?>
      <div class="color-bars">
        <?php foreach ($colors as $hex => $cnt): ?>
        <div class="color-bar-row">
          <div class="color-bar-swatch" style="background:<?= htmlspecialchars($hex) ?>"></div>
          <div class="color-bar-track">
            <div class="color-bar-fill"
                 style="width:<?= round($cnt/$max_c*100) ?>%;background:<?= htmlspecialchars($hex) ?>">
            </div>
          </div>
          <div class="color-bar-count"><?= $cnt ?></div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <div class="chart-card">
      <div class="chart-title">
        <span class="dot" style="--dot:var(--purple)"></span>
        Popular Avatars
      </div>
      <?php if (empty($avatars)): ?>
      <div class="no-data"><span class="icon">🎭</span>No data yet</div>
      <?php else:
        $max_a = max($avatars); ?>
      <div class="avatar-bars">
        <?php foreach ($avatars as $emoji => $cnt): ?>
        <div class="avatar-bar-row">
          <div class="avatar-emoji"><?= htmlspecialchars($emoji) ?></div>
          <div class="avatar-bar-track">
            <div class="avatar-bar-fill" style="width:<?= round($cnt/$max_a*100) ?>%"></div>
          </div>
          <div class="avatar-bar-count"><?= $cnt ?></div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

  </div>

  <!-- ── Recent members table ──────────────────────────────── -->
  <div class="chart-card">
    <div class="chart-title" style="margin-bottom:14px;">
      <span class="dot" style="--dot:var(--teal)"></span>
      Recent Members
      <span style="margin-left:auto;font-family:'Nunito',sans-serif;font-size:.82rem;font-weight:800;color:#bbb;">last 10</span>
    </div>
    <?php if (empty($recent)): ?>
    <div class="no-data"><span class="icon">👀</span>No members yet. <a href="register.html" style="color:var(--purple);">Register first!</a></div>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Avatar</th>
            <th>Username</th>
            <th>Full Name</th>
            <th>Gender</th>
            <th>Age</th>
            <th>Fav Colour</th>
            <th>Joined</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recent as $m):
            $gLabel = ['boy'=>'🚀 Boy','girl'=>'🌸 Girl','other'=>'🦄 Other'][$m['gender']] ?? 'Other';
          ?>
          <tr>
            <td class="td-avatar"><?= htmlspecialchars($m['avatar']) ?></td>
            <td class="td-username"><?= htmlspecialchars($m['username']) ?></td>
            <td><?= htmlspecialchars($m['full_name']) ?></td>
            <td><span class="td-badge <?= $m['gender'] ?>"><?= $gLabel ?></span></td>
            <td><?= age($m['birthday']) ?> yrs</td>
            <td>
              <span class="color-pill">
                <span class="color-pill-dot" style="background:<?= htmlspecialchars($m['fav_color']) ?>"></span>
                <?= htmlspecialchars($m['fav_color']) ?>
              </span>
            </td>
            <td><?= date('d M Y', strtotime($m['created_at'])) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

</main>

<!-- ── Chart.js init ─────────────────────────────────────── -->
<script>
Chart.defaults.font.family = "'Nunito', sans-serif";
Chart.defaults.font.weight = '700';

const PINK   = '#FF6B9D', BLUE = '#4D96FF', PURPLE = '#C77DFF',
      GREEN  = '#6BCB77', YELLOW = '#FFD93D', ORANGE = '#FF9A3C',
      TEAL   = '#00C9C8', RED = '#FF6B6B';

/* ── Gender doughnut ──────────────────────────────────────── */
<?php if ($total > 0): ?>
new Chart(document.getElementById('genderChart'), {
  type: 'doughnut',
  data: {
    labels: ['🚀 Boys', '🌸 Girls', '🦄 Other'],
    datasets: [{
      data: [<?= $genders['boy'] ?>, <?= $genders['girl'] ?>, <?= $genders['other'] ?>],
      backgroundColor: [BLUE, PINK, PURPLE],
      borderWidth: 0,
      hoverOffset: 12
    }]
  },
  options: {
    cutout: '65%',
    plugins: {
      legend: { position: 'bottom', labels: { padding: 20, font: { size: 13, weight: '800' } } },
      tooltip: { callbacks: {
        label: ctx => ` ${ctx.label}: ${ctx.raw} member${ctx.raw!==1?'s':''}`
      }}
    }
  }
});
<?php endif; ?>

/* ── Age groups bar ───────────────────────────────────────── */
<?php if ($total > 0): ?>
new Chart(document.getElementById('ageChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_keys($age_groups)) ?>,
    datasets: [{
      label: 'Members',
      data: <?= json_encode(array_values($age_groups)) ?>,
      backgroundColor: [YELLOW, GREEN, BLUE, PURPLE, PINK],
      borderRadius: 12,
      borderSkipped: false
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
      y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f0f0f0' } },
      x: { grid: { display: false } }
    }
  }
});
<?php endif; ?>

/* ── Registration timeline ────────────────────────────────── */
<?php if (array_sum($timeline) > 0): ?>
const timelineLabels = <?= json_encode(array_map(fn($d) => date('d M', strtotime($d)), array_keys($timeline))) ?>;
const timelineData   = <?= json_encode(array_values($timeline)) ?>;

new Chart(document.getElementById('timelineChart'), {
  type: 'line',
  data: {
    labels: timelineLabels,
    datasets: [{
      label: 'New Members',
      data: timelineData,
      borderColor: GREEN,
      backgroundColor: 'rgba(107,203,119,.15)',
      borderWidth: 3,
      pointRadius: 5,
      pointBackgroundColor: GREEN,
      pointBorderColor: '#fff',
      pointBorderWidth: 2,
      fill: true,
      tension: 0.4
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
      y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f0f0f0' } },
      x: {
        grid: { display: false },
        ticks: {
          maxTicksLimit: 10,
          maxRotation: 0
        }
      }
    }
  }
});
<?php endif; ?>
</script>

</body>
</html>
