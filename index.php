<?php
// index.php — Dashboard
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/db.php';
require_login();

$page_title   = 'Dashboard';
$current_page = 'dashboard';

$pdo = db();

// ── Stats ──────────────────────────────────────
$projects      = $pdo->query('SELECT * FROM projects ORDER BY id')->fetchAll();
$payments      = $pdo->query('SELECT p.*, pr.name AS project_name, pr.client FROM payments p JOIN projects pr ON pr.id = p.project_id')->fetchAll();
$activities    = $pdo->query('SELECT * FROM activities ORDER BY created_at DESC LIMIT 6')->fetchAll();

$total_projects  = count($projects);
$active_count    = count(array_filter($projects, fn($p) => $p['status'] === 'Ongoing'));
$completed_count = count(array_filter($projects, fn($p) => $p['status'] === 'Completed'));
$total_earnings  = array_sum(array_column($payments, 'paid'));

// Chart data (JSON for JS)
$chart_labels   = array_map(fn($p) => implode(' ', array_slice(explode(' ', $p['name']), 0, 2)), $projects);
$chart_earnings = array_map(fn($p) => (float)$p['paid'], $projects);

include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/sidebar.php';
include __DIR__ . '/includes/navbar.php';

// Activity icon/colour helpers
$activity_icons = [
    'folder'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v7a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>',
    'currency' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>',
    'check'    => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    'chart'    => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18M8 20V10m4 10V4m4 16v-6"/>',
];
$activity_bg = ['project' => '#e0efee', 'payment' => '#d0f0e8', 'meeting' => '#f0f4f4', 'task' => '#fef9c3'];
$activity_fg = ['project' => '#042630', 'payment' => '#0a5940', 'meeting' => '#4c7273', 'task' => '#854d0e'];

function time_ago(string $datetime): string {
    $diff = time() - strtotime($datetime);
    if ($diff < 3600)   return round($diff/60)   . ' minutes ago';
    if ($diff < 86400)  return round($diff/3600)  . ' hours ago';
    if ($diff < 604800) return round($diff/86400) . ' days ago';
    return date('M j, Y', strtotime($datetime));
}

function status_badge(string $status): string {
    $map = [
        'Ongoing'   => 'badge-ongoing',
        'Completed' => 'badge-completed',
        'To Do'     => 'badge-todo',
        'Paid'      => 'badge-paid',
        'Partial'   => 'badge-partial',
        'Unpaid'    => 'badge-unpaid',
    ];
    $cls = $map[$status] ?? 'badge-todo';
    return '<span class="badge ' . $cls . '">' . htmlspecialchars($status) . '</span>';
}
?>

  <!-- PAGE CONTENT -->
  <main class="page-content">

    <!-- Page Header -->
    <div>
      <h2 class="page-title">Dashboard</h2>
      <p class="page-subtitle">Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?>! Here is your overview.</p>
    </div>

    <!-- Stat Cards -->
    <div class="stat-grid">
      <div class="card stat-card card-hover">
        <div class="stat-icon" style="background:#e0efee">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="#042630">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v7a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
          </svg>
        </div>
        <div>
          <div class="stat-label">Total Projects</div>
          <div class="stat-value"><?= $total_projects ?></div>
        </div>
      </div>

      <div class="card stat-card card-hover">
        <div class="stat-icon" style="background:#fef9c3">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="#854d0e">
            <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 3"/>
          </svg>
        </div>
        <div>
          <div class="stat-label">Active Projects</div>
          <div class="stat-value"><?= $active_count ?></div>
        </div>
      </div>

      <div class="card stat-card card-hover">
        <div class="stat-icon" style="background:#d0f0e8">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="#0a5940">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>
        <div>
          <div class="stat-label">Completed</div>
          <div class="stat-value"><?= $completed_count ?></div>
        </div>
      </div>

      <div class="card stat-card card-hover">
        <div class="stat-icon" style="background:#042630">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="#86b9b0">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>
        <div>
          <div class="stat-label">Total Earnings</div>
          <div class="stat-value">₱<?= number_format($total_earnings) ?></div>
          <div class="stat-sub">Paid so far</div>
        </div>
      </div>
    </div>

    <!-- Chart + Activity -->
    <div class="chart-grid-2">
      <!-- Earnings Bar Chart -->
      <div class="card" style="padding:1.5rem">
        <div class="chart-section-title">Earnings per Project</div>
        <canvas id="earningsChart" class="chart-canvas"></canvas>
      </div>

      <!-- Recent Activity -->
      <div class="card" style="padding:1.5rem">
        <div class="chart-section-title">Recent Activity</div>
        <div style="display:flex;flex-direction:column;gap:.875rem">
          <?php foreach ($activities as $a): ?>
            <div class="activity-item">
              <div class="activity-icon"
                   style="background:<?= $activity_bg[$a['type']] ?? '#f0f4f4' ?>">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.8" stroke="<?= $activity_fg[$a['type']] ?? '#4c7273' ?>">
                  <?= $activity_icons[$a['icon']] ?? $activity_icons['folder'] ?>
                </svg>
              </div>
              <div>
                <div class="activity-msg"><?= htmlspecialchars($a['message']) ?></div>
                <div class="activity-time"><?= time_ago($a['created_at']) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Recent Projects Table -->
    <div class="card">
      <div style="padding:1.25rem 1.5rem;border-bottom:1px solid #d0d6d6">
        <div class="chart-section-title" style="margin:0">Recent Projects</div>
      </div>
      <div class="table-wrap">
        <table class="dt">
          <thead>
            <tr><th>Project</th><th>Client</th><th>Status</th><th style="min-width:160px">Progress</th></tr>
          </thead>
          <tbody>
            <?php foreach (array_slice($projects, 0, 4) as $p): ?>
              <tr>
                <td style="font-weight:600"><?= htmlspecialchars($p['name']) ?></td>
                <td class="td-muted"><?= htmlspecialchars($p['client']) ?></td>
                <td><?= status_badge($p['status']) ?></td>
                <td>
                  <div style="display:flex;align-items:center;gap:.5rem">
                    <div class="progress-wrap progress-h2" style="flex:1">
                      <div class="progress-bar <?= $p['progress']==100?'full':'' ?>"
                           style="width:<?= $p['progress'] ?>%"></div>
                    </div>
                    <span style="font-size:.75rem;color:#86b9b0;width:2.5rem"><?= $p['progress'] ?>%</span>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

  </main><!-- /.page-content -->

<?php include __DIR__ . '/includes/footer.php'; ?>

<script>
// Earnings Bar Chart using Chart.js
(function(){
  const ctx = document.getElementById('earningsChart').getContext('2d');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: <?= json_encode($chart_labels) ?>,
      datasets: [{
        label: 'Paid (₱)',
        data: <?= json_encode($chart_earnings) ?>,
        backgroundColor: '#4c7273',
        borderRadius: 6,
        borderSkipped: false,
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: ctx => '₱' + ctx.parsed.y.toLocaleString()
          }
        }
      },
      scales: {
        x: { grid: { color: '#d0d6d6' }, ticks: { color: '#4c7273', font: { size: 11 } } },
        y: {
          grid: { color: '#d0d6d6' },
          ticks: {
            color: '#4c7273', font: { size: 11 },
            callback: v => '₱' + (v/1000).toFixed(0) + 'k'
          }
        }
      }
    }
  });
})();
</script>
