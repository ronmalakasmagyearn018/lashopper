<?php
require_once 'config.php';

// AJAX: delete user
if (isset($_POST['action']) && $_POST['action'] === 'delete_user') {
    $id = (int)$_POST['user_id'];
    $ok = mysqli_query($conn, "DELETE FROM users WHERE id=$id");
    echo json_encode(['success' => (bool)$ok]);
    exit;
}

// AJAX: toggle verification
if (isset($_POST['action']) && $_POST['action'] === 'verify_user') {
    $id  = (int)$_POST['user_id'];
    $val = (int)$_POST['value'];
    $col_check = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'is_verified'");
    if (mysqli_num_rows($col_check) > 0) {
        mysqli_query($conn, "UPDATE users SET is_verified=$val WHERE id=$id");
    }
    echo json_encode(['success' => true]);
    exit;
}

// ── AJAX: Get all products ──────────────────────────────────
if (isset($_GET['action']) && $_GET['action'] === 'get_products') {
    $res = mysqli_query($conn, "SELECT * FROM products ORDER BY id ASC");
    $rows = [];
    while ($r = mysqli_fetch_assoc($res)) {
        $rows[] = [
            'id'          => (int)$r['id'],
            'title'       => $r['title'],
            'price'       => (float)$r['price'],
            'img'         => $r['img'],
            'description' => $r['description'],
            'category'    => $r['category'],
            'rating'      => (float)$r['rating'],
            'review_count'=> (int)$r['review_count'],
            'stock'       => (int)$r['stock'],
            'is_active'   => (int)$r['is_active'],
        ];
    }
    echo json_encode(['success' => true, 'products' => $rows]);
    exit;
}

// ── AJAX: Add product ───────────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'add_product') {
    $title  = mysqli_real_escape_string($conn, trim($_POST['title']));
    $price  = (float)$_POST['price'];
    $img    = mysqli_real_escape_string($conn, trim($_POST['img'] ?? ''));
    $desc   = mysqli_real_escape_string($conn, trim($_POST['description'] ?? ''));
    $cat    = mysqli_real_escape_string($conn, trim($_POST['category'] ?? ''));
    $stock  = (int)($_POST['stock'] ?? 100);
    if (!$title || $price <= 0) { echo json_encode(['success'=>false,'message'=>'Title and price required.']); exit; }
    $ok = mysqli_query($conn, "INSERT INTO products (title,price,img,description,category,stock,created_at) VALUES ('$title','$price','$img','$desc','$cat','$stock',NOW())");
    $newId = mysqli_insert_id($conn);
    echo json_encode(['success' => (bool)$ok, 'id' => $newId]);
    exit;
}

// ── AJAX: Edit product ──────────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'edit_product') {
    $id    = (int)$_POST['id'];
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $price = (float)$_POST['price'];
    $img   = mysqli_real_escape_string($conn, trim($_POST['img'] ?? ''));
    $desc  = mysqli_real_escape_string($conn, trim($_POST['description'] ?? ''));
    $cat   = mysqli_real_escape_string($conn, trim($_POST['category'] ?? ''));
    $stock = (int)($_POST['stock'] ?? 0);
    $ok = mysqli_query($conn, "UPDATE products SET title='$title',price='$price',img='$img',description='$desc',category='$cat',stock='$stock',updated_at=NOW() WHERE id=$id");
    echo json_encode(['success' => (bool)$ok]);
    exit;
}

// ── AJAX: Update stock only ─────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'update_stock') {
    $id    = (int)$_POST['id'];
    $stock = (int)$_POST['stock'];
    $ok = mysqli_query($conn, "UPDATE products SET stock=$stock, updated_at=NOW() WHERE id=$id");
    echo json_encode(['success' => (bool)$ok]);
    exit;
}

// ── AJAX: Update order status ───────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'update_order_status') {
    $id = (int)$_POST['id'];
    $st = mysqli_real_escape_string($conn, $_POST['status']);
    $allowed = ['pending','processing','shipped','delivered','cancelled'];
    if (!in_array($st, $allowed)) { echo json_encode(['success'=>false]); exit; }
    $ok = mysqli_query($conn, "UPDATE orders SET status='$st' WHERE id=$id");
    echo json_encode(['success' => (bool)$ok]);
    exit;
}

// ── AJAX: Update delivery status (orderss table) ────────────
if (isset($_POST['action']) && $_POST['action'] === 'update_delivery_status') {
    $id = (int)$_POST['id'];
    $st = mysqli_real_escape_string($conn, $_POST['status']);
    $allowed = ['pending','processing','shipped','delivered','cancelled','received'];
    if (!in_array($st, $allowed)) { echo json_encode(['success'=>false]); exit; }
    $extra = ($st === 'received') ? ", received_at=NOW()" : "";
    $ok = mysqli_query($conn, "UPDATE orderss SET status='$st'$extra WHERE id=$id");
    echo json_encode(['success' => (bool)$ok]);
    exit;
}

// ── AJAX: Delete product ────────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'delete_product') {
    $id = (int)$_POST['id'];
    $ok = mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    echo json_encode(['success' => (bool)$ok]);
    exit;
}

// ── AJAX: Upload product image ───────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'upload_product_img') {
    if (!isset($_FILES['img_file']) || $_FILES['img_file']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'No file received.']);
        exit;
    }
    $allowed = ['image/jpeg','image/jpg','image/png','image/gif','image/webp'];
    $mime = mime_content_type($_FILES['img_file']['tmp_name']);
    if (!in_array($mime, $allowed)) {
        echo json_encode(['success' => false, 'message' => 'Only JPG, PNG, GIF, WEBP allowed.']);
        exit;
    }
    if ($_FILES['img_file']['size'] > 5 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'Max file size is 5MB.']);
        exit;
    }
    $upload_dir = __DIR__ . '/uploads/products/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
    $ext      = strtolower(pathinfo($_FILES['img_file']['name'], PATHINFO_EXTENSION));
    $filename = 'prod_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (move_uploaded_file($_FILES['img_file']['tmp_name'], $upload_dir . $filename)) {
        echo json_encode(['success' => true, 'filename' => 'uploads/products/' . $filename]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Could not save file. Check folder permissions.']);
    }
    exit;
}

// ══ PRODUCTS (needed early for stats) ══
$prod_res2 = mysqli_query($conn, "SELECT * FROM products ORDER BY id ASC");
$prod_arr  = [];
while ($pr2 = mysqli_fetch_assoc($prod_res2)) {
    $prod_arr[] = [
        'id'          => (int)$pr2['id'],
        'title'       => $pr2['title'],
        'price'       => (float)$pr2['price'],
        'img'         => $pr2['img'],
        'description' => $pr2['description'],
        'category'    => $pr2['category'],
        'rating'      => (float)($pr2['rating'] ?? 0),
        'review_count'=> (int)($pr2['review_count'] ?? 0),
        'stock'       => (int)($pr2['stock'] ?? 0),
        'is_active'   => (int)($pr2['is_active'] ?? 1),
    ];
}
$total_products = count($prod_arr);
$in_stock_count = count(array_filter($prod_arr, fn($p) => $p['stock'] > 5));
$low_stock_count= count(array_filter($prod_arr, fn($p) => $p['stock'] > 0 && $p['stock'] <= 5));
$out_stock_count= count(array_filter($prod_arr, fn($p) => $p['stock'] === 0));

// ══ ORDERS ══
$db_orders = [];
$orders_check = mysqli_query($conn, "SHOW TABLES LIKE 'orders'");
if (mysqli_num_rows($orders_check) > 0) {
    // Detect column names safely
    $col_res = mysqli_query($conn, "SHOW COLUMNS FROM orders");
    $ord_cols = [];
    while ($c = mysqli_fetch_assoc($col_res)) $ord_cols[] = $c['Field'];

    $cname_col   = in_array('cname', $ord_cols) ? 'cname' : (in_array('customer_name', $ord_cols) ? 'customer_name' : 'id');
    $date_col    = in_array('order_date', $ord_cols) ? 'order_date' : (in_array('created_at', $ord_cols) ? 'created_at' : null);
    $msg_col     = in_array('seller_message', $ord_cols) ? 'seller_message' : null;

    $ord_res = mysqli_query($conn, "SELECT * FROM orders ORDER BY " . ($date_col ?? 'id') . " DESC");
    while ($or = mysqli_fetch_assoc($ord_res)) {
        $db_orders[] = [
            'id'             => (int)$or['id'],
            'cname'          => $or[$cname_col] ?? 'Customer',
            'product_title'  => $or['product_title'] ?? ($or['product_name'] ?? 'Product'),
            'quantity'       => (int)($or['quantity'] ?? 1),
            'total_amount'   => (float)($or['total_amount'] ?? $or['amount'] ?? 0),
            'payment_method' => $or['payment_method'] ?? 'cod',
            'status'         => $or['status'] ?? 'pending',
            'order_date'     => $or[$date_col ?? 'id'] ?? date('Y-m-d H:i:s'),
            'seller_message' => $msg_col ? ($or[$msg_col] ?? '') : '',
        ];
    }
}

// ── Dashboard stats: combine orders + orderss ──────────────
$total_orders   = count($db_orders);
$pending_orders = count(array_filter($db_orders, fn($o) => $o['status'] === 'pending'));
$this_month     = date('Y-m');
$current_year   = date('Y');

// Revenue from orders table (non-cancelled)
$revenue_month  = 0;
$revenue_total  = 0;
foreach ($db_orders as $o) {
    if ($o['status'] !== 'cancelled') {
        $revenue_total += $o['total_amount'];
        if (substr($o['order_date'], 0, 7) === $this_month)
            $revenue_month += $o['total_amount'];
    }
}

// Revenue from orderss table (non-cancelled) — this is where real purchases live
$orderss_revenue_month = 0;
$orderss_revenue_total = 0;
$orderss_total         = 0;
$orderss_pending       = 0;
$orderss_rows          = []; // for graph merging

$del_check2 = mysqli_query($conn, "SHOW TABLES LIKE 'orderss'");
if (mysqli_num_rows($del_check2) > 0) {
    $dcol2 = mysqli_query($conn, "SHOW COLUMNS FROM orderss");
    $dcols2 = [];
    while ($c = mysqli_fetch_assoc($dcol2)) $dcols2[] = $c['Field'];
    $d_date2 = in_array('order_date', $dcols2) ? 'order_date' : (in_array('created_at', $dcols2) ? 'created_at' : null);
    $d_amt2  = in_array('total_amount', $dcols2) ? 'total_amount' : (in_array('amount', $dcols2) ? 'amount' : (in_array('total', $dcols2) ? 'total' : null));

    if ($d_date2 && $d_amt2) {
        $r2 = mysqli_query($conn, "SELECT status, $d_date2 AS odate, $d_amt2 AS oamt FROM orderss");
        while ($row2 = mysqli_fetch_assoc($r2)) {
            $orderss_total++;
            if ($row2['status'] === 'pending') $orderss_pending++;
            if ($row2['status'] !== 'cancelled') {
                $orderss_revenue_total += (float)$row2['oamt'];
                if (substr($row2['odate'], 0, 7) === $this_month)
                    $orderss_revenue_month += (float)$row2['oamt'];
            }
            $orderss_rows[] = ['status' => $row2['status'], 'odate' => $row2['odate'], 'oamt' => (float)$row2['oamt']];
        }
    }
}

// Combined totals
$grand_total_orders   = $total_orders + $orderss_total;
$grand_pending_orders = $pending_orders + $orderss_pending;
$grand_revenue_month  = $revenue_month + $orderss_revenue_month;
$grand_revenue_total  = $revenue_total + $orderss_revenue_total;

