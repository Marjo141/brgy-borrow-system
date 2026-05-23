<?php
require_once __DIR__ . '/includes/helpers.php';
require_login();
$conn = db_connect();
$loans = $conn->query('SELECT l.id, b.name AS borrower_name, i.name AS item_name, l.quantity, l.borrow_date, l.due_date, l.return_date, l.status, l.notes FROM loans l JOIN borrowers b ON l.borrower_id = b.id JOIN items i ON l.item_id = i.id ORDER BY l.borrow_date DESC');
render_header('Loan History');
?>
<section class="card">
    <h2>Loan History</h2>
    <?php if ($loans->num_rows === 0): ?>
        <p>No loan records found yet.</p>
    <?php else: ?>
    <table>
        <thead><tr><th>ID</th><th>Borrower</th><th>Item</th><th>Qty</th><th>Borrowed</th><th>Due</th><th>Returned</th><th>Status</th><th>Notes</th></tr></thead>
        <tbody>
        <?php while ($loan = $loans->fetch_assoc()): ?>
            <tr>
                <td><?php echo h($loan['id']); ?></td>
                <td><?php echo h($loan['borrower_name']); ?></td>
                <td><?php echo h($loan['item_name']); ?></td>
                <td><?php echo h($loan['quantity']); ?></td>
                <td><?php echo h($loan['borrow_date']); ?></td>
                <td><?php echo h($loan['due_date'] ?: '-'); ?></td>
                <td><?php echo h($loan['return_date'] ?: '-'); ?></td>
                <td><?php echo h(ucfirst($loan['status'])); ?></td>
                <td><?php echo h($loan['notes']); ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php endif; ?>
</section>
<?php render_footer();
$conn->close();
