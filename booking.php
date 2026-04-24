<?php
// booking.php — Car Booking + Payment Page v2
require_once 'config.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.html'); exit;
}

$car_id = (int)($_GET['car_id'] ?? 0);
$result = $conn->query("SELECT * FROM cars WHERE id = $car_id LIMIT 1");
if ($result->num_rows === 0) { header('Location: index.php'); exit; }
$car = $result->fetch_assoc();

$errors  = [];
$success = '';
if (!empty($_SESSION['success'])) { $success = $_SESSION['success']; unset($_SESSION['success']); }
if (!empty($_SESSION['errors']))  { $errors  = $_SESSION['errors'];  unset($_SESSION['errors']); }

$today     = date('Y-m-d');
$tomorrow  = date('Y-m-d', strtotime('+1 day'));
$next_week = date('Y-m-d', strtotime('+7 days'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Book <?= htmlspecialchars($car['brand'].' '.$car['name']) ?> — DriveElite</title>
  <link rel="stylesheet" href="style.css"/>
</head>
<body>

<!-- TOAST -->
<div class="toast-container" id="toastContainer"></div>

<!-- NAVBAR -->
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
      <li><a href="dashboard.php">Dashboard</a></li>
      <li><a href="logout.php" class="btn-nav">Logout</a></li>
    </ul>
    <div class="hamburger" onclick="toggleNav()"><span></span><span></span><span></span></div>
  </div>
</nav>

<!-- PAYMENT MODAL -->
<div class="modal-overlay" id="payModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Complete Payment</div>
      <button class="modal-close" onclick="closePayModal()">✕</button>
    </div>

    <!-- Processing -->
    <div class="pay-processing" id="payProcessing">
      <div class="spinner"></div>
      <p style="color:var(--muted);">Processing your payment…</p>
      <p style="font-size:0.82rem; color:var(--muted); margin-top:8px;">Please do not close this window</p>
    </div>

    <!-- Success -->
    <div class="pay-success" id="paySuccess">
      <div class="success-check">✅</div>
      <h3 style="font-family:var(--font-head); font-size:1.4rem; margin-bottom:8px;">Payment Successful!</h3>
      <p style="color:var(--muted); margin-bottom:8px;">Transaction ID: <span id="txnDisplay" style="color:var(--accent); font-weight:600;"></span></p>
      <p style="color:var(--muted); font-size:0.88rem; margin-bottom:24px;">Your booking is confirmed. Check your dashboard for details.</p>
      <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
    </div>

    <!-- Payment Form (main) -->
    <div id="payFormContent">
      <div class="pay-summary">
        <span style="color:var(--muted);">Total Amount</span>
        <span class="total-amount" id="modalTotal">$0.00</span>
      </div>

      <!-- Method Selector -->
      <p style="font-size:0.82rem; color:var(--muted); margin-bottom:12px; text-transform:uppercase; letter-spacing:0.06em;">Choose Payment Method</p>
      <div class="pay-methods">
        <button class="pay-method-btn" onclick="selectMethod('upi', this)">
          <span class="pay-icon">📲</span>UPI
        </button>
        <button class="pay-method-btn" onclick="selectMethod('card', this)">
          <span class="pay-icon">💳</span>Credit / Debit Card
        </button>
        <button class="pay-method-btn" onclick="selectMethod('netbanking', this)">
          <span class="pay-icon">🏦</span>Net Banking
        </button>
        <button class="pay-method-btn" onclick="selectMethod('wallet', this)">
          <span class="pay-icon">👛</span>Wallet
        </button>
      </div>

      <!-- UPI Panel -->
      <div class="pay-panel" id="panel-upi">
        <div class="upi-display">
          <div class="upi-qr">
            <svg viewBox="0 0 100 100" width="100" height="100">
              <rect width="100" height="100" fill="white"/>
              <!-- Simplified QR pattern -->
              <rect x="10" y="10" width="30" height="30" fill="#000"/>
              <rect x="15" y="15" width="20" height="20" fill="white"/>
              <rect x="20" y="20" width="10" height="10" fill="#000"/>
              <rect x="60" y="10" width="30" height="30" fill="#000"/>
              <rect x="65" y="15" width="20" height="20" fill="white"/>
              <rect x="70" y="20" width="10" height="10" fill="#000"/>
              <rect x="10" y="60" width="30" height="30" fill="#000"/>
              <rect x="15" y="65" width="20" height="20" fill="white"/>
              <rect x="20" y="70" width="10" height="10" fill="#000"/>
              <rect x="45" y="10" width="5" height="5" fill="#000"/>
              <rect x="45" y="20" width="5" height="5" fill="#000"/>
              <rect x="45" y="30" width="10" height="5" fill="#000"/>
              <rect x="55" y="45" width="5" height="5" fill="#000"/>
              <rect x="45" y="45" width="5" height="10" fill="#000"/>
              <rect x="60" y="50" width="10" height="5" fill="#000"/>
              <rect x="75" y="50" width="15" height="5" fill="#000"/>
              <rect x="60" y="60" width="5" height="15" fill="#000"/>
              <rect x="70" y="65" width="20" height="5" fill="#000"/>
              <rect x="80" y="70" width="10" height="10" fill="#000"/>
            </svg>
          </div>
          <p class="upi-id">driveelite@upi</p>
          <p style="font-size:0.78rem; color:var(--muted);">Scan & pay using any UPI app</p>
        </div>
        <div class="form-group">
          <label class="form-label">Or Enter UPI ID</label>
          <input type="text" class="form-control" id="upiId" placeholder="yourname@bank" />
        </div>
        <div style="display:flex; gap:8px; margin-bottom:16px; flex-wrap:wrap;">
          <?php foreach(['GPay','PhonePe','Paytm','BHIM','Amazon Pay'] as $app): ?>
          <span style="padding:6px 14px; background:var(--surface); border:1px solid var(--border); border-radius:20px; font-size:0.78rem; cursor:pointer;"
                onclick="document.getElementById('upiId').value=''">
            <?= $app ?>
          </span>
          <?php endforeach; ?>
        </div>
        <button class="btn btn-primary btn-full" onclick="processPayment('upi')">Pay Now via UPI</button>
      </div>

      <!-- Card Panel -->
      <div class="pay-panel" id="panel-card">
        <div class="card-grid">
          <div class="form-group card-full">
            <label class="form-label">Cardholder Name</label>
            <input type="text" class="form-control" id="cardName" placeholder="As on card"
                   value="<?= htmlspecialchars($_SESSION['user_name']) ?>"/>
          </div>
          <div class="form-group card-full">
            <label class="form-label">Card Number</label>
            <input type="text" class="form-control" id="cardNum" placeholder="1234 5678 9012 3456"
                   maxlength="19" oninput="formatCard(this)"/>
          </div>
          <div class="form-group">
            <label class="form-label">Expiry</label>
            <input type="text" class="form-control" id="cardExp" placeholder="MM / YY" maxlength="7"
                   oninput="formatExpiry(this)"/>
          </div>
          <div class="form-group">
            <label class="form-label">CVV</label>
            <input type="password" class="form-control" id="cardCvv" placeholder="•••" maxlength="4"/>
          </div>
        </div>
        <!-- Card type logos -->
        <div style="display:flex; gap:10px; margin-bottom:18px; align-items:center;">
          <span style="font-size:1.4rem;">💳</span>
          <span style="font-size:0.78rem; color:var(--muted);">Visa, Mastercard, RuPay, Amex accepted</span>
        </div>
        <button class="btn btn-primary btn-full" onclick="processPayment('card')">Pay Securely</button>
      </div>

      <!-- Net Banking Panel -->
      <div class="pay-panel" id="panel-netbanking">
        <p style="font-size:0.82rem; color:var(--muted); margin-bottom:12px;">Select your bank</p>
        <div class="netbank-list" id="netbankList">
          <?php foreach(['SBI','HDFC','ICICI','Axis','Kotak','PNB','Yes Bank','Other'] as $bank): ?>
          <label class="netbank-item">
            <input type="radio" name="bank" value="<?= $bank ?>">
            <span>🏦</span> <?= $bank ?>
          </label>
          <?php endforeach; ?>
        </div>
        <button class="btn btn-primary btn-full" onclick="processPayment('netbanking')">Continue to Bank</button>
      </div>

      <!-- Wallet Panel -->
      <div class="pay-panel" id="panel-wallet">
        <p style="font-size:0.82rem; color:var(--muted); margin-bottom:12px;">Select your wallet</p>
        <div class="wallet-list">
          <?php foreach([
            ['💚','Paytm'],['🟣','PhonePe'],['🔵','Amazon'],
            ['🟠','Mobikwik'],['🔴','FreeCharge'],['🟡','Airtel']
          ] as [$icon,$name]): ?>
          <div class="wallet-item" onclick="selectWallet(this)">
            <div class="wallet-icon"><?= $icon ?></div>
            <div><?= $name ?></div>
          </div>
          <?php endforeach; ?>
        </div>
        <button class="btn btn-primary btn-full" onclick="processPayment('wallet')">Pay via Wallet</button>
      </div>

      <!-- Hidden form to submit booking -->
      <form id="finalBookingForm" action="booking_handler.php" method="POST" style="display:none;">
        <input type="hidden" name="car_id"         value="<?= $car_id ?>"/>
        <input type="hidden" name="start_date"     id="f_start"/>
        <input type="hidden" name="end_date"       id="f_end"/>
        <input type="hidden" name="payment_method" id="f_method"/>
        <input type="hidden" name="txn_id"         id="f_txn"/>
      </form>
    </div><!-- /payFormContent -->
  </div>
</div>

<!-- PAGE CONTENT -->
<div class="page-wrap">
  <div class="container">

    <!-- Breadcrumb -->
    <div style="display:flex; align-items:center; gap:8px; color:var(--muted); font-size:0.85rem; margin-bottom:28px;">
      <a href="index.php" style="color:var(--muted);">Home</a>
      <span>›</span>
      <a href="index.php#cars" style="color:var(--muted);">Fleet</a>
      <span>›</span>
      <span style="color:var(--text);">Book <?= htmlspecialchars($car['brand'].' '.$car['name']) ?></span>
    </div>

    <h1 class="section-title" style="margin-bottom:4px;">Reserve Your Vehicle</h1>
    <p class="section-sub">Choose dates and complete payment to confirm</p>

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
      <div><strong>Please fix:</strong>
        <ul><?php foreach($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
      </div>
    </div>
    <?php endif; ?>
    <div id="formAlert" style="display:none;"></div>

    <div class="booking-layout">
      <!-- Booking Form -->
      <div>
        <div class="card">
          <h2 style="font-family:var(--font-head); font-size:1.4rem; margin-bottom:24px;">Booking Details</h2>
          <div class="form-group">
            <label class="form-label">Renter</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['user_name']) ?>" readonly style="opacity:.6;cursor:not-allowed;"/>
          </div>
          <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" value="<?= htmlspecialchars($_SESSION['user_email']) ?>" readonly style="opacity:.6;cursor:not-allowed;"/>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="start_date">Pick-up Date</label>
              <input type="date" id="start_date" class="form-control" min="<?= $today ?>" value="<?= $tomorrow ?>" required/>
            </div>
            <div class="form-group">
              <label class="form-label" for="end_date">Return Date</label>
              <input type="date" id="end_date" class="form-control" min="<?= $tomorrow ?>" value="<?= $next_week ?>" required/>
            </div>
          </div>

          <!-- Live pricing -->
          <div class="price-breakdown" id="livePricing" style="margin-bottom:24px;">
            <div class="price-row"><span>Price per day</span><span>$<?= number_format($car['price_per_day'],2) ?></span></div>
            <div class="price-row"><span>Duration</span><span id="liveDays">6 days</span></div>
            <div class="price-row total">
              <span>Estimated Total</span>
              <span id="liveTotal">$<?= number_format($car['price_per_day']*6,2) ?></span>
            </div>
          </div>

          <button class="btn btn-primary btn-full" style="font-size:1rem;padding:14px;" onclick="openPayModal()">
            <span>🔒</span> Proceed to Payment
          </button>
          <p style="text-align:center; color:var(--muted); font-size:0.78rem; margin-top:12px;">
            Secure payment · Free cancellation up to 24 hrs before pickup
          </p>
        </div>
      </div>

      <!-- Car Preview -->
      <div class="booking-car-preview">
        <img class="booking-car-img"
             src="<?= htmlspecialchars($car['image']) ?>"
             alt="<?= htmlspecialchars($car['brand'].' '.$car['name']) ?>"
             onerror="this.src='https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&q=80'"/>
        <div class="booking-car-info">
          <?php $origin = $car['origin'] ?? ''; ?>

<span class="badge <?= $origin === 'Indian' ? 'badge-india' : 'badge-gold' ?>" style="margin-bottom:10px;">
  <?= $origin === 'Indian' ? '🇮🇳 ' : '' ?><?= htmlspecialchars($car['category'] ?? '') ?>
</span>
          <div class="booking-car-name"><?= htmlspecialchars($car['name']) ?></div>
          <div class="booking-car-brand"><?= htmlspecialchars($car['brand']) ?></div>
          <div class="car-specs" style="margin-top:14px;">
            <div class="spec-item">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/>
              </svg><?= (int)$car['seats'] ?> Seats
            </div>
            <div class="spec-item">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
              </svg><?= htmlspecialchars($car['transmission']) ?>
            </div>
            <div class="spec-item">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 3h18v13H3zM8 21h8M12 16v5"/>
              </svg><?= htmlspecialchars($car['fuel_type']) ?>
            </div>
          </div>
          <div style="margin-top:16px; padding-top:16px; border-top:1px solid var(--border);">
            <div style="display:flex; align-items:baseline; gap:4px;">
              <span style="font-family:var(--font-head); font-size:2rem; color:var(--accent);">
                $<?= number_format($car['price_per_day'],0) ?>
              </span>
              <span style="color:var(--muted); font-size:0.85rem;">/day</span>
            </div>
          </div>
          <div style="margin-top:16px; display:flex; flex-direction:column; gap:8px;">
            <?php foreach(['Free cancellation','Full insurance included','24/7 roadside assistance'] as $f): ?>
            <div style="display:flex; align-items:center; gap:8px; font-size:0.82rem; color:var(--muted);">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--success)" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
              </svg>
              <?= $f ?>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<footer>
  <div class="container">
    <p>&copy; <?= date('Y') ?> <span>DriveElite</span>. All rights reserved.</p>
  </div>
</footer>

<script>
const pricePerDay = <?= (float)$car['price_per_day'] ?>;
const startInput  = document.getElementById('start_date');
const endInput    = document.getElementById('end_date');

function updatePricing() {
  const s = new Date(startInput.value), e = new Date(endInput.value);
  if (isNaN(s)||isNaN(e)||e<=s) {
    document.getElementById('liveDays').textContent='—';
    document.getElementById('liveTotal').textContent='—';
    return;
  }
  const days = Math.round((e-s)/86400000);
  document.getElementById('liveDays').textContent  = days+' day'+(days!==1?'s':'');
  document.getElementById('liveTotal').textContent = '$'+(days*pricePerDay).toFixed(2);
  document.getElementById('modalTotal').textContent= '$'+(days*pricePerDay).toFixed(2);
  endInput.min = startInput.value;
}
startInput.addEventListener('change', updatePricing);
endInput.addEventListener('change',   updatePricing);
updatePricing();

// ── Payment Modal ──
function openPayModal() {
  const s = new Date(startInput.value), e = new Date(endInput.value);
  const today = new Date(); today.setHours(0,0,0,0);
  const div = document.getElementById('formAlert');
  if (isNaN(s)||s<today) {
    div.className='alert alert-error'; div.textContent='Pick-up date must be today or later.'; div.style.display='flex'; return;
  }
  if (isNaN(e)||e<=s) {
    div.className='alert alert-error'; div.textContent='Return date must be after pick-up date.'; div.style.display='flex'; return;
  }
  div.style.display='none';
  document.getElementById('payModal').classList.add('open');
  document.body.style.overflow='hidden';
}

function closePayModal() {
  document.getElementById('payModal').classList.remove('open');
  document.body.style.overflow='';
}

document.getElementById('payModal').addEventListener('click', function(e) {
  if (e.target === this) closePayModal();
});

function selectMethod(method, btn) {
  document.querySelectorAll('.pay-method-btn').forEach(b=>b.classList.remove('selected'));
  btn.classList.add('selected');
  document.querySelectorAll('.pay-panel').forEach(p=>p.classList.remove('active'));
  document.getElementById('panel-'+method).classList.add('active');
}

function selectWallet(el) {
  document.querySelectorAll('.wallet-item').forEach(w=>w.classList.remove('selected'));
  el.classList.add('selected');
}

function selectNetbank(el) {
  document.querySelectorAll('.netbank-item').forEach(w=>w.classList.remove('selected'));
  el.classList.add('selected');
}

document.querySelectorAll('.netbank-item').forEach(item => {
  item.addEventListener('click', function() { selectNetbank(this); });
});

// Card formatting
function formatCard(el) {
  let v = el.value.replace(/\D/g,'').substring(0,16);
  el.value = v.match(/.{1,4}/g)?.join(' ')||v;
}
function formatExpiry(el) {
  let v = el.value.replace(/\D/g,'').substring(0,4);
  if (v.length>=3) v = v.substring(0,2)+' / '+v.substring(2);
  el.value = v;
}

// Process payment (simulated)
function processPayment(method) {
  // Validate method-specific fields
  if (method==='upi') {
    const uid = document.getElementById('upiId').value.trim();
    if (!uid) { showToast('Please enter your UPI ID','error'); return; }
  }
  if (method==='card') {
    const n = document.getElementById('cardNum').value.replace(/\s/g,'');
    const e = document.getElementById('cardExp').value;
    const c = document.getElementById('cardCvv').value;
    if (n.length<16) { showToast('Enter a valid 16-digit card number','error'); return; }
    if (!e.includes('/') || e.length<7) { showToast('Enter valid expiry MM / YY','error'); return; }
    if (c.length<3) { showToast('Enter a valid CVV','error'); return; }
  }
  if (method==='netbanking') {
    const sel = document.querySelector('.netbank-item.selected');
    if (!sel) { showToast('Please select a bank','error'); return; }
  }
  if (method==='wallet') {
    const sel = document.querySelector('.wallet-item.selected');
    if (!sel) { showToast('Please select a wallet','error'); return; }
  }

  // Show processing
  document.getElementById('payFormContent').style.display='none';
  document.getElementById('payProcessing').classList.add('show');

  // Simulate 2.5s processing
  setTimeout(() => {
    const txn = 'TXN'+Date.now().toString().slice(-10).toUpperCase();
    document.getElementById('payProcessing').classList.remove('show');
    document.getElementById('paySuccess').classList.add('show');
    document.getElementById('txnDisplay').textContent = txn;

    // Submit actual booking form
    document.getElementById('f_start').value  = startInput.value;
    document.getElementById('f_end').value    = endInput.value;
    document.getElementById('f_method').value = method;
    document.getElementById('f_txn').value    = txn;
    document.getElementById('finalBookingForm').submit();
  }, 2500);
}

function toggleNav() {
  document.getElementById('navLinks').classList.toggle('open');
}

function showToast(msg, type='success') {
  const tc = document.getElementById('toastContainer');
  const t  = document.createElement('div');
  const icon = type==='success'?'✅':type==='error'?'❌':'ℹ️';
  t.className=`toast ${type}`;
  t.innerHTML=`<span>${icon}</span><span>${msg}</span>`;
  tc.appendChild(t);
  setTimeout(()=>t.remove(), 3500);
}
</script>
</body>
</html>
