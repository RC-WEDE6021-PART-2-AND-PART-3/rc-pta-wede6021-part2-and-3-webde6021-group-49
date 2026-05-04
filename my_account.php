<?php
session_start();
require_once 'db_connect.php';

function escape_text($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: $url");
    exit;
}

$isLoggedIn = isset($_SESSION['user']);
$userEmail = $isLoggedIn ? $_SESSION['user'] : null;
$userName = null;
$isAdmin = false;
$userId = null;
$userProducts = [];
$allProducts = [];
$allUsers = [];
$activeTab = 'myProducts';
$editProductId = null;
$editUserId = null;

if (isset($_GET['tab']) && in_array($_GET['tab'], ['myProducts', 'allProducts', 'allUsers'], true)) {
    $activeTab = $_GET['tab'];
}

if ($isLoggedIn) {
    $stmt = mysqli_prepare($conn, 'SELECT id, username, admin FROM users WHERE email = ?');
    mysqli_stmt_bind_param($stmt, 's', $userEmail);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($user) {
        $userId = $user['id'];
        $userName = $user['username'];
        $isAdmin = !empty($user['admin']);
    } else {
        unset($_SESSION['user']);
        redirect('Loginpage.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$isLoggedIn) {
        redirect('Loginpage.php');
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'logout') {
        session_unset();
        session_destroy();
        redirect('Loginpage.php');
    }

    if (in_array($action, ['add_user', 'update_user', 'delete_user'], true) && !$isAdmin) {
        redirect('my_account.php');
    }

    if ($action === 'add_product') {
        $name = trim($_POST['name'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $category = trim($_POST['category'] ?? '');
        $size = trim($_POST['size'] ?? '');
        $condition = trim($_POST['condition'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($name !== '' && $price > 0) {
            $stmt = mysqli_prepare($conn, "INSERT INTO products (user_id, name, price, category, size, `condition`, description, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, NULL)");
            mysqli_stmt_bind_param($stmt, 'isdssss', $userId, $name, $price, $category, $size, $condition, $description);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

        redirect('my_account.php?tab=allProducts');
    }

    if ($action === 'update_product') {
        $productId = intval($_POST['product_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $category = trim($_POST['category'] ?? '');
        $size = trim($_POST['size'] ?? '');
        $condition = trim($_POST['condition'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($productId > 0 && $name !== '' && $price > 0) {
            $ownerStmt = mysqli_prepare($conn, 'SELECT user_id FROM products WHERE id = ?');
            mysqli_stmt_bind_param($ownerStmt, 'i', $productId);
            mysqli_stmt_execute($ownerStmt);
            $ownerResult = mysqli_stmt_get_result($ownerStmt);
            $ownerRow = mysqli_fetch_assoc($ownerResult);
            mysqli_stmt_close($ownerStmt);

            if ($ownerRow && ($isAdmin || $ownerRow['user_id'] === $userId)) {
                $stmt = mysqli_prepare($conn, "UPDATE products SET name = ?, price = ?, category = ?, size = ?, `condition` = ?, description = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, 'sdssssi', $name, $price, $category, $size, $condition, $description, $productId);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }

        redirect('my_account.php?tab=allProducts');
    }

    if ($action === 'delete_product') {
        $productId = intval($_POST['product_id'] ?? 0);
        if ($productId > 0) {
            $ownerStmt = mysqli_prepare($conn, 'SELECT user_id FROM products WHERE id = ?');
            mysqli_stmt_bind_param($ownerStmt, 'i', $productId);
            mysqli_stmt_execute($ownerStmt);
            $ownerResult = mysqli_stmt_get_result($ownerStmt);
            $ownerRow = mysqli_fetch_assoc($ownerResult);
            mysqli_stmt_close($ownerStmt);

            if ($ownerRow && ($isAdmin || $ownerRow['user_id'] === $userId)) {
                $stmt = mysqli_prepare($conn, 'DELETE FROM products WHERE id = ?');
                mysqli_stmt_bind_param($stmt, 'i', $productId);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }
        redirect('my_account.php?tab=allProducts');
    }

    if ($action === 'add_user') {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass = trim($_POST['password'] ?? '');
        // Checkbox returns 'on' when checked, otherwise not set
        $adminFlag = isset($_POST['is_admin']) ? 1 : 0;

        if ($username !== '' && $email !== '' && $pass !== '') {
            $stmt = mysqli_prepare($conn, 'INSERT INTO users (username, email, pass, admin) VALUES (?, ?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'sssi', $username, $email, $pass, $adminFlag);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
        redirect('my_account.php?tab=allUsers');
    }

    if ($action === 'update_user') {
        $targetUserId = intval($_POST['user_id'] ?? 0);
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $newAdminFlag = isset($_POST['is_admin']) ? 1 : 0;

        if ($targetUserId > 0 && $username !== '' && $email !== '') {
            // Safety: prevent admin from removing their own admin privileges
            $keepOwnAdmin = false;
            if ($targetUserId === $userId && $newAdminFlag === 0) {
                $keepOwnAdmin = true;
            }

            // Fetch current admin status if needed
            $currentAdmin = null;
            if ($keepOwnAdmin) {
                $checkStmt = mysqli_prepare($conn, 'SELECT admin FROM users WHERE id = ?');
                mysqli_stmt_bind_param($checkStmt, 'i', $targetUserId);
                mysqli_stmt_execute($checkStmt);
                $checkResult = mysqli_stmt_get_result($checkStmt);
                $userData = mysqli_fetch_assoc($checkResult);
                mysqli_stmt_close($checkStmt);
                $currentAdmin = $userData ? (int)$userData['admin'] : 0;
            }

            $finalAdminFlag = $keepOwnAdmin ? $currentAdmin : $newAdminFlag;

            // Build dynamic update query based on password and admin
            if ($password === '') {
                // No password change, but may include admin update
                if ($finalAdminFlag !== null) {
                    $stmt = mysqli_prepare($conn, 'UPDATE users SET username = ?, email = ?, admin = ? WHERE id = ?');
                    mysqli_stmt_bind_param($stmt, 'ssii', $username, $email, $finalAdminFlag, $targetUserId);
                } else {
                    $stmt = mysqli_prepare($conn, 'UPDATE users SET username = ?, email = ? WHERE id = ?');
                    mysqli_stmt_bind_param($stmt, 'ssi', $username, $email, $targetUserId);
                }
            } else {
                // Password update, possibly with admin
                if ($finalAdminFlag !== null) {
                    $stmt = mysqli_prepare($conn, 'UPDATE users SET username = ?, email = ?, pass = ?, admin = ? WHERE id = ?');
                    mysqli_stmt_bind_param($stmt, 'sssii', $username, $email, $password, $finalAdminFlag, $targetUserId);
                } else {
                    $stmt = mysqli_prepare($conn, 'UPDATE users SET username = ?, email = ?, pass = ? WHERE id = ?');
                    mysqli_stmt_bind_param($stmt, 'sssi', $username, $email, $password, $targetUserId);
                }
            }
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
        redirect('my_account.php?tab=allUsers');
    }

    if ($action === 'delete_user') {
        $targetUserId = intval($_POST['user_id'] ?? 0);
        if ($targetUserId > 0 && $targetUserId !== $userId) {
            $stmt = mysqli_prepare($conn, 'DELETE FROM users WHERE id = ?');
            mysqli_stmt_bind_param($stmt, 'i', $targetUserId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
        redirect('my_account.php?tab=allUsers');
    }
}

if ($isLoggedIn) {
    $stmt = mysqli_prepare($conn, 'SELECT id, username, admin FROM users WHERE email = ?');
    mysqli_stmt_bind_param($stmt, 's', $userEmail);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($user) {
        $userId = $user['id'];
        $userName = $user['username'];
        $isAdmin = !empty($user['admin']);

        $stmt = mysqli_prepare($conn, 'SELECT * FROM products WHERE user_id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $userId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($result)) {
            $userProducts[] = $row;
        }
        mysqli_stmt_close($stmt);

        if ($isAdmin) {
            $result = mysqli_query($conn, 'SELECT * FROM products');
            while ($row = mysqli_fetch_assoc($result)) {
                $allProducts[] = $row;
            }

            $result = mysqli_query($conn, 'SELECT id, username, email, admin FROM users');
            while ($row = mysqli_fetch_assoc($result)) {
                $allUsers[] = $row;
            }
        }
    } else {
        unset($_SESSION['user']);
        redirect('Loginpage.php');
    }
}

if (isset($_GET['edit_product'])) {
    $editProductId = intval($_GET['edit_product']);
}

if (isset($_GET['edit_user'])) {
    $editUserId = intval($_GET['edit_user']);
}

if (!$isAdmin && in_array($activeTab, ['allProducts', 'allUsers'], true)) {
    $activeTab = 'myProducts';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Pasttimes · My Account</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Inter', sans-serif; background-color: #FCF9F4; color: #2E241F; line-height: 1.5; }
    h1, h2, h3, .logo { font-family: 'Space Grotesk', monospace; font-weight: 500; letter-spacing: -0.02em; }
    .container { max-width: 1280px; margin: 0 auto; padding: 0 24px; }
    .site-header { background: #FFFFFF; border-bottom: 1px solid #EAE2D7; position: sticky; top: 0; z-index: 100; background: rgba(255,255,255,0.96); backdrop-filter: blur(2px); }
    .header-row { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px; padding: 16px 0; }
    .logo { font-size: 1.8rem; font-weight: 600; color: #5F4B3A; }
    .logo span { font-size: 0.7rem; font-weight: 400; color: #AB8E6C; display: block; }
    .nav-links { display: flex; gap: 24px; align-items: center; }
    .nav-link { text-decoration: none; color: #5F4B3A; font-weight: 500; }
    .btn-primary { background-color: #D67E3A; border: none; padding: 10px 24px; border-radius: 40px; font-weight: 600; color: white; cursor: pointer; font-size: 0.9rem; transition: 0.2s; }
    .btn-secondary { background: #F2EBE2; border: none; padding: 8px 20px; border-radius: 40px; cursor: pointer; color: #5F4B3A; }
    .dashboard-tabs { display: flex; gap: 12px; margin: 32px 0 24px; border-bottom: 1px solid #EFE6DD; padding-bottom: 12px; }
    .tab-btn { background: none; border: none; padding: 8px 28px; font-size: 1rem; font-weight: 500; cursor: pointer; border-radius: 40px; transition: 0.2s; }
    .tab-btn.active { background: #5F4B3A; color: white; }
    table { width: 100%; border-collapse: collapse; margin-top: 16px; }
    th, td { border: 1px solid #E8DED4; padding: 12px 10px; text-align: left; }
    th { background: #F6EFE7; }
    .admin-form { background: white; border: 1px solid #E8DED4; border-radius: 24px; padding: 20px; margin-bottom: 24px; }
    .admin-form label { display: block; margin-bottom: 6px; font-weight: 600; }
    .admin-form input, .admin-form select, .admin-form textarea { width: 100%; padding: 10px 12px; border: 1px solid #DCD1C5; border-radius: 16px; margin-bottom: 14px; }
    .form-row { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
    .checkbox-row { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
    .checkbox-row label { margin-bottom: 0; }
    .table-actions { display: flex; gap: 8px; flex-wrap: wrap; }
    .message-box { margin: 16px 0; padding: 16px; border-radius: 20px; background: #EFF5EA; color: #3B4D37; }
    footer { margin-top: 48px; text-align: center; padding: 24px; color: #9B8B7A; border-top: 1px solid #EADFD4; }
    @media (max-width: 900px) { .form-row { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
<div class="site-header">
  <div class="container header-row">
    <div class="logo">PASTTIMES<span>secondhand · timeless</span></div>
    <div class="nav-links">
      <a href="dashboard.php" class="nav-link">🏠 Shop</a>
      <a href="my_account.php" class="nav-link" style="font-weight:600;">👤 My Account</a>
      <form method="post" style="display:inline; margin:0;">
        <input type="hidden" name="action" value="logout">
        <button href="Loginpage.php" type="submit" class="btn-secondary" style="margin-left:8px;">Log Out</button>
      </form>
    </div>
  </div>
</div>

<div class="container">
<?php if (!$isLoggedIn): ?>
  <div style="text-align: center; padding: 50px;">
    <h2>Please log in to access your account.</h2>
    <a href="Loginpage.php" class="btn-primary">Log In</a>
  </div>
<?php else: ?>
  <h2>Welcome, <?php echo escape_text($userName ?? $userEmail); ?>!</h2>
  <?php if ($isAdmin): ?>
    <div class="message-box">Admin access granted. You can manage users and products.</div>
  <?php endif; ?>
  <div class="dashboard-tabs">
    <button type="button" class="tab-btn<?php echo $activeTab === 'myProducts' ? ' active' : ''; ?>" data-tab="myProducts">📦 My Products</button>
    <?php if ($isAdmin): ?>
      <button type="button" class="tab-btn<?php echo $activeTab === 'allProducts' ? ' active' : ''; ?>" data-tab="allProducts">🛍️ All Products</button>
      <button type="button" class="tab-btn<?php echo $activeTab === 'allUsers' ? ' active' : ''; ?>" data-tab="allUsers">👥 All Users</button>
    <?php endif; ?>
  </div>

  <div id="myProductsTab" style="<?php echo $activeTab !== 'myProducts' ? 'display:none;' : ''; ?>">
    <h3>Your Products</h3>
    <table>
      <tr><th>ID</th><th>Name</th><th>Price</th><th>Category</th><th>Size</th><th>Condition</th><th>Description</th><th>Edit</th><th>Delete</th></tr>
      <?php foreach ($userProducts as $p): ?>
        <tr>
          <td><?php echo $p['id']; ?></td>
          <td><?php echo escape_text($p['name']); ?></td>
          <td><?php echo $p['price']; ?></td>
          <td><?php echo escape_text($p['category']); ?></td>
          <td><?php echo escape_text($p['size']); ?></td>
          <td><?php echo escape_text($p['condition']); ?></td>
          <td><?php echo escape_text($p['description']); ?></td>
          <td><a class="btn-secondary" href="?tab=allProducts&edit_product=<?php echo $p['id']; ?>">Edit</a></td>
          <td>
            <form method="post" style="margin:0;">
              <input type="hidden" name="action" value="delete_product">
              <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
              <button type="submit" class="btn-secondary" onclick="return confirm('Delete this product?')">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <?php if ($isAdmin): ?>
    <div id="allProductsTab" style="<?php echo $activeTab !== 'allProducts' ? 'display:none;' : ''; ?>">
      <h3>All Products</h3>
    <div class="admin-form">
      <h4>Add new product</h4>
      <form method="post">
        <input type="hidden" name="action" value="add_product">
        <div class="form-row">
          <div>
            <label>Name</label>
            <input type="text" name="name" required>
          </div>
          <div>
            <label>Price</label>
            <input type="number" name="price" step="0.01" required>
          </div>
          <div>
            <label>Category</label>
            <input type="text" name="category">
          </div>
        </div>
        <div class="form-row">
          <div>
            <label>Size</label>
            <input type="text" name="size">
          </div>
          <div>
            <label>Condition</label>
            <select name="condition">
              <option value="Excellent">Excellent</option>
              <option value="Very Good">Very Good</option>
              <option value="Good">Good</option>
            </select>
          </div>
          <div>
            <label>&nbsp;</label>
            <button type="submit" class="btn-primary">Add product</button>
          </div>
        </div>
        <label>Description</label>
        <textarea name="description" rows="3"></textarea>
      </form>
    </div>

    <?php if ($editProductId):
      $editProduct = null;
      foreach ($allProducts as $product) {
          if ($product['id'] === $editProductId) {
              $editProduct = $product;
              break;
          }
      }
      if ($editProduct): ?>
        <div class="admin-form">
          <h4>Edit product #<?php echo $editProduct['id']; ?></h4>
          <form method="post">
            <input type="hidden" name="action" value="update_product">
            <input type="hidden" name="product_id" value="<?php echo $editProduct['id']; ?>">
            <div class="form-row">
              <div>
                <label>Name</label>
                <input type="text" name="name" value="<?php echo escape_text($editProduct['name']); ?>" required>
              </div>
              <div>
                <label>Price</label>
                <input type="number" name="price" step="0.01" value="<?php echo $editProduct['price']; ?>" required>
              </div>
              <div>
                <label>Category</label>
                <input type="text" name="category" value="<?php echo escape_text($editProduct['category']); ?>">
              </div>
            </div>
            <div class="form-row">
              <div>
                <label>Size</label>
                <input type="text" name="size" value="<?php echo escape_text($editProduct['size']); ?>">
              </div>
              <div>
                <label>Condition</label>
                <select name="condition">
                  <option value="Excellent"<?php echo $editProduct['condition'] === 'Excellent' ? ' selected' : ''; ?>>Excellent</option>
                  <option value="Very Good"<?php echo $editProduct['condition'] === 'Very Good' ? ' selected' : ''; ?>>Very Good</option>
                  <option value="Good"<?php echo $editProduct['condition'] === 'Good' ? ' selected' : ''; ?>>Good</option>
                </select>
              </div>
              <div>
                <label>&nbsp;</label>
                <button type="submit" class="btn-primary">Save changes</button>
              </div>
            </div>
            <label>Description</label>
            <textarea name="description" rows="3"><?php echo escape_text($editProduct['description']); ?></textarea>
          </form>
        </div>
      <?php endif; endif; ?>

    <table>
      <tr><th>ID</th><th>Name</th><th>Price</th><th>Category</th><th>User ID</th><th>Actions</th></tr>
      <?php foreach ($allProducts as $p): ?>
        <tr>
          <td><?php echo $p['id']; ?></td>
          <td><?php echo escape_text($p['name']); ?></td>
          <td><?php echo $p['price']; ?></td>
          <td><?php echo escape_text($p['category']); ?></td>
          <td><?php echo $p['user_id']; ?></td>
          <td class="table-actions">
            <a class="btn-secondary" href="?tab=allProducts&edit_product=<?php echo $p['id']; ?>">Edit</a>
            <form method="post" style="margin:0; display:inline-block;">
              <input type="hidden" name="action" value="delete_product">
              <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
              <button type="submit" class="btn-secondary" onclick="return confirm('Delete this product?')">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
  <?php endif; ?>

  <?php if ($isAdmin): ?>
  <div id="allUsersTab" style="<?php echo $activeTab !== 'allUsers' ? 'display:none;' : ''; ?>">
    <h3>All Users</h3>
    <div class="admin-form">
      <h4>Add new user</h4>
      <form method="post">
        <input type="hidden" name="action" value="add_user">
        <div class="form-row">
          <div>
            <label>Username</label>
            <input type="text" name="username" required>
          </div>
          <div>
            <label>Email</label>
            <input type="email" name="email" required>
          </div>
          <div>
            <label>Password</label>
            <input type="password" name="password" required>
          </div>
        </div>
        <div class="checkbox-row">
          <input type="checkbox" name="is_admin" id="add_admin">
          <label for="add_admin">Grant admin privileges</label>
        </div>
        <button type="submit" class="btn-primary">Create user</button>
      </form>
    </div>

    <?php if ($editUserId):
      $editUser = null;
      foreach ($allUsers as $userRow) {
          if ($userRow['id'] === $editUserId) {
              $editUser = $userRow;
              break;
          }
      }
      if ($editUser): ?>
        <div class="admin-form">
          <h4>Edit user #<?php echo $editUser['id']; ?></h4>
          <form method="post">
            <input type="hidden" name="action" value="update_user">
            <input type="hidden" name="user_id" value="<?php echo $editUser['id']; ?>">
            <div class="form-row">
              <div>
                <label>Username</label>
                <input type="text" name="username" value="<?php echo escape_text($editUser['username']); ?>" required>
              </div>
              <div>
                <label>Email</label>
                <input type="email" name="email" value="<?php echo escape_text($editUser['email']); ?>" required>
              </div>
              <div>
                <label>Password (leave blank to keep current)</label>
                <input type="password" name="password">
              </div>
            </div>
            <div class="checkbox-row">
              <input type="checkbox" name="is_admin" id="edit_admin" <?php echo !empty($editUser['admin']) ? 'checked' : ''; ?>>
              <label for="edit_admin">Admin privileges</label>
            </div>
            <button type="submit" class="btn-primary">Save user</button>
          </form>
        </div>
      <?php endif; endif; ?>

    <table>
      <tr><th>ID</th><th>Username</th><th>Email</th><th>Admin</th><th>Actions</th></tr>
      <?php foreach ($allUsers as $u): ?>
        <tr>
          <td><?php echo $u['id']; ?></td>
          <td><?php echo escape_text($u['username']); ?></td>
          <td><?php echo escape_text($u['email']); ?></td>
          <td><?php echo !empty($u['admin']) ? 'Yes' : 'No'; ?></td>
          <td class="table-actions">
            <a class="btn-secondary" href="?tab=allUsers&edit_user=<?php echo $u['id']; ?>">Edit</a>
            <?php if ($u['id'] !== $userId): ?>
              <form method="post" style="margin:0; display:inline-block;">
                <input type="hidden" name="action" value="delete_user">
                <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                <button type="submit" class="btn-secondary" onclick="return confirm('Delete this user?')">Delete</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
<?php endif; endif; ?>
</div>

<footer>
  <p>♻️ Pasttimes — manage your circular fashion journey</p>
</footer>

<script>
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('[id$="Tab"]').forEach(tab => tab.style.display = 'none');
      document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const tabId = btn.dataset.tab + 'Tab';
      document.getElementById(tabId).style.display = 'block';
      history.replaceState(null, '', '?tab=' + btn.dataset.tab);
    });
  });
</script>
</body>
</html>
