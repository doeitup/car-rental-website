<?php
// dashboard.php — User Dashboard v2
require_once 'config.php';

if (empty($_SESSION['user_id'])) { header('Location: login.html'); exit; }

$user_id   = (int)$_SESSION['user_id'];
$user_name = htmlspecialchars($_SESSION['user_name']);

$bookings = $conn->query("
    SELECT b.*, c.name AS car_name, c.brand AS car_brand, c.image AS car_image, c.category
    FROM bookings b
    JOIN cars c ON b.car_id = c.id
    WHERE b.user_id = $user_id
    ORDER BY b.created_at DESC
");

$total_bookings = $bookings->num_rows;
$total_spent = 0; $upcoming = 0; $rows = [];
while ($row = $bookings->fetch_assoc()) {
    $total_spent += $row['total_price'];
    if ($row['start_date'] >= date('Y-m-d') && $row['status']==='confirmed') $upcoming++;
    $rows[] = $row;
}

$success = ''; $errors = [];
if (!empty($_SESSION['success'])) { $success=$_SESSION['success']; unset($_SESSION['success']); }
if (!empty($_SESSION['errors']))  { $errors =$_SESSION['errors'];  unset($_SESSION['errors']); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard — DriveElite</title>
  <link rel="stylesheet" href="style.css"/>
</head>
<body>
<div class="toast-container" id="toastContainer"></div>

<nav class="navbar">
  <div class="nav-inner">
    <a href="index.php" class="nav-logo">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
        <path d="M8 6h8l2 4H6L8 6z"/>
        <rect x="2" y="10" width="20" height="6" rx="2"/>
        <circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>
      </svg>
      DriveElite
    </a>
    <ul class="nav-links" id="navLinks">
      <li><a href="index.php">Home</a></li>
      <li><a href="dashboard.php" class="active">Dashboard</a></li>
      <li><a href="logout.php" class="btn-nav">Logout</a></li>
    </ul>
    <div class="hamburger" onclick="toggleNav()"><span></span><span></span><span></span></div>
  </div>
</nav>

<div class="page-wrap">
  <div class="container">

    <?php if ($success): ?>
    <div class="alert alert-success">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
      </svg>
      <?= htmlspecialchars($success) ?>
    </div>
    <?php endif; ?>
    <?php if ($errors): ?>
    <div class="alert alert-error">
      <div><strong>Error:</strong>
        <ul><?php foreach($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
      </div>
    </div>
    <?php endif; ?>

    <!-- Header -->
    <div class="dashboard-header">
      <div>

        <div class="dash-greeting">
<?php
$hour = date('H');

if ($hour < 12) {
    echo "Good morning";
} elseif ($hour < 17) {
    echo "Good afternoon";
} else {
    echo "Good evening";
}
?>,

</div>
        <div class="dash-name"><?= $user_name ?> <span>👋</span></div>
        <p style="color:var(--muted); margin-top:4px; font-size:0.9rem;"><?= htmlspecialchars($_SESSION['user_email']) ?></p>
      </div>
      <a href="index.php#cars" class="btn btn-primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Book a Car
      </a>
    </div>

    <!-- Stats -->
    <div class="dash-stats">
      <div class="stat-card">
        <div class="stat-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M8 6h8l2 4H6L8 6z"/>
            <rect x="2" y="10" width="20" height="6" rx="2"/>
            <circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>
          </svg>
        </div>
        <div class="stat-info"><div class="num"><?= $total_bookings ?></div><div class="lbl">Total Bookings</div></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <rect x="3" y="4" width="18" height="18" rx="2"/>
            <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
            <line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
        </div>
        <div class="stat-info"><div class="num"><?= $upcoming ?></div><div class="lbl">Upcoming Trips</div></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <line x1="12" y1="1" x2="12" y2="23"/>
            <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
          </svg>
        </div>
        <div class="stat-info"><div class="num">$<?= number_format($total_spent,0) ?></div><div class="lbl">Total Spent</div></div>
      </div>
    </div>

    <!-- Bookings Table -->
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; flex-wrap:wrap; gap:12px;">
      <h2 style="font-family:var(--font-head); font-size:1.5rem;">My Bookings</h2>
      <?php if ($total_bookings > 0): ?>
      <div style="display:flex; gap:8px;">
        <button class="filter-btn active" onclick="filterBookings('all',this)">All</button>
        <button class="filter-btn" onclick="filterBookings('confirmed',this)">Confirmed</button>
        <button class="filter-btn" onclick="filterBookings('completed',this)">Completed</button>
      </div>
      <?php endif; ?>
    </div>

    <?php if (empty($rows)): ?>
    <div class="card empty-state">
      <div class="empty-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <path d="M8 6h8l2 4H6L8 6z"/>
          <rect x="2" y="10" width="20" height="6" rx="2"/>
          <circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>
        </svg>
      </div>
      <h3>No bookings yet</h3>
      <p>Explore our fleet and book your first premium vehicle.</p>
      <a href="index.php#cars" class="btn btn-primary">Browse Fleet</a>
    </div>
    <?php else: ?>
    <div class="bookings-table-wrap">
      <table id="bookingsTable">
        <thead>
          <tr>
            <th>#</th>
            <th>Vehicle</th>
            <th>Pick-up</th>
            <th>Return</th>
            <th>Days</th>
            <th>Payment</th>
            <th>Total</th>
            <th>Status</th>
          </tr>
        </thead>
    </body>
          <?php foreach ($rows as $i => $b):
            $start  = new DateTime($b['start_date']);
            $end    = new DateTime($b['end_date']);
            $days   = $end->diff($start)->days;
            $isPast = $b['end_date'] < date('Y-m-d');
            $rowStatus = $isPast ? 'completed' : 'confirmed';
            $methodIcons = ['upi'=>'📲','card'=>'💳','netbanking'=>'🏦','wallet'=>'👛'];
            $method = $b['payment_method'] ?? null;
            $methodIcon = $methodIcons[$method] ?? '💳';
          ?>
          <tr data-status="<?= $rowStatus ?>">
            <td style="color:var(--muted);"><?= $i+1 ?></td>
            <td>
              <div class="td-car">
                <img class="td-car-img"
                     src="<?= htmlspecialchars($b['car_image']) ?>"
                     alt="<?= htmlspecialchars($b['car_name']) ?>"
                     onerror="this.src='https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=200&q=60'"/>
                <div>
                  <div class="td-car-name"><?= htmlspecialchars($b['car_name']) ?></div>
                  <div class="td-car-brand"><?= htmlspecialchars($b['car_brand']) ?></div>
                </div>
              </div>
            </td>
            <td><?= date('M j, Y', strtotime($b['start_date'])) ?></td>
            <td><?= date('M j, Y', strtotime($b['end_date'])) ?></td>
            <td><?= $days ?> day<?= $days!=1?'s':'' ?></td>
            <td>
              <?php if (!empty($b['payment_method'])): ?>
              <span style="font-size:0.82rem;">
                <?= $methodIcon ?> <?= ucfirst($b['payment_method']) ?>
              </span>
              <?php if ($b['txn_id']): ?>
              <br><span style="font-size:0.7rem; color:var(--muted);">TXN: <?= htmlspecialchars(substr($b['txn_id'],0,12)) ?>…</span>
              <?php endif; ?>
              <?php else: ?>
                <span style="color:var(--muted); font-size:0.82rem;">—</span>
              <?php endif; ?>
            </td>
            <td style="color:var(--accent); font-weight:600; font-family:var(--font-head);">
              $<?= number_format($b['total_price'],2) ?>
            </td>
            <td>
              <?php if ($isPast): ?>
                <span class="badge badge-red">Completed</span>
              <?php else: ?>
                <span class="badge badge-green">Confirmed</span>
              <?php endif; ?>
              <?php if (!empty($b['payment_status']) && $b['payment_status']==='paid'): ?>
                <br><span class="badge badge-green" style="margin-top:4px; font-size:0.65rem;">✓ Paid</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>

<footer>
  <div class="container">
    <p>&copy; <?= date('Y') ?> <span>DriveElite</span>. All rights reserved.</p>
  </div>
</footer>

<script>
function toggleNav() {
  document.getElementById('navLinks').classList.toggle('open');
}

function filterBookings(status, btn) {
  document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('#bookingsTable tbody tr').forEach(row => {
    const show = status === 'all' || row.dataset.status === status;
    row.style.display = show ? '' : 'none';
  });
}

<?php if ($success): ?>
window.addEventListener('load', () => showToast('Booking confirmed!', 'success'));
<?php endif; ?>

function showToast(msg, type='success') {
  const tc = document.getElementById('toastContainer');
  const t  = document.createElement('div');
  const icon = type==='success'?'✅':'❌';
  t.className = `toast ${type}`;
  t.innerHTML = `<span>${icon}</span><span>${msg}</span>`;
  tc.appendChild(t);
  setTimeout(() => t.remove(), 4000);
}
</script>
</body>
</html>
