<?php

require 'insert.php';
require 'update.php';
require 'delete.php';
require 'select.php';

$editUser = null;
if (isset($_GET['edit'])) {
  $user_id = $_GET['edit'];
  $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
  $stmt->execute([$user_id]);
  $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
}

$totalRevenue = array_sum(array_column($users, 'amount'));
$avgOrder     = count($users) ? $totalRevenue / count($users) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Orders Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg:#f5f5f7; --surface:#fff; --border:#e4e4e7;
      --text:#18181b; --muted:#71717a;
      --accent:#2563eb; --accent-lt:#eff6ff;
      --green:#16a34a; --green-lt:#f0fdf4;
      --amber:#d97706; --danger:#dc2626;
      --radius:10px; --shadow:0 1px 3px rgba(0,0,0,.07);
    }
    body { font-family:'DM Sans',sans-serif; background:var(--bg); color:var(--text); min-height:100vh; }

    /* Topbar */
    .topbar { background:var(--surface); border-bottom:1px solid var(--border); height:56px;
      display:flex; align-items:center; padding:0 2rem; position:sticky; top:0; z-index:100; }
    .topbar-brand { font-size:.9rem; font-weight:600; color:var(--text); display:flex;
      align-items:center; gap:.5rem; text-decoration:none; }
    .topbar-brand i { color:var(--accent); font-size:1.1rem; }
    .topbar-pill { margin-left:auto; font-size:.7rem; font-weight:600; letter-spacing:.05em;
      text-transform:uppercase; color:var(--muted); background:var(--bg);
      border:1px solid var(--border); border-radius:20px; padding:3px 12px; }

    /* Layout */
    .page { max-width:1200px; margin:0 auto; padding:2rem 1.5rem; }
    .stats { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; margin-bottom:2rem; }
    .stat-card { background:var(--surface); border:1px solid var(--border);
      border-radius:var(--radius); padding:1.25rem 1.5rem; box-shadow:var(--shadow); }
    .stat-card .label { font-size:.7rem; font-weight:600; text-transform:uppercase;
      letter-spacing:.07em; color:var(--muted); margin-bottom:.4rem; }
    .stat-card .value { font-size:1.6rem; font-weight:600; line-height:1; }
    .stat-card .sub { font-size:.72rem; color:var(--muted); margin-top:.35rem; }
    .val-blue{color:var(--accent);} .val-green{color:var(--green);} .val-amber{color:var(--amber);}

    /* Main grid */
    .main-grid { display:grid; grid-template-columns:320px 1fr; gap:1.25rem; align-items:start; }

    /* Card */
    .card-shell { background:var(--surface); border:1px solid var(--border);
      border-radius:var(--radius); box-shadow:var(--shadow); overflow:hidden; }
    .card-head { padding:1rem 1.25rem; border-bottom:1px solid var(--border);
      display:flex; align-items:center; justify-content:space-between; }
    .card-head-title { font-size:.875rem; font-weight:600; }
    .card-head-sub { font-size:.72rem; color:var(--muted); margin-top:1px; }
    .card-body-pad { padding:1.25rem; }

    /* Form */
    .field-label { display:block; font-size:.7rem; font-weight:600; text-transform:uppercase;
      letter-spacing:.06em; color:var(--muted); margin-bottom:.35rem; }
    .field { width:100%; height:38px; padding:0 .75rem; border:1px solid var(--border);
      border-radius:7px; font-size:.875rem; font-family:inherit; color:var(--text);
      background:#fff; transition:border-color .15s, box-shadow .15s; outline:none; }
    .field:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(37,99,235,.1); }
    .field-group { display:flex; gap:.75rem; }
    .field-group > div { flex:1; }
    .divider { border:none; border-top:1px solid var(--border); margin:1rem 0; }
    .alert-ok { background:var(--green-lt); border:1px solid #bbf7d0; color:var(--green);
      border-radius:7px; padding:.6rem .9rem; font-size:.8rem; font-weight:500;
      display:flex; align-items:center; gap:.4rem; margin-bottom:1rem; }

    /* Buttons */
    .btn-primary-c { display:block; width:100%; height:38px; background:var(--accent);
      color:#fff; border:none; border-radius:7px; font-size:.875rem; font-weight:600;
      font-family:inherit; cursor:pointer; transition:background .15s; }
    .btn-primary-c:hover { background:#1d4ed8; }
    .btn-warn-c { display:block; width:100%; height:38px; background:var(--amber);
      color:#fff; border:none; border-radius:7px; font-size:.875rem; font-weight:600;
      font-family:inherit; cursor:pointer; transition:background .15s; margin-bottom:.5rem; }
    .btn-warn-c:hover { background:#b45309; }
    .btn-ghost-c { display:block; width:100%; height:38px; background:transparent;
      color:var(--muted); border:1px solid var(--border); border-radius:7px; font-size:.875rem;
      font-weight:500; font-family:inherit; cursor:pointer; text-align:center; line-height:36px;
      text-decoration:none; transition:background .15s; }
    .btn-ghost-c:hover { background:var(--bg); color:var(--text); }

    /* Table */
    .data-table { width:100%; border-collapse:collapse; }
    .data-table thead th { font-size:.68rem; font-weight:700; text-transform:uppercase;
      letter-spacing:.07em; color:var(--muted); padding:.65rem 1rem;
      border-bottom:1px solid var(--border); background:#fafafa; text-align:left; }
    .data-table tbody td { padding:.75rem 1rem; border-bottom:1px solid var(--border);
      font-size:.85rem; vertical-align:middle; }
    .data-table tbody tr:last-child td { border-bottom:none; }
    .data-table tbody tr:hover td { background:#fafafa; }

    /* Cells */
    .av { width:32px; height:32px; border-radius:50%; background:var(--accent-lt);
      color:var(--accent); font-size:.72rem; font-weight:700; display:inline-flex;
      align-items:center; justify-content:center; text-transform:uppercase; flex-shrink:0; }
    .user-name { font-size:.85rem; font-weight:500; }
    .user-email { font-size:.72rem; color:var(--muted); }
    .badge-id { font-size:.68rem; font-family:monospace; background:var(--bg);
      border:1px solid var(--border); color:var(--muted); border-radius:5px; padding:2px 7px; }
    .badge-product { font-size:.72rem; font-weight:500; background:var(--accent-lt);
      color:var(--accent); border-radius:5px; padding:3px 9px; }
    .amount-val { font-family:monospace; font-weight:600; color:var(--green); font-size:.85rem; }
    .act-btn { font-size:.75rem; font-weight:500; padding:4px 12px; border-radius:6px;
      border:1px solid var(--border); background:transparent; cursor:pointer;
      text-decoration:none; transition:background .12s, color .12s; }
    .act-edit { color:var(--accent); }
    .act-edit:hover { background:var(--accent-lt); border-color:var(--accent); color:var(--accent); }
    .act-del { color:var(--danger); }
    .act-del:hover { background:#fef2f2; border-color:var(--danger); color:var(--danger); }
    .empty-state { text-align:center; padding:3.5rem 1rem; color:var(--muted); }
    .empty-state i { font-size:2rem; opacity:.3; display:block; margin-bottom:.75rem; }
    .empty-state p { font-size:.85rem; }

    @media (max-width:900px) {
      .stats { grid-template-columns:1fr; }
      .main-grid { grid-template-columns:1fr; }
    }
  </style>
</head>
<body>

<header class="topbar">
  <a class="topbar-brand" href="#">
    <i class="bi bi-layers-fill"></i>
    Orders Dashboard
  </a>
  <span class="topbar-pill">PDO CRUD</span>
</header>

<div class="page">

  <div class="stats">
    <div class="stat-card">
      <div class="label">Total Records</div>
      <div class="value val-blue"><?= count($users) ?></div>
      <div class="sub">Entries in database</div>
    </div>
    <div class="stat-card">
      <div class="label">Total Revenue</div>
      <div class="value val-green">$<?= number_format($totalRevenue, 2) ?></div>
      <div class="sub">Sum of all orders</div>
    </div>
    <div class="stat-card">
      <div class="label">Avg. Order</div>
      <div class="value val-amber">$<?= number_format($avgOrder, 2) ?></div>
      <div class="sub">Per transaction</div>
    </div>
  </div>

  <div class="main-grid">

    <div class="card-shell">
      <div class="card-head">
        <div>
          <div class="card-head-title"><?= $editUser ? 'Edit Record' : 'New Entry' ?></div>
          <div class="card-head-sub"><?= $editUser ? 'Update the fields below' : 'Fill in the details to add a record' ?></div>
        </div>
      </div>
      <div class="card-body-pad">

        <?php if (isset($_POST['add']) || isset($_POST['update'])): ?>
          <div class="alert-ok"><i class="bi bi-check-circle-fill"></i> Record saved successfully.</div>
        <?php endif; ?>

        <form method="POST" action="landing.php">
          <?php if (!empty($editUser)): ?>
            <input type="hidden" name="user_id" value="<?= htmlspecialchars($editUser['user_id']) ?>">
          <?php endif; ?>

          <div style="margin-bottom:.9rem">
            <label class="field-label">Full Name</label>
            <input type="text" name="name" class="field" placeholder="e.g. Jane Doe"
              value="<?= !empty($editUser) ? htmlspecialchars($editUser['name']) : '' ?>" required>
          </div>

          <div style="margin-bottom:.9rem">
            <label class="field-label">Email Address</label>
            <input type="email" name="email" class="field" placeholder="e.g. jane@example.com"
              value="<?= !empty($editUser) ? htmlspecialchars($editUser['email']) : '' ?>" required>
          </div>

          <hr class="divider">

          <div class="field-group" style="margin-bottom:1.1rem">
            <div>
              <label class="field-label">Product</label>
              <input type="text" name="product" class="field" placeholder="e.g. Keyboard"
                value="<?= !empty($editUser) ? htmlspecialchars($editUser['product']) : '' ?>" required>
            </div>
            <div>
              <label class="field-label">Amount ($)</label>
              <input type="number" step="0.01" name="amount" class="field" placeholder="0.00"
                value="<?= !empty($editUser) ? htmlspecialchars($editUser['amount']) : '' ?>" required>
            </div>
          </div>

          <?php if (!empty($editUser)): ?>
            <button type="submit" name="update" class="btn-warn-c">Save Changes</button>
            <a href="landing.php" class="btn-ghost-c">Cancel</a>
          <?php else: ?>
            <button type="submit" name="add" class="btn-primary-c">Add Entry</button>
          <?php endif; ?>
        </form>

      </div>
    </div>

    <div class="card-shell">
      <div class="card-head">
        <div>
          <div class="card-head-title">User &amp; Order List</div>
          <div class="card-head-sub"><?= count($users) ?> record<?= count($users) !== 1 ? 's' : '' ?> found</div>
        </div>
      </div>

      <?php if (empty($users)): ?>
        <div class="empty-state">
          <i class="bi bi-inbox"></i>
          <p>No records yet. Add one using the form.</p>
        </div>
      <?php else: ?>
      <div style="overflow-x:auto">
        <table class="data-table">
          <thead>
            <tr>
              <th>ID</th><th>User</th><th>Product</th><th>Amount</th><th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
              <td><span class="badge-id">#<?= htmlspecialchars($user['user_id']) ?></span></td>
              <td>
                <div style="display:flex;align-items:center;gap:.6rem">
                  <div class="av"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
                  <div>
                    <div class="user-name"><?= htmlspecialchars($user['name']) ?></div>
                    <div class="user-email"><?= htmlspecialchars($user['email']) ?></div>
                  </div>
                </div>
              </td>
              <td>
                <?php if (!empty($user['product'])): ?>
                  <span class="badge-product"><?= htmlspecialchars($user['product']) ?></span>
                <?php else: ?>
                  <span style="color:var(--muted);font-size:.8rem">—</span>
                <?php endif; ?>
              </td>
              <td>
                <span class="amount-val">
                  <?= !empty($user['amount']) ? '$' . number_format($user['amount'], 2) : '—' ?>
                </span>
              </td>
              <td>
                <div style="display:flex;gap:.4rem">
                  <a href="?edit=<?= $user['user_id'] ?>" class="act-btn act-edit">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                  <a href="?delete=<?= $user['user_id'] ?>" class="act-btn act-del"
                     onclick="return confirm('Delete this record?')">
                    <i class="bi bi-trash"></i> Delete
                  </a>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>