// ── Daily sales (last 7 days) — both tables ──────────────────
$month_names = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
$daily_data  = [];
for ($i = 6; $i >= 0; $i--) {
    $day_label = date('D', strtotime("-{$i} days"));
    $day_date  = date('Y-m-d', strtotime("-{$i} days"));
    $day_total = 0;
    // from orders
    foreach ($db_orders as $o) {
        if (substr($o['order_date'], 0, 10) === $day_date && $o['status'] !== 'cancelled')
            $day_total += $o['total_amount'];
    }
    // from orderss
    foreach ($orderss_rows as $r) {
        if (substr($r['odate'], 0, 10) === $day_date && $r['status'] !== 'cancelled')
            $day_total += $r['oamt'];
    }
    $daily_data[] = ['date' => $day_label, 'amount' => round($day_total, 2)];
}

// ── Monthly revenue (current year) — both tables ─────────────
$monthly_data = [];
for ($m = 1; $m <= 12; $m++) {
    $mkey   = $current_year . '-' . str_pad($m, 2, '0', STR_PAD_LEFT);
    $mtotal = 0;
    foreach ($db_orders as $o) {
        if (substr($o['order_date'], 0, 7) === $mkey && $o['status'] !== 'cancelled')
            $mtotal += $o['total_amount'];
    }
    foreach ($orderss_rows as $r) {
        if (substr($r['odate'], 0, 7) === $mkey && $r['status'] !== 'cancelled')
            $mtotal += $r['oamt'];
    }
    $monthly_data[] = ['month' => $month_names[$m-1], 'amount' => round($mtotal, 2)];
}

// ══ DELIVERIES (orderss table) ══
$db_deliveries = [];
$del_check = mysqli_query($conn, "SHOW TABLES LIKE 'orderss'");
if (mysqli_num_rows($del_check) > 0) {
    $dcol_res = mysqli_query($conn, "SHOW COLUMNS FROM orderss");
    $del_cols = [];
    while ($c = mysqli_fetch_assoc($dcol_res)) $del_cols[] = $c['Field'];

    $d_cname  = in_array('cname', $del_cols) ? 'cname' : (in_array('customer_name', $del_cols) ? 'customer_name' : (in_array('name', $del_cols) ? 'name' : 'id'));
    $d_date   = in_array('order_date', $del_cols) ? 'order_date' : (in_array('created_at', $del_cols) ? 'created_at' : null);
    $d_addr   = in_array('address', $del_cols) ? 'address' : (in_array('delivery_address', $del_cols) ? 'delivery_address' : null);
    $d_phone  = in_array('phone', $del_cols) ? 'phone' : (in_array('contact', $del_cols) ? 'contact' : null);

    $del_res = mysqli_query($conn, "SELECT * FROM orderss ORDER BY " . ($d_date ?? 'id') . " DESC");
    while ($dr = mysqli_fetch_assoc($del_res)) {
        $db_deliveries[] = [
            'id'             => (int)$dr['id'],
            'cname'          => $dr[$d_cname] ?? 'Customer',
            'product_title'  => $dr['product_title'] ?? ($dr['product_name'] ?? ($dr['item'] ?? 'Product')),
            'quantity'       => (int)($dr['quantity'] ?? 1),
            'total_amount'   => (float)($dr['total_amount'] ?? ($dr['amount'] ?? ($dr['total'] ?? 0))),
            'payment_method' => $dr['payment_method'] ?? ($dr['payment'] ?? 'cod'),
            'status'         => $dr['status'] ?? 'pending',
            'order_date'     => $d_date ? ($dr[$d_date] ?? date('Y-m-d H:i:s')) : date('Y-m-d H:i:s'),
            'address'        => $d_addr ? ($dr[$d_addr] ?? '') : '',
            'phone'          => $d_phone ? ($dr[$d_phone] ?? '') : '',
        ];
    }
}
$total_deliveries   = count($db_deliveries);
$shipped_count      = count(array_filter($db_deliveries, fn($d) => $d['status'] === 'shipped'));
$delivered_count    = count(array_filter($db_deliveries, fn($d) => $d['status'] === 'delivered'));
$pending_del_count  = count(array_filter($db_deliveries, fn($d) => $d['status'] === 'pending'));

