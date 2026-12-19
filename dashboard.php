<?php
require_once __DIR__ . "/php/functions.php";

// 1. General statistics
$totalUsers    = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalItems    = (int)$pdo->query("SELECT COUNT(*) FROM items")->fetchColumn();
$lostCount     = (int)$pdo->query("SELECT COUNT(*) FROM items WHERE item_type = 'lost' AND status = 'active'")->fetchColumn();
$foundCount    = (int)$pdo->query("SELECT COUNT(*) FROM items WHERE item_type = 'found' AND status = 'active'")->fetchColumn();
$returnedCount = (int)$pdo->query("SELECT COUNT(*) FROM items WHERE status = 'returned'")->fetchColumn();
$recoveryRate  = $totalItems > 0 ? round(($returnedCount / $totalItems) * 100) : 0;

// 2. Category breakdown
$catStmt = $pdo->query("SELECT category, COUNT(*) AS cnt FROM items GROUP BY category ORDER BY cnt DESC");
$catLabels = [];
$catCounts = [];
foreach ($catStmt->fetchAll() as $row) {
    $catLabels[] = $row["category"];
    $catCounts[] = (int)$row["cnt"];
}

// 3. Latest 5 reports
$recentItems = $pdo->query("SELECT id, title, category, item_type, status, location, created_at FROM items ORDER BY created_at DESC LIMIT 5")->fetchAll();

$pageTitle = "Campus Analytics Dashboard";
$pageStyles = ["stats"];
require __DIR__ . "/php/header.php";
?>

<section class="page-heading">
    <p class="eyebrow">LIVE ANALYTICS</p>
    <h1>Campus Lost & Found Dashboard</h1>
    <p>Real-time statistics of reported items, recovery rate, and category breakdown across the campus.</p>
</section>

<!-- Key metric cards -->
<div class="stats-grid stats-grid--auto">
    <div class="stat-card">
        <span>TOTAL REPORTS</span>
        <h2><?= $totalItems ?></h2>
    </div>
    <div class="stat-card stat-card--lost">
        <span>ACTIVE LOST</span>
        <h2><?= $lostCount ?></h2>
    </div>
    <div class="stat-card stat-card--found">
        <span>ACTIVE FOUND</span>
        <h2><?= $foundCount ?></h2>
    </div>
    <div class="stat-card stat-card--rate">
        <span>RECOVERY RATE</span>
        <h2><?= $recoveryRate ?>%</h2>
        <small><?= $returnedCount ?> returned · <?= $totalUsers ?> students</small>
    </div>
</div>

<!-- Interactive charts -->
<div class="chart-grid">
    <div class="chart-card">
        <h3>Reports by Category</h3>
        <div class="chart-box">
            <canvas id="categoryChart"></canvas>
        </div>
    </div>
    <div class="chart-card">
        <h3>Lost vs Found & Status</h3>
        <div class="chart-box">
            <canvas id="statusChart"></canvas>
        </div>
    </div>
</div>

<!-- Recent activity table -->
<div class="section-title"><h2>Recent Campus Activity</h2><a class="btn btn-soft" href="items.php">View all items</a></div>
<?php if ($recentItems): ?>
<div class="table-wrap">
    <table>
        <thead><tr><th>Item</th><th>Category</th><th>Type</th><th>Location</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($recentItems as $r): ?>
            <tr>
                <td><a href="details.php?id=<?= (int)$r['id'] ?>"><?= clean($r['title']) ?></a></td>
                <td><?= clean($r['category']) ?></td>
                <td><span class="tag <?= clean($r['item_type']) ?>"><?= clean(ucfirst($r['item_type'])) ?></span></td>
                <td><?= clean($r['location']) ?></td>
                <td><span class="tag <?= $r['status'] === 'returned' ? 'returned' : clean($r['item_type']) ?>"><?= clean(ucfirst($r['status'])) ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php else: ?>
    <div class="empty"><p>No reports recorded yet.</p></div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    // Colours come from the CSS variables in base.css, so light/dark is defined in one place only.
    const css = getComputedStyle(document.body);

    function getColors() {
        return {
            text:   css.getPropertyValue("--chart-text").trim(),
            grid:   css.getPropertyValue("--border").trim(),
            bar:    css.getPropertyValue("--blue").trim(),
            border: css.getPropertyValue("--surface").trim()
        };
    }

    const catLabels = <?= json_encode($catLabels) ?>;
    const catCounts = <?= json_encode($catCounts) ?>;
    const colors = getColors();

    const categoryChart = new Chart(document.getElementById("categoryChart"), {
        type: "bar",
        data: {
            labels: catLabels.length ? catLabels : ["No Data"],
            datasets: [{
                label: "Number of Items",
                data: catCounts.length ? catCounts : [0],
                backgroundColor: colors.bar,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            aspectRatio: 300 / 220,
            plugins: { legend: { display: false } },
            scales: {
                x: { ticks: { color: colors.text }, grid: { color: colors.grid } },
                y: { beginAtZero: true, ticks: { precision: 0, color: colors.text }, grid: { color: colors.grid } }
            }
        }
    });

    const statusChart = new Chart(document.getElementById("statusChart"), {
        type: "doughnut",
        data: {
            labels: ["Active Lost", "Active Found", "Returned"],
            datasets: [{
                data: [<?= (int)$lostCount ?>, <?= (int)$foundCount ?>, <?= (int)$returnedCount ?>],
                backgroundColor: ["#ef4444", "#22c55e", "#3b82f6"],
                borderColor: colors.border,
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            aspectRatio: 1,
            plugins: {
                legend: {
                    position: "bottom",
                    labels: { color: colors.text, padding: 16 }
                }
            }
        }
    });

    // Theme switch: repaint at once, with no fade (a fade would show the old colours / a ghost border for a second)
    function repaint(chart) {
        chart.options.animation = false;
        chart.update();
        delete chart.options.animation;
    }

    function applyTheme() {
        const c = getColors();

        categoryChart.data.datasets[0].backgroundColor = c.bar;
        categoryChart.options.scales.x.ticks.color = c.text;
        categoryChart.options.scales.x.grid.color = c.grid;
        categoryChart.options.scales.y.ticks.color = c.text;
        categoryChart.options.scales.y.grid.color = c.grid;
        repaint(categoryChart);

        statusChart.data.datasets[0].borderColor = c.border;
        statusChart.options.plugins.legend.labels.color = c.text;
        repaint(statusChart);
    }

    // Watch the theme class itself, so the charts follow the toggle whatever else happens on the page
    new MutationObserver(applyTheme).observe(document.body, { attributes: true, attributeFilter: ["class"] });
});
</script>

<?php require __DIR__ . "/php/footer.php"; ?>