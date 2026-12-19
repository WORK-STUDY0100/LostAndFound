<?php
require_once __DIR__ . "/php/functions.php";
requireAdmin();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifyCsrf();
    $action = $_POST["action"] ?? "";
    $targetId = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if ($targetId && $action === "delete_item") {
        $stmt = $pdo->prepare("SELECT image_path FROM items WHERE id = ?");
        $stmt->execute([$targetId]);
        $img = $stmt->fetchColumn();
        $pdo->prepare("DELETE FROM items WHERE id = ?")->execute([$targetId]);
        if ($img && is_file(__DIR__ . "/" . $img)) unlink(__DIR__ . "/" . $img);
        setFlash("success", "Item removed by admin.");
    } elseif ($targetId && $action === "resolve_report") {
        $pdo->prepare("UPDATE reports SET status = 'resolved' WHERE id = ?")->execute([$targetId]);
        setFlash("success", "Report marked as resolved.");
    } elseif ($targetId && $action === "delete_user" && $targetId !== (int)$_SESSION["user_id"]) {
        $stmt = $pdo->prepare("SELECT image_path FROM items WHERE user_id = ? AND image_path IS NOT NULL");
        $stmt->execute([$targetId]);
        $files = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $stmt = $pdo->prepare("SELECT avatar FROM users WHERE id = ?");
        $stmt->execute([$targetId]);
        $avatar = $stmt->fetchColumn();
        if ($avatar && str_starts_with($avatar, "images/avatars/")) {
            $files[] = $avatar;
        }
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$targetId]);
        foreach ($files as $file) {
            if (is_file(__DIR__ . "/" . $file)) {
                @unlink(__DIR__ . "/" . $file);
            }
        }
        setFlash("success", "User account deleted.");
    }
    header("Location: admin.php");
    exit;
}

$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$lostCount = $pdo->query("SELECT COUNT(*) FROM items WHERE item_type = 'lost' AND status = 'active'")->fetchColumn();
$foundCount = $pdo->query("SELECT COUNT(*) FROM items WHERE item_type = 'found' AND status = 'active'")->fetchColumn();
$returnedCount = $pdo->query("SELECT COUNT(*) FROM items WHERE status = 'returned'")->fetchColumn();

$allItems = $pdo->query("SELECT items.*, users.name AS poster FROM items JOIN users ON users.id = items.user_id ORDER BY items.created_at DESC")->fetchAll();
$allReports = $pdo->query("SELECT reports.*, items.title AS item_title, users.name AS reporter FROM reports JOIN items ON items.id = reports.item_id JOIN users ON users.id = reports.reporter_id ORDER BY reports.created_at DESC")->fetchAll();
$allUsers = $pdo->query("SELECT id, name, email, role FROM users ORDER BY id DESC")->fetchAll();

$pageTitle = "Admin Dashboard";
$pageStyles = ["stats"];
require __DIR__ . "/php/header.php";
?>
<section class="page-heading">
    <p class="eyebrow">CONTROL PANEL</p>
    <h1>Admin Dashboard</h1>
</section>

<div class="stats-grid">
    <div class="stat-card">
        <h3><?= (int)$totalUsers ?></h3>
        <p>Total Users</p>
    </div>
    <div class="stat-card stat-card--lost">
        <h3><?= (int)$lostCount ?></h3>
        <p>Active Lost</p>
    </div>
    <div class="stat-card stat-card--found">
        <h3><?= (int)$foundCount ?></h3>
        <p>Active Found</p>
    </div>
    <div class="stat-card stat-card--rate">
        <h3><?= (int)$returnedCount ?></h3>
        <p>Returned Items</p>
    </div>
</div>

<div class="section-title">
    <h2>Abuse Reports (<?= count($allReports) ?>)</h2>
</div>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Reported By</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($allReports as $r): ?>
                <tr>
                    <td><a href="details.php?id=<?= (int)$r["item_id"] ?>"><?= clean($r["item_title"]) ?></a></td>
                    <td><?= clean($r["reporter"]) ?></td>
                    <td><?= clean($r["reason"]) ?></td>
                    <td><?= clean(ucfirst($r["status"])) ?></td>
                    <td><div class="actions">
                        <?php if ($r["status"] === "pending"): ?>
                            <form method="POST"><input type="hidden" name="csrf_token" value="<?= clean(csrfToken()) ?>"><input type="hidden" name="id" value="<?= (int)$r["id"] ?>"><input type="hidden" name="action" value="resolve_report"><button class="mini" type="submit">Resolve</button></form>
                        <?php endif; ?>
                    </div></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="section-title">
    <h2>All Items (<?= count($allItems) ?>)</h2>
</div>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Type</th>
                <th>Posted By</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($allItems as $it): ?>
                <tr>
                    <td><a href="details.php?id=<?= (int)$it["id"] ?>"><?= clean($it["title"]) ?></a></td>
                    <td><?= clean(ucfirst($it["item_type"])) ?></td>
                    <td><?= clean($it["poster"]) ?></td>
                    <td><?= clean(ucfirst($it["status"])) ?></td>
                    <td><div class="actions">
                        <form method="POST" data-confirm="Delete this item?"><input type="hidden" name="csrf_token" value="<?= clean(csrfToken()) ?>"><input type="hidden" name="id" value="<?= (int)$it["id"] ?>"><input type="hidden" name="action" value="delete_item"><button class="mini delete" type="submit">Delete</button></form>
                    </div></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="section-title">
    <h2>Registered Users (<?= count($allUsers) ?>)</h2>
</div>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Gmail</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($allUsers as $u): ?>
                <tr>
                    <td><?= (int)$u["id"] ?></td>
                    <td><?= clean($u["name"]) ?></td>
                    <td><?= clean($u["email"]) ?></td>
                    <td><?= clean($u["role"]) ?></td>
                    <td><div class="actions">
                        <?php if ((int)$u["id"] !== (int)$_SESSION["user_id"]): ?>
                            <form method="POST" data-confirm="Ban and delete this user?"><input type="hidden" name="csrf_token" value="<?= clean(csrfToken()) ?>"><input type="hidden" name="id" value="<?= (int)$u["id"] ?>"><input type="hidden" name="action" value="delete_user"><button class="mini delete" type="submit">Delete User</button></form>
                        <?php endif; ?>
                    </div></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . "/php/footer.php"; ?>