// ══ REVIEWS ══
$db_reviews = [];
$rev_check = mysqli_query($conn, "SHOW TABLES LIKE 'reviews'");
if (mysqli_num_rows($rev_check) > 0) {
    $rv_res = mysqli_query($conn, "
        SELECT r.id, r.rating, r.comment,
               COALESCE(r.review_date, NOW()) AS review_date,
               COALESCE(u.username, 'User') AS username,
               COALESCE(p.title, 'Product') AS product_title
        FROM reviews r
        LEFT JOIN users u ON r.user_id = u.id
        LEFT JOIN products p ON r.product_id = p.id
        ORDER BY review_date DESC
    ");
    if ($rv_res) {
        while ($rv = mysqli_fetch_assoc($rv_res)) {
            $db_reviews[] = [
                'id'           => (int)$rv['id'],
                'username'     => $rv['username'],
                'product_title'=> $rv['product_title'],
                'rating'       => (int)$rv['rating'],
                'comment'      => $rv['comment'] ?? '',
                'review_date'  => $rv['review_date'],
            ];
        }
    }
}

// Add created_at column if it doesn't exist yet
$col_check = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'created_at'");
if (mysqli_num_rows($col_check) === 0) {
    mysqli_query($conn, "ALTER TABLE users ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP");
}

// Detect other columns
$col_result = mysqli_query($conn, "SHOW COLUMNS FROM users");
$columns = [];
while ($col = mysqli_fetch_assoc($col_result)) $columns[] = $col['Field'];

$has_verified = in_array('is_verified', $columns);
$has_email    = in_array('email', $columns);
$has_username = in_array('username', $columns);

$select_fields = ['id'];
if ($has_username) $select_fields[] = 'username';
if ($has_email)    $select_fields[] = 'email';
if ($has_verified) $select_fields[] = 'is_verified';
$select_fields[] = 'created_at'; // always present now

$sql = "SELECT " . implode(', ', $select_fields) . " FROM users ORDER BY created_at DESC";
$users_result = mysqli_query($conn, $sql);
$db_users = [];
while ($row = mysqli_fetch_assoc($users_result)) {
    if (!isset($row['is_verified'])) $row['is_verified'] = 0;
    if (!isset($row['email']))       $row['email'] = '';
    if (!isset($row['username']))    $row['username'] = 'User #' . $row['id'];
    $db_users[] = $row;
}

$total_users    = count($db_users);
$verified_users = $has_verified ? count(array_filter($db_users, fn($u) => $u['is_verified'] == 1)) : 0;
$seven_days_ago = date('Y-m-d H:i:s', strtotime('-7 days'));
$new_users      = count(array_filter($db_users, fn($u) => $u['created_at'] >= $seven_days_ago));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>LaShopper PH — Admin Panel</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="<?php echo 'style.css'; ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<style>
    :root{--sb:#4a1c6e;--sba:#6b2fa0;--sbt:#d4b8f0;--pr:#8b2fc9;--pl:#f3e8ff;--bg:#f5f0fa;--card:#fff;--gr:#22c55e;--or:#f59e0b;--rd:#ef4444;--te:#06b6d4;--tx:#1e0a35;--mu:#6b7280;--bo:#e9d8f7;--sh:0 2px 16px rgba(139,47,201,.08);--shl:0 8px 32px rgba(139,47,201,.18);}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Nunito',sans-serif;background:var(--bg);color:var(--tx);display:flex;min-height:100vh;overflow-x:hidden;}
#sidebar{width:240px;min-height:100vh;background:var(--sb);display:flex;flex-direction:column;position:fixed;top:0;left:0;z-index:100;box-shadow:4px 0 24px rgba(74,28,110,.35);}
.sb-brand{display:flex;align-items:center;gap:12px;padding:22px 20px 18px;border-bottom:1px solid rgba(255,255,255,.08);}
.sb-logo{width:42px;height:42px;background:linear-gradient(135deg,#c44dff,#8b2fc9,#4a1c6e);border-radius:12px;display:flex;align-items:center;justify-content:center;font-weight:900;font-size:18px;color:#fff;box-shadow:0 4px 14px rgba(139,47,201,.55);flex-shrink:0;}
.sb-brand-text h2{font-size:15px;font-weight:900;color:#fff;letter-spacing:1px;font-family:'Poppins',sans-serif;}
.sb-brand-text p{font-size:10px;color:var(--sbt);margin-top:1px;}
.sb-sec{font-size:10px;font-weight:800;color:rgba(197,197,232,.4);text-transform:uppercase;letter-spacing:1.5px;padding:18px 20px 6px;}
.sb-div{height:1px;background:rgba(255,255,255,.07);margin:6px 16px;}
nav a{display:flex;align-items:center;gap:12px;padding:11px 20px;color:var(--sbt);text-decoration:none;font-size:13.5px;font-weight:600;border-left:3px solid transparent;transition:all .2s;cursor:pointer;}
nav a:hover{background:var(--sba);color:#fff;}
nav a.active{background:linear-gradient(90deg,rgba(196,77,255,.25),rgba(139,47,201,.35));color:#fff;border-left-color:#c44dff;}
nav a i{width:18px;text-align:center;font-size:15px;color:rgba(197,197,232,.65);transition:color .2s;}
nav a:hover i,nav a.active i{color:#d4aaff;}
.sb-badge{margin-left:auto;color:#fff;font-size:10px;font-weight:800;padding:2px 7px;border-radius:20px;min-width:20px;text-align:center;}
.sb-badge.r{background:#ef4444;}.sb-badge.o{background:#f59e0b;}.sb-badge.g{background:#22c55e;}
.sb-foot{margin-top:auto;padding:16px 20px;border-top:1px solid rgba(255,255,255,.08);display:flex;align-items:center;gap:10px;}
.sb-av{width:38px;height:38px;background:linear-gradient(135deg,#c44dff,#22c55e);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:900;font-size:15px;flex-shrink:0;}
.sb-info p{font-size:13px;color:#fff;font-weight:700;}.sb-info span{font-size:11px;color:var(--sbt);}
#main{margin-left:240px;flex:1;display:flex;flex-direction:column;min-height:100vh;}
.topbar{background:var(--sb);color:#fff;padding:0 28px;height:64px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 2px 16px rgba(74,28,110,.4);position:sticky;top:0;z-index:90;}
.tb-left{display:flex;align-items:center;gap:14px;}
.tb-left h1{font-size:17px;font-weight:900;letter-spacing:2px;text-transform:uppercase;font-family:'Poppins',sans-serif;}
.tb-bc{display:flex;align-items:center;gap:6px;font-size:12px;color:rgba(255,255,255,.5);font-weight:600;}
.tb-bc .sep{color:rgba(255,255,255,.25);}.tb-bc .cur{color:#ff9999;}
.tb-right{display:flex;align-items:center;gap:10px;}
.tb-search{display:flex;align-items:center;background:rgba(255,255,255,.1);border-radius:10px;padding:7px 14px;gap:8px;transition:background .2s;}
.tb-search:focus-within{background:rgba(255,255,255,.18);}
.tb-search input{background:none;border:none;outline:none;color:#fff;font-size:13px;font-family:'Nunito',sans-serif;width:160px;}
.tb-search input::placeholder{color:rgba(255,255,255,.45);}.tb-search i{color:rgba(255,255,255,.45);font-size:13px;}
.content{padding:28px;flex:1;}
.panel{display:none;animation:fadeUp .3s ease;}
.panel.active{display:block;}
@keyframes fadeUp{from{opacity:0;transform:translateY(14px);}to{opacity:1;transform:translateY(0);}}
.wb{background:linear-gradient(135deg,#4a1c6e,#8b2fc9,#c44dff,#ff6eb7);border-radius:20px;padding:28px 32px;margin-bottom:26px;display:flex;align-items:center;justify-content:space-between;position:relative;overflow:hidden;box-shadow:0 8px 32px rgba(139,47,201,.28);}
.wb::before{content:'';position:absolute;top:-40px;right:-40px;width:200px;height:200px;background:rgba(255,255,255,.06);border-radius:50%;}
.wb-left h2{font-size:22px;font-weight:900;color:#fff;font-family:'Poppins',sans-serif;margin-bottom:4px;}
.wb-left p{font-size:14px;color:rgba(255,255,255,.75);font-weight:600;}
.date-pill{display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.15);border-radius:20px;padding:5px 14px;font-size:12px;color:#fff;font-weight:700;margin-top:10px;}
.wb-right{display:flex;gap:14px;position:relative;z-index:1;}
.wms{background:rgba(255,255,255,.15);border-radius:14px;padding:14px 20px;text-align:center;min-width:90px;border:1px solid rgba(255,255,255,.2);}
.wms-v{font-size:20px;font-weight:900;color:#fff;font-family:'Poppins',sans-serif;line-height:1.1;}
.wms-l{font-size:11px;color:rgba(255,255,255,.7);font-weight:700;margin-top:3px;}
.sg{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:26px;}
.sc{background:var(--card);border-radius:18px;padding:20px;display:flex;align-items:center;gap:14px;box-shadow:var(--sh);border:1px solid var(--bo);transition:transform .22s,box-shadow .22s;position:relative;overflow:hidden;}
.sc:hover{transform:translateY(-3px);box-shadow:var(--shl);}
.sc::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;}
.sc.blue::before{background:linear-gradient(90deg,#3a3abf,#6c6cff);}
.sc.green::before{background:linear-gradient(90deg,#22c55e,#4ade80);}
.sc.orange::before{background:linear-gradient(90deg,#f59e0b,#fbbf24);}
.sc.purple::before{background:linear-gradient(90deg,#8b2fc9,#c44dff);}
.sc.teal::before{background:linear-gradient(90deg,#06b6d4,#22d3ee);}
.sc.red::before{background:linear-gradient(90deg,#ef4444,#f87171);}
.sc.pink::before{background:linear-gradient(90deg,#ec4899,#f472b6);}
.sc.indigo::before{background:linear-gradient(90deg,#6366f1,#818cf8);}
.si{width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;}
.si.blue{background:#eff0ff;color:#3a3abf;}.si.green{background:#f0fdf4;color:#22c55e;}.si.orange{background:#fffbeb;color:#f59e0b;}.si.purple{background:#f3e8ff;color:#8b2fc9;}.si.teal{background:#ecfeff;color:#06b6d4;}.si.red{background:#fef2f2;color:#ef4444;}.si.pink{background:#fdf2f8;color:#ec4899;}.si.indigo{background:#eef2ff;color:#6366f1;}
.sc-info .lbl{font-size:12px;font-weight:700;color:var(--mu);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;}
.sc-info .val{font-size:24px;font-weight:900;color:var(--tx);font-family:'Poppins',sans-serif;line-height:1.1;}
.sc-info .sub{font-size:11.5px;font-weight:700;color:var(--gr);margin-top:4px;display:flex;align-items:center;gap:4px;}
.sc-info .sub.n{color:var(--mu);}
.pc{background:var(--card);border-radius:18px;padding:22px;box-shadow:var(--sh);border:1px solid var(--bo);margin-bottom:22px;}
.sh{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;}
.sh h3{font-size:17px;font-weight:900;color:var(--tx);display:flex;align-items:center;gap:8px;}
.sh h3 .dot{width:8px;height:8px;border-radius:50%;background:linear-gradient(135deg,#c44dff,#8b2fc9);}
.view-all{font-size:12px;font-weight:700;color:var(--pr);background:var(--pl);padding:5px 14px;border-radius:20px;transition:all .2s;border:none;cursor:pointer;text-decoration:none;}
.view-all:hover{background:var(--pr);color:#fff;}
.cr{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:22px;}
.tw{overflow-x:auto;}
.at{width:100%;border-collapse:collapse;font-size:13px;}
.at thead th{background:#f8f4fe;padding:11px 14px;text-align:left;font-weight:800;color:#5b2d8f;border-bottom:2px solid var(--bo);white-space:nowrap;font-size:11px;text-transform:uppercase;letter-spacing:.5px;}
.at tbody tr{border-bottom:1px solid #f3eafa;transition:background .12s;}
.at tbody tr:last-child{border-bottom:none;}
.at tbody tr:hover{background:#faf5ff;}
.at td{padding:10px 14px;color:#374151;vertical-align:middle;}
.tb{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:16px;}
.sb{display:flex;align-items:center;gap:9px;background:#f8f4fe;border:1.5px solid var(--bo);border-radius:12px;padding:8px 13px;min-width:220px;}
.sb input{border:none;background:transparent;outline:none;font-size:13.5px;color:var(--tx);width:100%;font-family:'Nunito',sans-serif;}
.sb i{color:#b794e8;}
.fs{padding:9px 12px;border:1.5px solid var(--bo);border-radius:12px;font-size:13px;font-family:'Nunito',sans-serif;color:var(--tx);background:#fff;outline:none;cursor:pointer;}
.fs:focus{border-color:var(--pr);}
.badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:800;white-space:nowrap;}
.badge.pending{background:#fef3c7;color:#b45309;}
.badge.processing{background:#dbeafe;color:#1d4ed8;}
.badge.shipped{background:#e0e7ff;color:#4338ca;}
.badge.delivered{background:#dcfce7;color:#15803d;}
.badge.received{background:#dbeafe;color:#1d4ed8;}
.img-upload-wrap{display:flex;align-items:flex-start;gap:14px;background:#faf5ff;border:2px dashed #d8b4fe;border-radius:12px;padding:14px;}
.img-preview-box{width:100px;height:100px;min-width:100px;border-radius:10px;background:#f3e8ff;overflow:hidden;border:1.5px solid #e9d5ff;flex-shrink:0;}
.badge.cancelled{background:#fee2e2;color:#b91c1c;}
.badge.verified{background:#dcfce7;color:#15803d;}
.badge.unverified{background:#f3f4f6;color:#6b7280;}
.av{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#8b2fc9,#c44dff);display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px;font-weight:900;flex-shrink:0;}
.ss{padding:5px 8px;border:1.5px solid var(--bo);border-radius:8px;font-size:12px;font-family:'Nunito',sans-serif;color:var(--tx);background:#fff;outline:none;cursor:pointer;}
.btn{display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:10px;font-size:13px;font-weight:700;font-family:'Nunito',sans-serif;cursor:pointer;border:none;transition:all .2s;}
.btn-p{background:linear-gradient(135deg,#8b2fc9,#c44dff);color:#fff;box-shadow:0 4px 14px rgba(139,47,201,.3);}
.btn-p:hover{opacity:.9;transform:translateY(-1px);}
.btn-e{background:#eff0ff;color:#3a3abf;}
.btn-e:hover{background:#3a3abf;color:#fff;}
.btn-d{background:#fee2e2;color:#b91c1c;}
.btn-d:hover{background:#b91c1c;color:#fff;}
.btn-sm{padding:5px 10px;font-size:11px;border-radius:7px;}
.qag{display:grid;grid-template-columns:repeat(6,1fr);gap:14px;}
.qb{background:#f8f4fe;border:1.5px solid var(--bo);border-radius:14px;padding:18px 12px;display:flex;flex-direction:column;align-items:center;gap:10px;cursor:pointer;transition:all .2s;font-size:12px;font-weight:700;color:var(--tx);text-align:center;}
.qb:hover{background:var(--pr);color:#fff;border-color:var(--pr);transform:translateY(-2px);}
.qb:hover .qi{background:rgba(255,255,255,.2);color:#fff;}
.qi{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;transition:all .2s;}
.qi.blue{background:#eff0ff;color:#3a3abf;}.qi.green{background:#f0fdf4;color:#22c55e;}.qi.purple{background:#f3e8ff;color:#8b2fc9;}.qi.teal{background:#ecfeff;color:#06b6d4;}.qi.indigo{background:#eef2ff;color:#6366f1;}.qi.orange{background:#fffbeb;color:#f59e0b;}
.pill{display:inline-flex;align-items:center;gap:8px;padding:7px 16px;border-radius:20px;font-size:12px;font-weight:800;margin-bottom:14px;}
.mo{display:none;position:fixed;inset:0;background:rgba(30,10,53,.5);z-index:200;align-items:center;justify-content:center;backdrop-filter:blur(4px);}
.mo.open{display:flex;}
.mb{background:#fff;border-radius:20px;width:560px;max-width:95vw;max-height:90vh;overflow:hidden;box-shadow:0 24px 64px rgba(74,28,110,.35);display:flex;flex-direction:column;}
.mh{display:flex;align-items:center;justify-content:space-between;padding:20px 24px;border-bottom:1px solid var(--bo);}
.mh h3{font-size:16px;font-weight:900;}
.mc{background:none;border:none;font-size:22px;cursor:pointer;color:var(--mu);line-height:1;}
.mc:hover{color:var(--rd);}
.mbody{padding:24px;overflow-y:auto;flex:1;}
.mf{padding:16px 24px;border-top:1px solid var(--bo);display:flex;gap:10px;}
.fg{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px;}
.fg .full{grid-column:1/-1;}
.fg label{font-size:11px;font-weight:800;color:var(--mu);text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:5px;}
.fi{width:100%;padding:10px 14px;border:1.5px solid var(--bo);border-radius:10px;font-size:13.5px;font-family:'Nunito',sans-serif;color:var(--tx);outline:none;transition:border .2s;background:#fff;}
.fi:focus{border-color:var(--pr);}
textarea.fi{resize:vertical;}
.sbg{flex:1;height:8px;background:#f3eafa;border-radius:4px;overflow:hidden;}
.sbf{height:100%;border-radius:4px;transition:width .3s;}
.stars{color:#f59e0b;font-size:14px;letter-spacing:1px;}
#toast{position:fixed;bottom:28px;right:28px;padding:12px 22px;border-radius:12px;color:#fff;font-size:13px;font-weight:800;font-family:'Nunito',sans-serif;box-shadow:0 8px 24px rgba(0,0,0,.2);opacity:0;transform:translateY(10px);transition:all .3s;z-index:999;pointer-events:none;}
#toast.show{opacity:1;transform:translateY(0);}
</style>

<!-- SIDEBAR -->
<div id="sidebar">
  <div class="sb-brand">
    <div class="sb-logo"><img src="logo.png" width="30" height="30" alt="Logo" style="border-radius:6px;object-fit:contain;" onerror="this.outerHTML='🛍️'"></div>
    <div class="sb-brand-text"><h2>LASHOPPER</h2><p>Admin Panel</p></div>
  </div>
  <div class="sb-sec">Main</div>
  <nav>
    <a class="nav-link active" data-panel="dashboard"><i class="fas fa-gauge-high"></i>Dashboard</a>
    <a class="nav-link" data-panel="orders"><i class="fas fa-check-circle"></i>Received</a>
    <a class="nav-link" data-panel="deliveries"><i class="fas fa-truck"></i>Deliveries</a>
    <a class="nav-link" data-panel="users"><i class="fas fa-users"></i>Users</a>
    <div class="sb-div"></div>
    <div class="sb-sec">Catalog</div>
    <a class="nav-link" data-panel="products"><i class="fas fa-box-open"></i>Products</a>
    <a class="nav-link" data-panel="addProduct"><i class="fas fa-plus-circle"></i>Add Product</a>
    <a class="nav-link" data-panel="inventory"><i class="fas fa-warehouse"></i>Inventory</a>
    <div class="sb-div"></div>
    <div class="sb-sec">Feedback</div>
    <a class="nav-link" data-panel="reviews"><i class="fas fa-star"></i>Reviews</a>
  </nav>
  <div class="sb-foot">
    <div class="sb-av">A</div>
    <div class="sb-info"><p>Admin</p><span>Admin</span></div>
  </div>
</div>

<!-- MAIN -->
<div id="main">
  <div class="topbar">
    <div class="tb-left">
      <h1>LaShopper PH</h1>
      <div class="tb-bc"><span class="sep">/</span><span>Admin</span><span class="sep">/</span><span class="cur" id="bc">Dashboard</span></div>
    </div>
    <div class="tb-right">
      <div class="tb-search"><i class="fas fa-magnifying-glass"></i><input type="text" placeholder="Search…" id="gs" oninput="gSearch(this.value)"></div>
    </div>
  </div>

  <div class="content">

    <!-- DASHBOARD -->
    <div class="panel active" id="panel-dashboard">
      <div class="wb">
        <div class="wb-left">
          <h2>Welcome back, Admin! 👋</h2>
          <p>Here's what's happening with LaShopper PH today.</p>
          <div class="date-pill"><i class="fas fa-calendar-days"></i><span id="dd"></span></div>
        </div>
        <div class="wb-right">
          <div class="wms"><div class="wms-v">₱<?php echo number_format($grand_revenue_month, 0); ?></div><div class="wms-l">Revenue</div></div>
          <div class="wms"><div class="wms-v"><?php echo $grand_total_orders; ?></div><div class="wms-l">Orders</div></div>
          <div class="wms"><div class="wms-v"><?php echo $total_users; ?></div><div class="wms-l">Users</div></div>
        </div>
      </div>
      <div class="sg">
       <div class="sc orange"><div class="si orange"><i class="fas fa-cart-shopping"></i></div><div class="sc-info"><div class="lbl">Total Orders</div><div class="val"><?php echo $grand_total_orders; ?></div><div class="sub n"><i class="fas fa-clock"></i><?php echo $grand_pending_orders; ?> pending</div></div></div>
       <div class="sc red"><div class="si red"><i class="fas fa-clock"></i></div><div class="sc-info"><div class="lbl">Pending Orders</div><div class="val"><?php echo $grand_pending_orders; ?></div><div class="sub n"><i class="fas fa-circle-dot"></i>Needs action</div></div></div>
       <div class="sc purple"><div class="si purple"><i class="fas fa-peso-sign"></i></div><div class="sc-info"><div class="lbl">Revenue This Month</div><div class="val" style="font-size:18px;">₱<?php echo number_format($grand_revenue_month, 2); ?></div><div class="sub n"><i class="fas fa-calendar"></i><?php echo date('M Y'); ?></div></div></div>
       <div class="sc teal"><div class="si teal"><i class="fas fa-user-group"></i></div><div class="sc-info"><div class="lbl">Total Users</div><div class="val"><?php echo $total_users; ?></div><div class="sub n"><i class="fas fa-user-check"></i><?php echo $verified_users; ?> verified</div></div></div>
       <div class="sc blue"><div class="si blue"><i class="fas fa-box-open"></i></div><div class="sc-info"><div class="lbl">Products</div><div class="val"><?php echo $total_products; ?></div><div class="sub n"><i class="fas fa-exclamation-triangle"></i><?php echo $low_stock_count; ?> low stock</div></div></div>
       <div class="sc green"><div class="si green"><i class="fas fa-user-check"></i></div><div class="sc-info"><div class="lbl">Verified Users</div><div class="val"><?php echo $verified_users; ?></div><div class="sub n"><i class="fas fa-minus"></i>of <?php echo $total_users; ?> total</div></div></div>
       <div class="sc pink"><div class="si pink"><i class="fas fa-peso-sign"></i></div><div class="sc-info"><div class="lbl">Total Revenue</div><div class="val" style="font-size:18px;">₱<?php echo number_format($grand_revenue_total, 2); ?></div><div class="sub"><i class="fas fa-arrow-up"></i>All time</div></div></div>
       <div class="sc indigo"><div class="si indigo"><i class="fas fa-triangle-exclamation"></i></div><div class="sc-info"><div class="lbl">Low Stock Items</div><div class="val"><?php echo $low_stock_count; ?></div><div class="sub n"><i class="fas fa-box"></i>Items ≤5 units</div></div></div>
      </div>
      <div class="cr">
        <div class="pc" style="margin-bottom:0;"><div class="sh"><h3><span class="dot"></span>Daily Sales</h3><div style="display:flex;flex-direction:column;align-items:flex-end;gap:2px;"><small style="color:var(--mu);font-size:12px;">Last 7 Days</small><small style="color:var(--pr);font-size:11px;font-weight:800;" id="dailyYear"></small></div></div><div style="position:relative;height:180px;width:100%;"><canvas id="dsc"></canvas></div></div>
        <div class="pc" style="margin-bottom:0;"><div class="sh"><h3><span class="dot"></span>Monthly Revenue</h3><small style="color:var(--pr);font-size:12px;font-weight:800;" id="monthlyYear"></small></div><div style="position:relative;height:180px;width:100%;"><canvas id="mrc"></canvas></div></div>
      </div>
      <div class="pc" style="margin-top:22px;">
        <div class="sh"><h3><span class="dot"></span>Recently Received Orders</h3><button class="view-all" onclick="nav('orders')">View All →</button></div>
        <div class="tw"><table class="at"><thead><tr><th>#</th><th>Customer</th><th>Product</th><th>Qty</th><th>Amount</th><th>Payment</th><th>Date</th></tr></thead><tbody id="recentOrdersTbody"></tbody></table></div>
      </div>
      <div class="pc" style="margin-top:22px;">
        <div class="sh"><h3><span class="dot"></span>Quick Actions</h3></div>
        <div class="qag">
          <div class="qb" onclick="nav('addProduct')"><div class="qi blue"><i class="fas fa-plus-circle"></i></div>Add Product</div>
          <div class="qb" onclick="nav('orders')"><div class="qi green"><i class="fas fa-shopping-bag"></i></div>View Orders</div>
          <div class="qb" onclick="nav('users')"><div class="qi purple"><i class="fas fa-users"></i></div>Manage Users</div>
          <div class="qb" onclick="nav('inventory')"><div class="qi teal"><i class="fas fa-warehouse"></i></div>Inventory</div>
          <div class="qb" onclick="nav('reviews')"><div class="qi indigo"><i class="fas fa-star"></i></div>Reviews</div>
          <div class="qb" onclick="nav('messages')"><div class="qi orange"><i class="fas fa-envelope"></i></div>Messages</div>
        </div>
      </div>
    </div>

    <!-- USERS -->
    <div class="panel" id="panel-users">
      <div class="sh" style="margin-bottom:20px;"><h3><span class="dot"></span>Users <span style="font-size:14px;font-weight:600;color:var(--mu);" id="userCountLabel">(<?php echo $total_users; ?>)</span></h3></div>
      <div class="sg" style="grid-template-columns:repeat(3,1fr);margin-bottom:20px;">
        <div class="sc teal"><div class="si teal"><i class="fas fa-users"></i></div><div class="sc-info"><div class="lbl">Total Users</div><div class="val"><?php echo $total_users; ?></div></div></div>
        <div class="sc green"><div class="si green"><i class="fas fa-user-check"></i></div><div class="sc-info"><div class="lbl">Verified</div><div class="val"><?php echo $verified_users; ?></div></div></div>
        <div class="sc orange"><div class="si orange"><i class="fas fa-user-plus"></i></div><div class="sc-info"><div class="lbl">New (Last 7 Days)</div><div class="val"><?php echo $new_users; ?></div></div></div>
      </div>
      <div class="pc">
        <div class="pill" style="background:#dcfce7;color:#15803d;"><i class="fas fa-user-plus"></i>&nbsp;New Users — Last 7 Days&nbsp;<span id="nuCount" style="background:#16a34a;color:#fff;border-radius:20px;padding:1px 8px;font-size:11px;"><?php echo $new_users; ?></span></div>
        <div class="tb"><div class="sb"><i class="fas fa-search"></i><input type="text" id="nuSearch" placeholder="Search new users…" oninput="filterUsers()"></div></div>
        <div class="tw" id="nuWrap"></div>
      </div>
      <div class="pc">
        <div class="pill" style="background:#f3f4f6;color:#374151;"><i class="fas fa-users"></i>&nbsp;All Users&nbsp;<span id="auCount" style="background:#6b7280;color:#fff;border-radius:20px;padding:1px 8px;font-size:11px;"><?php echo $total_users; ?></span></div>
        <div class="tb">
          <div class="sb"><i class="fas fa-search"></i><input type="text" id="auSearch" placeholder="Search users…" oninput="filterUsers()"></div>
          <select class="fs" id="uvf" onchange="filterUsers()"><option value="">All</option><option value="1">Verified</option><option value="0">Unverified</option></select>
        </div>
        <div class="tw" id="auWrap"></div>
      </div>
    </div>

    <!-- PRODUCTS -->
    <div class="panel" id="panel-products">
      <div class="sh" style="margin-bottom:20px;"><h3><span class="dot"></span>Products <span style="font-size:14px;font-weight:600;color:var(--mu);">(<?php echo $total_products; ?>)</span></h3><button class="btn btn-p" onclick="nav('addProduct')"><i class="fas fa-plus"></i> Add Product</button></div>
      <div class="pc">
        <div class="tb">
          <div class="sb"><i class="fas fa-search"></i><input type="text" id="prSearch" placeholder="Search products…" oninput="filterProducts()"></div>
          <select class="fs" id="prCat" onchange="filterProducts()">
            <option value="">All Categories</option>
            <option>Gadgets</option><option>Fashion - Men</option><option>Fashion - Women</option>
            <option>Health & Beauty</option><option>Home & Living</option><option>Kitchen</option>
            <option>Sports</option><option>Kids & Toys</option>
          </select>
        </div>
        <div class="tw"><table class="at"><thead><tr><th>ID</th><th>Image</th><th>Title</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead>
        <tbody id="prTbody"></tbody></table></div>
      </div>
    </div>

    <!-- ADD PRODUCT -->
    <div class="panel" id="panel-addProduct">
      <div class="sh" style="margin-bottom:20px;"><h3><span class="dot"></span>Add New Product</h3><button class="view-all" onclick="nav('products')">← Back to Products</button></div>
      <div class="pc" style="max-width:700px;">
        <div class="fg">
          <div><label>Product Title *</label><input class="fi" id="np_t" placeholder="e.g. Wireless Earbuds Pro"></div>
          <div><label>Category</label><select class="fi" id="np_c"><option>Gadgets</option><option>Fashion - Men</option><option>Fashion - Women</option><option>Health & Beauty</option><option>Home & Living</option><option>Kitchen</option><option>Sports</option><option>Kids & Toys</option><option>Travel</option><option>Office</option><option>Automotive</option><option>Pets</option><option>Essentials</option><option>Tools</option></select></div>
          <div><label>Price (₱) *</label><input class="fi" id="np_p" type="number" placeholder="0.00" min="0" step="0.01"></div>
          <div><label>Stock Quantity</label><input class="fi" id="np_s" type="number" placeholder="0" min="0"></div>
          <div>
            <label>Product Image</label>
            <div class="img-upload-wrap" id="np_img_wrap">
              <div class="img-preview-box" id="np_preview_box">
                <img id="np_preview" src="" alt="" style="display:none;width:100%;height:100%;object-fit:cover;border-radius:10px;">
                <div id="np_preview_placeholder" style="display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;color:#9ca3af;gap:6px;">
                  <i class="fas fa-image" style="font-size:28px;"></i>
                  <span style="font-size:12px;">No image selected</span>
                </div>
              </div>
              <div style="display:flex;flex-direction:column;gap:8px;flex:1;">
                <button type="button" class="btn btn-p" onclick="document.getElementById('np_file_input').click()" style="padding:10px 16px;font-size:13px;"><i class="fas fa-folder-open"></i> Browse File</button>
                <input type="file" id="np_file_input" accept="image/*" style="display:none;" onchange="handleImgUpload(this,'np_i','np_preview','np_preview_placeholder','np_upload_status')">
                <input type="hidden" id="np_i">
                <div id="np_upload_status" style="font-size:12px;color:var(--mu);"></div>
                <div style="font-size:11px;color:#9ca3af;">JPG, PNG, GIF, WEBP — max 5MB</div>
              </div>
            </div>
          </div>
          <div class="full"><label>Description</label><textarea class="fi" id="np_d" rows="3" placeholder="Describe the product…"></textarea></div>
        </div>
        <button class="btn btn-p" onclick="addProd()" style="padding:11px 28px;font-size:14px;"><i class="fas fa-save"></i> Save Product</button>
        <button class="btn" onclick="nav('products')" style="background:#f3f4f6;color:#374151;margin-left:8px;padding:11px 20px;">Cancel</button>
      </div>
    </div>

    <!-- INVENTORY -->
    <div class="panel" id="panel-inventory">
      <div class="sh" style="margin-bottom:20px;"><h3><span class="dot"></span>Inventory Overview</h3></div>
      <div class="sg" style="grid-template-columns:repeat(4,1fr);margin-bottom:20px;">
        <div class="sc indigo"><div class="si indigo"><i class="fas fa-boxes-stacked"></i></div><div class="sc-info"><div class="lbl">Total Products</div><div class="val"><?php echo $total_products; ?></div></div></div>
        <div class="sc green"><div class="si green"><i class="fas fa-circle-check"></i></div><div class="sc-info"><div class="lbl">In Stock (&gt;5)</div><div class="val"><?php echo $in_stock_count; ?></div></div></div>
        <div class="sc orange"><div class="si orange"><i class="fas fa-triangle-exclamation"></i></div><div class="sc-info"><div class="lbl">Low Stock (≤5)</div><div class="val"><?php echo $low_stock_count; ?></div></div></div>
        <div class="sc red"><div class="si red"><i class="fas fa-ban"></i></div><div class="sc-info"><div class="lbl">Out of Stock</div><div class="val"><?php echo $out_stock_count; ?></div></div></div>
      </div>
      <div class="pc">
        <div class="tb">
          <div class="sb"><i class="fas fa-search"></i><input type="text" id="invQ" placeholder="Search products…" oninput="filterInv()"></div>
          <select class="fs" id="invSF" onchange="filterInv()"><option value="">All Stock</option><option value="ok">In Stock (&gt;5)</option><option value="low">Low Stock (≤5)</option><option value="out">Out of Stock</option></select>
        </div>
        <div class="tw"><table class="at"><thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock Level</th><th>Status</th><th>Edit</th></tr></thead>
        <tbody id="invTbody"></tbody></table></div>
      </div>
    </div>

    <!-- RECEIVED ORDERS -->
    <div class="panel" id="panel-orders">
      <div class="sh" style="margin-bottom:20px;">
        <h3><span class="dot"></span>Received Orders <span style="font-size:14px;font-weight:600;color:var(--mu);">(<span id="receivedCount">0</span>)</span></h3>
      </div>
      <!-- Summary stats -->
      <div class="sg" style="grid-template-columns:repeat(4,1fr);margin-bottom:20px;">
        <div class="sc green"><div class="si green"><i class="fas fa-circle-check"></i></div><div class="sc-info"><div class="lbl">Total Received</div><div class="val" id="rcvTotal">0</div></div></div>
        <div class="sc blue"><div class="si blue"><i class="fas fa-peso-sign"></i></div><div class="sc-info"><div class="lbl">Total Revenue</div><div class="val" id="rcvRevenue">₱0</div></div></div>
        <div class="sc purple"><div class="si purple"><i class="fas fa-box-open"></i></div><div class="sc-info"><div class="lbl">Unique Products</div><div class="val" id="rcvProducts">0</div></div></div>
        <div class="sc orange"><div class="si orange"><i class="fas fa-users"></i></div><div class="sc-info"><div class="lbl">Customers</div><div class="val" id="rcvCustomers">0</div></div></div>
      </div>
      <div class="pc">
        <div class="tb">
          <div class="sb"><i class="fas fa-search"></i><input type="text" id="rcvQ" placeholder="Search customer, product…" oninput="filterRcv()"></div>
          <select class="fs" id="rcvPF" onchange="filterRcv()">
            <option value="">All Payment</option>
            <option value="cod">Cash on Delivery</option>
            <option value="gcash">GCash</option>
          </select>
        </div>
        <div class="tw">
          <table class="at">
            <thead>
              <tr>
                <th>#ID</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Amount</th>
                <th>Payment</th>
                <th>Address</th>
                <th>Received Date</th>
              </tr>
            </thead>
            <tbody id="rcvTbody"></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- DELIVERIES -->
    <div class="panel" id="panel-deliveries">
      <div class="sh" style="margin-bottom:20px;"><h3><span class="dot"></span>Deliveries <span style="font-size:14px;font-weight:600;color:var(--mu);">(<?php echo $total_deliveries; ?>)</span></h3></div>
      <div class="sg" style="grid-template-columns:repeat(4,1fr);margin-bottom:20px;">
        <div class="sc blue"><div class="si blue"><i class="fas fa-truck"></i></div><div class="sc-info"><div class="lbl">Total</div><div class="val"><?php echo $total_deliveries; ?></div></div></div>
        <div class="sc orange"><div class="si orange"><i class="fas fa-clock"></i></div><div class="sc-info"><div class="lbl">Pending</div><div class="val"><?php echo $pending_del_count; ?></div></div></div>
        <div class="sc purple"><div class="si purple"><i class="fas fa-shipping-fast"></i></div><div class="sc-info"><div class="lbl">Shipped</div><div class="val"><?php echo $shipped_count; ?></div></div></div>
        <div class="sc green"><div class="si green"><i class="fas fa-circle-check"></i></div><div class="sc-info"><div class="lbl">Delivered</div><div class="val"><?php echo $delivered_count; ?></div></div></div>
      </div>
      <div class="pc">
        <div class="tb">
          <div class="sb"><i class="fas fa-search"></i><input type="text" id="delQ" placeholder="Search customer, product…" oninput="filterDels()"></div>
          <select class="fs" id="delSF" onchange="filterDels()">
            <option value="">All Status</option>
            <option value="pending">Pending</option>
            <option value="processing">Processing</option>
            <option value="shipped">Shipped</option>
            <option value="delivered">Delivered</option>
            <option value="received">Received</option>
            <option value="cancelled">Cancelled</option>
          </select>
        </div>
        <div class="tw">
          <table class="at">
            <thead><tr><th>#ID</th><th>Customer</th><th>Product</th><th>Qty</th><th>Amount</th><th>Payment</th><th>Address</th><th>Status</th><th>Date</th></tr></thead>
            <tbody id="delTbody"></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- REVIEWS -->
    <div class="panel" id="panel-reviews">
      <div class="sh" style="margin-bottom:20px;"><h3><span class="dot"></span>Customer Reviews <span style="font-size:14px;font-weight:600;color:var(--mu);">(<?php echo count($db_reviews); ?>)</span></h3></div>
      <div class="pc">
        <div class="tb">
          <div class="sb"><i class="fas fa-search"></i><input type="text" id="rvQ" placeholder="Search reviews…" oninput="filterRvs()"></div>
          <select class="fs" id="rvRF" onchange="filterRvs()"><option value="">All Ratings</option><option value="5">★★★★★ 5 Stars</option><option value="4">★★★★ 4+ Stars</option><option value="3">★★★ 3+ Stars</option><option value="1">★ Below 3</option></select>
        </div>
        <div class="tw"><table class="at"><thead><tr><th>#</th><th>User</th><th>Product</th><th>Rating</th><th>Comment</th><th>Date</th></tr></thead>
        <tbody id="rvTbody"></tbody></table></div>
      </div>
    </div>


    

  </div>
</div>

<!-- EDIT PRODUCT MODAL -->
<div class="mo" id="editModal">
  <div class="mb">
    <div class="mh"><h3><i class="fas fa-pen" style="color:var(--pr);margin-right:8px;"></i>Edit Product</h3><button class="mc" onclick="closeM('editModal')">&times;</button></div>
    <div class="mbody">
      <input type="hidden" id="e_id">
      <div class="fg">
        <div><label>Product Title *</label><input class="fi" id="e_t" placeholder="Product title"></div>
        <div><label>Category</label><select class="fi" id="e_c"><option>Gadgets</option><option>Fashion - Men</option><option>Fashion - Women</option><option>Health & Beauty</option><option>Home & Living</option><option>Kitchen</option><option>Sports</option><option>Kids & Toys</option><option>Travel</option><option>Office</option><option>Automotive</option><option>Pets</option><option>Essentials</option><option>Tools</option></select></div>
        <div><label>Price (₱)</label><input class="fi" id="e_p" type="number" min="0" step="0.01"></div>
        <div><label>Stock</label><input class="fi" id="e_s" type="number" min="0"></div>
        <div>
            <label>Product Image</label>
            <div class="img-upload-wrap" id="e_img_wrap">
              <div class="img-preview-box" id="e_preview_box">
                <img id="e_preview" src="" alt="" style="display:none;width:100%;height:100%;object-fit:cover;border-radius:10px;">
                <div id="e_preview_placeholder" style="display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;color:#9ca3af;gap:6px;">
                  <i class="fas fa-image" style="font-size:24px;"></i>
                  <span style="font-size:11px;">Current image</span>
                </div>
              </div>
              <div style="display:flex;flex-direction:column;gap:8px;flex:1;">
                <button type="button" class="btn btn-p" onclick="document.getElementById('e_file_input').click()" style="padding:9px 14px;font-size:12px;"><i class="fas fa-folder-open"></i> Browse File</button>
                <input type="file" id="e_file_input" accept="image/*" style="display:none;" onchange="handleImgUpload(this,'e_i','e_preview','e_preview_placeholder','e_upload_status')">
                <input type="hidden" id="e_i">
                <div id="e_upload_status" style="font-size:12px;color:var(--mu);"></div>
                <div style="font-size:11px;color:#9ca3af;">JPG, PNG, GIF, WEBP — max 5MB</div>
              </div>
            </div>
          </div>
        <div class="full"><label>Description</label><textarea class="fi" id="e_d" rows="3"></textarea></div>
      </div>
    </div>
    <div class="mf"><button class="btn btn-p" onclick="saveEdit()"><i class="fas fa-save"></i> Save Changes</button><button class="btn" onclick="closeM('editModal')" style="background:#f3f4f6;color:#374151;">Cancel</button></div>
  </div>
</div>

<!-- STOCK MODAL -->
<div class="mo" id="stockModal">
  <div class="mb" style="max-width:400px;">
    <div class="mh"><h3><i class="fas fa-boxes-stacked" style="color:var(--pr);margin-right:8px;"></i>Edit Stock</h3><button class="mc" onclick="closeM('stockModal')">&times;</button></div>
    <div class="mbody">
      <p id="smName" style="font-weight:800;color:var(--tx);margin-bottom:16px;font-size:14px;"></p>
      <input type="hidden" id="smId">
      <div><label style="font-size:11px;font-weight:800;color:var(--mu);text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:5px;">Stock Quantity</label><input class="fi" id="smQty" type="number" min="0" placeholder="Enter stock amount"></div>
    </div>
    <div class="mf"><button class="btn btn-p" onclick="saveStock()"><i class="fas fa-save"></i> Save Stock</button><button class="btn" onclick="closeM('stockModal')" style="background:#f3f4f6;color:#374151;">Cancel</button></div>
  </div>
</div>

<div id="toast"></div>

<script>
/* ══════════ USERS FROM DATABASE ══════════ */
const SEVEN_DAYS = 7*24*60*60*1000;
const now = Date.now();

let ALL_USERS = <?php echo json_encode(array_values(array_map(fn($u) => [
    'id'          => (int)$u['id'],
    'username'    => $u['username'],
    'email'       => $u['email'],
    'is_verified' => (int)$u['is_verified'],
    'created_at'  => $u['created_at'],
], $db_users)), JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>;

/* ── Products loaded from database ── */
let ALL_PRODUCTS = <?php
    $prod_res = mysqli_query($conn, "SELECT * FROM products ORDER BY id ASC");
    $prod_arr = [];
    while ($pr = mysqli_fetch_assoc($prod_res)) {
        $prod_arr[] = [
            'id'          => (int)$pr['id'],
            'title'       => $pr['title'],
            'price'       => (float)$pr['price'],
            'img'         => $pr['img'],
            'description' => $pr['description'],
            'category'    => $pr['category'],
            'rating'      => (float)$pr['rating'],
            'review_count'=> (int)$pr['review_count'],
            'stock'       => (int)$pr['stock'],
            'is_active'   => (int)$pr['is_active'],
        ];
    }
    echo json_encode(array_values($prod_arr), JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT);
?>;

let ALL_ORDERS = <?php
    $ao_rows = [];
    $ao_check = mysqli_query($conn, "SHOW TABLES LIKE 'orderss'");
    if (mysqli_num_rows($ao_check) > 0) {
        // Ensure received_at column exists
        mysqli_query($conn, "ALTER TABLE orderss ADD COLUMN IF NOT EXISTS received_at DATETIME DEFAULT NULL");
        $ao_cols_res = mysqli_query($conn, "SHOW COLUMNS FROM orderss");
        $ao_cols = [];
        while ($c = mysqli_fetch_assoc($ao_cols_res)) $ao_cols[] = $c['Field'];
        $ao_cname = in_array('customer_name', $ao_cols) ? 'customer_name' : (in_array('cname', $ao_cols) ? 'cname' : 'user_id');
        $ao_date  = in_array('order_date', $ao_cols) ? 'order_date' : (in_array('created_at', $ao_cols) ? 'created_at' : 'id');
        $ao_addr  = in_array('delivery_address', $ao_cols) ? 'delivery_address' : (in_array('address', $ao_cols) ? 'address' : null);
        $ao_rcv   = in_array('received_at', $ao_cols) ? 'received_at' : null;

        // Join with users to get customer name
        $ao_res = mysqli_query($conn,
            "SELECT o.*, u.username AS _uname
             FROM orderss o
             LEFT JOIN users u ON o.user_id = u.id
             ORDER BY o.$ao_date DESC");
        while ($row = mysqli_fetch_assoc($ao_res)) {
            $ao_rows[] = [
                'id'              => (int)$row['id'],
                'cname'           => $row['_uname'] ?? ($row[$ao_cname] ?? 'Customer'),
                'product_id'      => (int)($row['product_id'] ?? 0),
                'product_title'   => $row['product_title'] ?? ($row['product_name'] ?? 'Product'),
                'product_img'     => $row['product_img'] ?? '',
                'quantity'        => (int)($row['quantity'] ?? 1),
                'unit_price'      => (float)($row['unit_price'] ?? 0),
                'total_amount'    => (float)($row['total_amount'] ?? $row['amount'] ?? 0),
                'payment_method'  => $row['payment_method'] ?? 'cod',
                'status'          => $row['status'] ?? 'pending',
                'order_date'      => $row[$ao_date] ?? date('Y-m-d H:i:s'),
                'delivery_address'=> $ao_addr ? ($row[$ao_addr] ?? '') : '',
                'seller_message'  => $row['seller_message'] ?? '',
                'received_at'     => $ao_rcv ? ($row[$ao_rcv] ?? null) : null,
            ];
        }
    }
    echo json_encode(array_values($ao_rows), JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT);
?>;

let ALL_REVIEWS = <?php echo json_encode(array_values($db_reviews), JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>;

let ALL_DELIVERIES = <?php echo json_encode(array_values($db_deliveries), JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>;

const DAILY = <?php echo json_encode($daily_data); ?>;
const MONTHLY = <?php echo json_encode($monthly_data); ?>;

/* ══════════ INIT ══════════ */
document.getElementById('dd').textContent = new Date().toLocaleDateString('en-US',{weekday:'long',year:'numeric',month:'long',day:'numeric'});
const _yr = new Date().getFullYear();
document.getElementById('dailyYear').textContent = _yr;
document.getElementById('monthlyYear').textContent = _yr;

/* ══════════ CHARTS ══════════ */
const pesoFmt=v=>'₱'+v.toLocaleString('en-PH',{minimumFractionDigits:2,maximumFractionDigits:2});
const pesoTick=v=>v>=1000?'₱'+(v/1000).toFixed(v%1000===0?0:1)+'k':'₱'+v;
const chartTooltip={callbacks:{label:ctx=>' '+pesoFmt(ctx.parsed.y??ctx.parsed)},backgroundColor:'#1e0a35',titleColor:'#d4aaff',bodyColor:'#fff',padding:10,cornerRadius:8,displayColors:false};
new Chart(document.getElementById('dsc'),{type:'bar',data:{labels:DAILY.map(d=>d.date),datasets:[{label:'Daily Sales',data:DAILY.map(d=>d.amount),backgroundColor:'rgba(139,47,201,.7)',borderColor:'#8b2fc9',borderWidth:1,borderRadius:8,borderSkipped:false}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false},tooltip:chartTooltip},scales:{y:{beginAtZero:true,grid:{color:'#f3eafa'},ticks:{color:'#6b7280',font:{family:'Nunito',weight:'700'},callback:pesoTick}},x:{grid:{display:false},ticks:{color:'#6b7280',font:{family:'Nunito',weight:'700'}}}}}});
new Chart(document.getElementById('mrc'),{type:'line',data:{labels:MONTHLY.map(m=>m.month),datasets:[{label:'Revenue',data:MONTHLY.map(m=>m.amount),backgroundColor:'rgba(196,77,255,.12)',borderColor:'#c44dff',borderWidth:2.5,fill:true,tension:.42,pointBackgroundColor:'#8b2fc9',pointHoverBackgroundColor:'#c44dff',pointRadius:4,pointHoverRadius:6}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false},tooltip:chartTooltip},scales:{y:{beginAtZero:true,grid:{color:'#f3eafa'},ticks:{color:'#6b7280',font:{family:'Nunito',weight:'700'},callback:pesoTick}},x:{grid:{display:false},ticks:{color:'#6b7280',font:{family:'Nunito',weight:'700'}}}}}});

/* ══════════ NAV ══════════ */
const PT={dashboard:'Dashboard',users:'Users',products:'Products',addProduct:'Add Product',inventory:'Inventory',orders:'Received',deliveries:'Deliveries',reviews:'Reviews',messages:'Messages'};
function nav(p){
  document.querySelectorAll('.panel').forEach(x=>x.classList.remove('active'));
  document.querySelectorAll('.nav-link').forEach(x=>x.classList.remove('active'));
  document.getElementById('panel-'+p).classList.add('active');
  document.getElementById('bc').textContent=PT[p]||p;
  const lnk=document.querySelector('.nav-link[data-panel="'+p+'"]');
  if(lnk)lnk.classList.add('active');
  if(p==='users')renderUsers();
  if(p==='products')renderProducts();
  if(p==='inventory')renderInventory();
  if(p==='orders')renderOrders();
  if(p==='deliveries')renderDeliveries();
  if(p==='reviews')renderReviews();
  if(p==='messages')renderMessages();
  if(p==='dashboard')renderRecentOrders();
  if(p==='addProduct'){
    const np=document.getElementById('np_preview');
    const nph=document.getElementById('np_preview_placeholder');
    const ns=document.getElementById('np_upload_status');
    if(np){np.src='';np.style.display='none';}
    if(nph)nph.style.display='flex';
    if(ns)ns.innerHTML='';
    const nfi=document.getElementById('np_file_input');
    if(nfi)nfi.value='';
  }
}
document.querySelectorAll('.nav-link').forEach(l=>l.addEventListener('click',function(e){e.preventDefault();nav(this.dataset.panel);}));

/* ══════════ TOAST ══════════ */
function toast(msg,ok=true){const t=document.getElementById('toast');t.textContent=msg;t.style.background=ok?'#22c55e':'#ef4444';t.classList.add('show');setTimeout(()=>t.classList.remove('show'),2800);}

/* ══════════ MODALS ══════════ */
function openM(id){document.getElementById(id).classList.add('open');}
function closeM(id){document.getElementById(id).classList.remove('open');}
document.querySelectorAll('.mo').forEach(m=>m.addEventListener('click',function(e){if(e.target===this)this.classList.remove('open');}));

/* ══════════ GLOBAL SEARCH ══════════ */
function gSearch(q){
  if(!q.trim())return;
  document.querySelectorAll('.panel.active .at tbody tr').forEach(tr=>{tr.style.display=tr.textContent.toLowerCase().includes(q.toLowerCase())?'':'none';});
}

/* ══════════ USERS ══════════ */
function isNew(d){if(!d)return false;const ms=new Date(d).getTime();return!isNaN(ms)&&(Date.now()-ms)<=SEVEN_DAYS;}
function buildUserRow(u,i){
  const init=(u.username||'U').slice(0,2).toUpperCase();
  const vb=u.is_verified==1?'<span class="badge verified">Verified</span>':'<span class="badge unverified">Unverified</span>';
  const newTag=isNew(u.created_at)?'<span style="background:#dcfce7;color:#15803d;font-size:10px;font-weight:800;padding:2px 8px;border-radius:20px;margin-left:4px;">NEW</span>':'';
  const joined=u.created_at?new Date(u.created_at).toLocaleString('en-PH',{year:'numeric',month:'short',day:'numeric',hour:'2-digit',minute:'2-digit'}):'—';
  return`<tr>
    <td>${i+1}</td>
    <td><div style="display:flex;align-items:center;gap:10px;"><div class="av">${init}</div><div><span style="font-weight:800;">${u.username}</span>${newTag}</div></div></td>
    <td style="color:var(--mu);">${u.email}</td>
    <td>${vb}<br><select class="ss" style="margin-top:4px;" onchange="updUserV(${u.id},this.value)"><option value="1" ${u.is_verified==1?'selected':''}>Verified</option><option value="0" ${u.is_verified==0?'selected':''}>Unverified</option></select></td>
    <td style="font-size:12px;color:var(--mu);white-space:nowrap;"><i class="fas fa-clock" style="color:#8b2fc9;margin-right:4px;"></i>${joined}</td>
    <td><button class="btn btn-d btn-sm" onclick="delUser(${u.id},this)"><i class="fas fa-trash"></i> Delete</button></td>
  </tr>`;
}
function buildUserTable(users){
  if(!users.length)return'<p style="text-align:center;color:#9ca3af;padding:24px;">No users here.</p>';
  return`<table class="at"><thead><tr><th>#</th><th>User</th><th>Email</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead><tbody>${users.map((u,i)=>buildUserRow(u,i)).join('')}</tbody></table>`;
}
function renderUsers(){
  const nq=(document.getElementById('nuSearch')?.value||'').toLowerCase();
  const aq=(document.getElementById('auSearch')?.value||'').toLowerCase();
  const vf=document.getElementById('uvf')?.value||'';
  const newU=ALL_USERS.filter(u=>isNew(u.created_at));
  const fNew=newU.filter(u=>!nq||(u.username+u.email).toLowerCase().includes(nq));
  const fAll=ALL_USERS.filter(u=>{const mq=!aq||(u.username+u.email).toLowerCase().includes(aq);const mv=vf===''||String(u.is_verified)===vf;return mq&&mv;});
  document.getElementById('nuWrap').innerHTML=buildUserTable(fNew);
  document.getElementById('auWrap').innerHTML=buildUserTable(fAll);
  document.getElementById('nuCount').textContent=fNew.length;
  document.getElementById('auCount').textContent=fAll.length;
}
function filterUsers(){renderUsers();}
function updUserV(uid,val){
  const u=ALL_USERS.find(x=>x.id==uid);
  if(!u)return;
  const fd=new FormData();
  fd.append('action','verify_user');fd.append('user_id',uid);fd.append('value',val);
  fetch('admin.php',{method:'POST',body:fd})
    .then(r=>r.json())
    .then(d=>{if(d.success){u.is_verified=parseInt(val);toast('✓ User status updated');renderUsers();}else toast('✗ Update failed',false);})
    .catch(()=>toast('✗ Server error',false));
}
function delUser(uid,btn){
  if(!confirm('Delete this user permanently?'))return;
  const fd=new FormData();
  fd.append('action','delete_user');fd.append('user_id',uid);
  fetch('admin.php',{method:'POST',body:fd})
    .then(r=>r.json())
    .then(d=>{
      if(d.success){const i=ALL_USERS.findIndex(u=>u.id==uid);if(i>-1)ALL_USERS.splice(i,1);btn.closest('tr').remove();toast('✓ User deleted');renderUsers();}
      else toast('✗ Delete failed',false);
    }).catch(()=>toast('✗ Server error',false));
}

/* ══════════ PRODUCTS ══════════ */
function renderProducts(){
  const q=(document.getElementById('prSearch')?.value||'').toLowerCase();
  const cat=document.getElementById('prCat')?.value||'';
  const filtered=ALL_PRODUCTS.filter(p=>{
    const mq=!q||(p.title+p.category).toLowerCase().includes(q);
    const mc=!cat||p.category===cat;
    return mq&&mc;
  });
  document.getElementById('prTbody').innerHTML=filtered.length
    ?filtered.map(p=>{
      const imgCell = p.img
        ? `<img src="${p.img}" alt="${p.title}" style="width:48px;height:48px;border-radius:10px;object-fit:cover;border:1.5px solid #e9d8f7;display:block;" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"><div style="display:none;width:48px;height:48px;border-radius:10px;background:linear-gradient(135deg,#f3e8ff,#e0e7ff);align-items:center;justify-content:center;font-size:20px;">${getCatEmoji(p.category)}</div>`
        : `<div style="width:48px;height:48px;border-radius:10px;background:linear-gradient(135deg,#f3e8ff,#e0e7ff);display:flex;align-items:center;justify-content:center;font-size:20px;">${getCatEmoji(p.category)}</div>`;
      return `<tr data-cat="${p.category}"><td>#${p.id}</td><td><div style="display:flex;align-items:center;">${imgCell}</div></td><td style="font-weight:700;">${p.title.substring(0,34)}</td><td>${p.category}</td><td style="color:var(--pr);font-weight:800;">₱${p.price.toLocaleString('en-PH',{minimumFractionDigits:2})}</td><td><span class="badge ${p.stock<=5?'cancelled':'delivered'}">${p.stock}</span></td><td><button class="btn btn-e btn-sm" onclick='openEdit(${JSON.stringify(p)})'><i class="fas fa-pen"></i> Edit</button> <button class="btn btn-d btn-sm" onclick="delProd(${p.id},this)"><i class="fas fa-trash"></i></button></td></tr>`;
    }).join('')
    :`<tr><td colspan="7" style="text-align:center;color:#9ca3af;padding:28px;">No products found.</td></tr>`;
}
function getCatEmoji(cat){const m={'Gadgets':'💻','Fashion - Men':'👔','Fashion - Women':'👗','Health & Beauty':'💄','Home & Living':'🏠','Kitchen':'🍳','Sports':'⚽','Kids & Toys':'🧸','Travel':'✈️','Office':'📁','Automotive':'🚗','Pets':'🐾','Essentials':'📦','Tools':'🔧'};return m[cat]||'📦';}
function filterProducts(){renderProducts();}
function openEdit(p){
  document.getElementById('e_id').value=p.id;
  document.getElementById('e_t').value=p.title||'';
  document.getElementById('e_d').value=p.description||'';
  document.getElementById('e_p').value=p.price||'';
  document.getElementById('e_s').value=p.stock||0;
  document.getElementById('e_i').value=p.img||'';
  const sel=document.getElementById('e_c');
  for(let op of sel.options)if(op.value===p.category){op.selected=true;break;}
  // Show existing image in preview
  const ePrev=document.getElementById('e_preview');
  const ePh=document.getElementById('e_preview_placeholder');
  const eStatus=document.getElementById('e_upload_status');
  if(p.img){
    ePrev.src=p.img;
    ePrev.style.display='block';
    if(ePh) ePh.style.display='none';
    if(eStatus) { eStatus.innerHTML='<i class="fas fa-image"></i> '+p.img.split('/').pop(); eStatus.style.color='#6b7280'; }
  } else {
    ePrev.src=''; ePrev.style.display='none';
    if(ePh) ePh.style.display='flex';
    if(eStatus) eStatus.innerHTML='';
  }
  openM('editModal');
}
function saveEdit(){
  const id=parseInt(document.getElementById('e_id').value);
  const fd=new FormData();
  fd.append('action','edit_product');
  fd.append('id',id);
  fd.append('title',document.getElementById('e_t').value);
  fd.append('description',document.getElementById('e_d').value);
  fd.append('price',document.getElementById('e_p').value);
  fd.append('stock',document.getElementById('e_s').value||0);
  fd.append('img',document.getElementById('e_i').value);
  fd.append('category',document.getElementById('e_c').value);
  fetch('admin.php',{method:'POST',body:fd})
    .then(r=>r.json())
    .then(d=>{
      if(d.success){
        // update local cache
        const p=ALL_PRODUCTS.find(x=>x.id===id);
        if(p){
          p.title=document.getElementById('e_t').value;
          p.description=document.getElementById('e_d').value;
          p.price=parseFloat(document.getElementById('e_p').value);
          p.stock=parseInt(document.getElementById('e_s').value)||0;
          p.img=document.getElementById('e_i').value;
          p.category=document.getElementById('e_c').value;
        }
        closeM('editModal');
        toast('✓ Product updated in database!');
        renderProducts();
        renderInventory();
      } else { toast('✗ Update failed',false); }
    }).catch(()=>toast('✗ Server error',false));
}
function delProd(pid,btn){
  if(!confirm('Delete this product permanently from the database?'))return;
  const fd=new FormData();
  fd.append('action','delete_product');
  fd.append('id',pid);
  fetch('admin.php',{method:'POST',body:fd})
    .then(r=>r.json())
    .then(d=>{
      if(d.success){
        const i=ALL_PRODUCTS.findIndex(p=>p.id==pid);
        if(i>-1)ALL_PRODUCTS.splice(i,1);
        btn.closest('tr').remove();
        toast('✓ Product deleted from database.');
        renderProducts();
        renderInventory();
      } else { toast('✗ Delete failed',false); }
    }).catch(()=>toast('✗ Server error',false));
}
/* ══════════ IMAGE UPLOAD ══════════ */
function handleImgUpload(input, hiddenId, previewImgId, placeholderId, statusId) {
  const file = input.files[0];
  if (!file) return;

  // Show local preview immediately
  const reader = new FileReader();
  reader.onload = e => {
    const img = document.getElementById(previewImgId);
    const ph  = document.getElementById(placeholderId);
    img.src = e.target.result;
    img.style.display = 'block';
    if (ph) ph.style.display = 'none';
  };
  reader.readAsDataURL(file);

  // Upload to server
  const status = document.getElementById(statusId);
  if (status) { status.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading…'; status.style.color='#9333ea'; }

  const fd = new FormData();
  fd.append('action', 'upload_product_img');
  fd.append('img_file', file);

  fetch('admin.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
      if (d.success) {
        document.getElementById(hiddenId).value = d.filename;
        if (status) { status.innerHTML = '<i class="fas fa-check-circle"></i> Uploaded: ' + d.filename.split('/').pop(); status.style.color='#16a34a'; }
      } else {
        if (status) { status.innerHTML = '<i class="fas fa-times-circle"></i> ' + (d.message || 'Upload failed'); status.style.color='#dc2626'; }
      }
    })
    .catch(() => {
      if (status) { status.innerHTML = '<i class="fas fa-times-circle"></i> Server error'; status.style.color='#dc2626'; }
    });
}

function addProd(){
  const t=document.getElementById('np_t').value.trim();
  const p=document.getElementById('np_p').value;
  if(!t||!p){toast('Fill in title and price.',false);return;}
  const fd=new FormData();
  fd.append('action','add_product');
  fd.append('title',t);
  fd.append('price',p);
  fd.append('description',document.getElementById('np_d').value);
  fd.append('category',document.getElementById('np_c').value);
  fd.append('img',document.getElementById('np_i').value);
  fd.append('stock',document.getElementById('np_s').value||100);
  fetch('admin.php',{method:'POST',body:fd})
    .then(r=>r.json())
    .then(d=>{
      if(d.success){
        ALL_PRODUCTS.unshift({
          id:d.id,
          title:t,
          description:document.getElementById('np_d').value,
          price:parseFloat(p),
          category:document.getElementById('np_c').value,
          img:document.getElementById('np_i').value,
          stock:parseInt(document.getElementById('np_s').value)||100,
          rating:4.0,
          review_count:0,
          is_active:1
        });
        ['np_t','np_d','np_p','np_i','np_s'].forEach(id=>document.getElementById(id).value='');
        toast('✓ Product saved to database!');
        nav('products');
      } else { toast('✗ Save failed: '+(d.message||''),false); }
    }).catch(()=>toast('✗ Server error',false));
}

/* ══════════ INVENTORY ══════════ */
function renderInventory(){
  const q=(document.getElementById('invQ')?.value||'').toLowerCase();
  const sf=document.getElementById('invSF')?.value||'';
  const filtered=ALL_PRODUCTS.filter(p=>{
    const mq=!q||p.title.toLowerCase().includes(q);
    const s=p.stock;
    let ms=true;
    if(sf==='ok')ms=s>5;
    if(sf==='low')ms=s>0&&s<=5;
    if(sf==='out')ms=s===0;
    return mq&&ms;
  });
  // update inventory stat cards dynamically
  const allP=ALL_PRODUCTS;
  const invCards=document.querySelectorAll('#panel-inventory .sg .sc-info .val');
  if(invCards.length>=4){
    invCards[0].textContent=allP.length;
    invCards[1].textContent=allP.filter(p=>p.stock>5).length;
    invCards[2].textContent=allP.filter(p=>p.stock>0&&p.stock<=5).length;
    invCards[3].textContent=allP.filter(p=>p.stock===0).length;
  }
  document.getElementById('invTbody').innerHTML=filtered.length
    ?filtered.map(p=>{const s=p.stock;const pct=Math.min(100,(s/100)*100);const col=s===0?'#ef4444':(s<=5?'#f59e0b':'#22c55e');const badge=s===0?'<span class="badge cancelled">Out of Stock</span>':(s<=5?'<span class="badge pending">Low Stock</span>':'<span class="badge delivered">In Stock</span>');return`<tr data-s="${s}"><td style="font-weight:700;">${p.title.substring(0,38)}</td><td>${p.category}</td><td style="color:var(--pr);font-weight:800;">₱${p.price.toLocaleString('en-PH',{minimumFractionDigits:2})}</td><td><div style="display:flex;align-items:center;gap:10px;"><div class="sbg" style="flex:1;height:8px;background:#f3eafa;border-radius:4px;overflow:hidden;"><div class="sbf" style="width:${pct}%;height:100%;background:${col};border-radius:4px;"></div></div><span style="font-weight:800;font-size:13px;color:${col}">${s}</span></div></td><td>${badge}</td><td><button class="btn btn-e btn-sm" onclick="openStock(${p.id},'${p.title.replace(/'/g,"\\'")}',${s})"><i class="fas fa-pen"></i> Edit</button></td></tr>`;}).join('')
    :`<tr><td colspan="6" style="text-align:center;color:#9ca3af;padding:28px;">No products found.</td></tr>`;
}
function filterInv(){renderInventory();}
function openStock(pid,name,cur){
  document.getElementById('smId').value=pid;
  document.getElementById('smName').textContent=name;
  document.getElementById('smQty').value=cur;
  openM('stockModal');
  setTimeout(()=>document.getElementById('smQty').focus(),100);
}
function saveStock(){
  const pid=parseInt(document.getElementById('smId').value);
  const s=parseInt(document.getElementById('smQty').value);
  if(isNaN(s)||s<0){toast('Enter a valid amount.',false);return;}
  const fd=new FormData();
  fd.append('action','update_stock');
  fd.append('id',pid);
  fd.append('stock',s);
  fetch('admin.php',{method:'POST',body:fd})
    .then(r=>r.json())
    .then(d=>{
      if(d.success){
        const p=ALL_PRODUCTS.find(x=>x.id===pid);
        if(p)p.stock=s;
        closeM('stockModal');
        toast('✓ Stock updated in database!');
        renderInventory();
      } else { toast('✗ Stock update failed',false); }
    }).catch(()=>toast('✗ Server error',false));
}

/* ══════════ RECEIVED ORDERS (status = received) ══════════ */
function renderOrders(){
  const q=(document.getElementById('rcvQ')?.value||'').toLowerCase();
  const pf=document.getElementById('rcvPF')?.value||'';
  const received=ALL_ORDERS.filter(o=>o.status==='received');
  const filtered=received.filter(o=>{
    const mq=!q||(o.cname+o.product_title+(o.delivery_address||'')).toLowerCase().includes(q);
    const mp=!pf||o.payment_method.toLowerCase()===pf;
    return mq&&mp;
  });
  // update count badge
  document.getElementById('receivedCount').textContent=received.length;
  // update stat cards
  const totalRev=received.reduce((s,o)=>s+parseFloat(o.total_amount||0),0);
  const uniqProds=new Set(received.map(o=>o.product_id)).size;
  const uniqCusts=new Set(received.map(o=>o.cname)).size;
  const rcvTotal=document.getElementById('rcvTotal');
  const rcvRevenue=document.getElementById('rcvRevenue');
  const rcvProducts=document.getElementById('rcvProducts');
  const rcvCustomers=document.getElementById('rcvCustomers');
  if(rcvTotal) rcvTotal.textContent=received.length;
  if(rcvRevenue) rcvRevenue.textContent='₱'+totalRev.toLocaleString('en-PH',{minimumFractionDigits:2});
  if(rcvProducts) rcvProducts.textContent=uniqProds;
  if(rcvCustomers) rcvCustomers.textContent=uniqCusts;

  document.getElementById('rcvTbody').innerHTML=filtered.length
    ?filtered.map(o=>{
        const rcvDate = o.received_at
          ? new Date(o.received_at).toLocaleDateString('en-PH',{month:'short',day:'numeric',year:'numeric',hour:'2-digit',minute:'2-digit'})
          : new Date(o.order_date).toLocaleDateString('en-PH',{month:'short',day:'numeric',year:'numeric'});
        return `<tr>
          <td style="font-weight:700;">#${o.id}</td>
          <td><div style="display:flex;align-items:center;gap:8px;"><div class="av">${o.cname.slice(0,2).toUpperCase()}</div>${o.cname}</div></td>
          <td>${o.product_title.substring(0,28)}</td>
          <td style="font-weight:700;">${o.quantity}</td>
          <td style="color:var(--pr);font-weight:800;">₱${parseFloat(o.total_amount).toLocaleString('en-PH',{minimumFractionDigits:2})}</td>
          <td><span class="badge delivered">${o.payment_method.toUpperCase()}</span></td>
          <td style="max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:12px;color:var(--mu);">${o.delivery_address||'—'}</td>
          <td style="font-size:12px;">${rcvDate}</td>
        </tr>`;
      }).join('')
    :`<tr><td colspan="8" style="text-align:center;color:#9ca3af;padding:28px;">No received orders yet. Orders marked as received by customers will appear here.</td></tr>`;
}
function filterOrds(){renderOrders();}
function filterRcv(){renderOrders();}
function updOrd(id,st){
  const o=ALL_ORDERS.find(x=>x.id==id);
  if(o){o.status=st;}
  const fd=new FormData();
  fd.append('action','update_order_status');
  fd.append('id',id);
  fd.append('status',st);
  fetch('admin.php',{method:'POST',body:fd})
    .then(r=>r.json())
    .then(d=>{
      if(d.success){toast('✓ Order #'+id+' → '+st);}
      else{toast('✗ Status update failed',false);}
    }).catch(()=>toast('✗ Server error',false));
}

/* ══════════ DELIVERIES ══════════ */
function renderDeliveries(){
  const q=(document.getElementById('delQ')?.value||'').toLowerCase();
  const st=document.getElementById('delSF')?.value||'';
  const filtered=ALL_DELIVERIES.filter(d=>{
    const mq=!q||(d.cname+d.product_title+(d.address||'')).toLowerCase().includes(q);
    const ms=!st||d.status===st;
    return mq&&ms;
  });
  // update stat cards dynamically
  const cards=document.querySelectorAll('#panel-deliveries .sg .sc-info .val');
  if(cards.length>=4){
    cards[0].textContent=ALL_DELIVERIES.length;
    cards[1].textContent=ALL_DELIVERIES.filter(d=>d.status==='pending').length;
    cards[2].textContent=ALL_DELIVERIES.filter(d=>d.status==='shipped').length;
    cards[3].textContent=ALL_DELIVERIES.filter(d=>d.status==='delivered').length;
  }
  const statuses=['pending','processing','shipped','delivered','received','cancelled'];
  document.getElementById('delTbody').innerHTML=filtered.length
    ?filtered.map(d=>`<tr><td>#${d.id}</td><td><div style="display:flex;align-items:center;gap:8px;"><div class="av">${d.cname.slice(0,2).toUpperCase()}</div>${d.cname}</div></td><td>${d.product_title.substring(0,26)}</td><td>${d.quantity}</td><td style="color:var(--pr);font-weight:800;">₱${d.total_amount.toLocaleString('en-PH',{minimumFractionDigits:2})}</td><td>${d.payment_method.toUpperCase()}</td><td style="max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:12px;color:var(--mu);">${d.address||'—'}</td><td><select class="ss" onchange="updDel(${d.id},this.value)">${statuses.map(s=>`<option value="${s}" ${d.status===s?'selected':''}>${s.charAt(0).toUpperCase()+s.slice(1)}</option>`).join('')}</select></td><td style="font-size:12px;">${new Date(d.order_date).toLocaleDateString('en-PH',{month:'short',day:'numeric',year:'numeric'})}</td></tr>`).join('')
    :`<tr><td colspan="9" style="text-align:center;color:#9ca3af;padding:28px;">No deliveries found.</td></tr>`;
}
function filterDels(){renderDeliveries();}
function updDel(id,st){
  const d=ALL_DELIVERIES.find(x=>x.id==id);
  if(d){d.status=st;}
  renderDeliveries();
  const fd=new FormData();
  fd.append('action','update_delivery_status');
  fd.append('id',id);
  fd.append('status',st);
  fetch('admin.php',{method:'POST',body:fd})
    .then(r=>r.json())
    .then(res=>{
      if(res.success){toast('✓ Delivery #'+id+' → '+st);}
      else{toast('✗ Status update failed',false);}
    }).catch(()=>toast('✗ Server error',false));
}

/* ══════════ REVIEWS ══════════ */
function renderReviews(){
  const q=(document.getElementById('rvQ')?.value||'').toLowerCase();
  const rf=document.getElementById('rvRF')?.value||'';
  const filtered=ALL_REVIEWS.filter(rv=>{
    const mq=!q||(rv.username+rv.product_title+rv.comment).toLowerCase().includes(q);
    let mr=true;
    if(rf==='5')mr=rv.rating===5;
    if(rf==='4')mr=rv.rating>=4;
    if(rf==='3')mr=rv.rating>=3;
    if(rf==='1')mr=rv.rating<3;
    return mq&&mr;
  });
  document.getElementById('rvTbody').innerHTML=filtered.length
    ?filtered.map(rv=>`<tr data-r="${rv.rating}"><td>${rv.id}</td><td><div style="display:flex;align-items:center;gap:8px;"><div class="av">${rv.username.slice(0,2).toUpperCase()}</div>${rv.username}</div></td><td>${rv.product_title.substring(0,28)}</td><td><span class="stars">${'★'.repeat(rv.rating)}${'☆'.repeat(5-rv.rating)}</span></td><td style="max-width:240px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${rv.comment}</td><td style="font-size:12px;">${new Date(rv.review_date).toLocaleDateString('en-PH',{month:'short',day:'numeric',year:'numeric'})}</td></tr>`).join('')
    :`<tr><td colspan="6" style="text-align:center;color:#9ca3af;padding:28px;">No reviews found.</td></tr>`;
}
function filterRvs(){renderReviews();}

/* ══════════ MESSAGES ══════════ */
function renderMessages(){
  const q=(document.getElementById('msgQ')?.value||'').toLowerCase();
  const msgs=ALL_ORDERS.filter(o=>o.seller_message&&o.seller_message.trim());
  const filtered=msgs.filter(o=>!q||(o.cname+o.product_title+o.seller_message).toLowerCase().includes(q));
  document.getElementById('msgTbody').innerHTML=filtered.length
    ?filtered.map(o=>`<tr><td>#${o.id}</td><td>${o.cname}</td><td>${o.product_title.substring(0,28)}</td><td style="max-width:280px;">${o.seller_message}</td><td><span class="badge ${o.status}">${o.status.charAt(0).toUpperCase()+o.status.slice(1)}</span></td><td style="font-size:12px;">${new Date(o.order_date).toLocaleDateString('en-PH',{month:'short',day:'numeric',year:'numeric'})}</td></tr>`).join('')
    :`<tr><td colspan="6" style="text-align:center;color:#9ca3af;padding:28px;">No messages from customers yet.</td></tr>`;
}
function filterMsgs(){renderMessages();}

/* ══════════ RECENTLY RECEIVED ORDERS ON DASHBOARD ══════════ */
function renderRecentOrders(){
  const received=ALL_ORDERS.filter(o=>o.status==='received').slice(0,8);
  document.getElementById('recentOrdersTbody').innerHTML=received.length
    ?received.map(o=>{
        const rcvDate = o.received_at
          ? new Date(o.received_at).toLocaleDateString('en-PH',{month:'short',day:'numeric',year:'numeric'})
          : new Date(o.order_date).toLocaleDateString('en-PH',{month:'short',day:'numeric',year:'numeric'});
        return `<tr>
          <td style="font-weight:700;">#${o.id}</td>
          <td>${o.cname}</td>
          <td>${o.product_title.substring(0,28)}</td>
          <td style="font-weight:700;">${o.quantity}</td>
          <td style="color:var(--pr);font-weight:800;">₱${parseFloat(o.total_amount).toLocaleString('en-PH',{minimumFractionDigits:2})}</td>
          <td><span class="badge delivered">${o.payment_method.toUpperCase()}</span></td>
          <td style="font-size:12px;">${rcvDate}</td>
        </tr>`;
      }).join('')
    :`<tr><td colspan="7" style="text-align:center;color:#9ca3af;padding:20px;">No received orders yet.</td></tr>`;
}

/* ══════════ BOOT ══════════ */
renderUsers();
renderProducts();
renderInventory();
renderOrders();
renderDeliveries();
renderReviews();
renderMessages();
renderRecentOrders();
</script>
</body>
</html>