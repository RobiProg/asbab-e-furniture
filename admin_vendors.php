<?php
include("server.php");

$result = mysqli_query($con, "
    SELECT v.*, u.name, u.email 
    FROM vendors v
    JOIN users u ON v.user_id = u.user_id
    ORDER BY v.created_at DESC
");
?>

<h2 class="text-3xl font-bold mb-6 text-gray-800">Vendor Applications</h2>

<div class="overflow-x-auto bg-white rounded-lg shadow">

<table class="table w-full">

    <thead class="bg-gray-100 text-gray-700">
        <tr>
            <th>#</th>
            <th>Vendor</th>
            <th>Shop Name</th>
            <th>Contact</th>
            <th>Status</th>
            <th>Applied At</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

    <?php $i=1; while($row = mysqli_fetch_assoc($result)): ?>

        <tr class="hover:bg-gray-50">

            <td><?= $i++ ?></td>

            <td>
                <div class="font-semibold"><?= htmlspecialchars($row['name']) ?></div>
                <div class="text-sm text-gray-500"><?= htmlspecialchars($row['email']) ?></div>
            </td>

            <td><?= htmlspecialchars($row['shop_name']) ?></td>

            <td><?= htmlspecialchars($row['phone']) ?></td>

            <td>
                <?php
                    $status = $row['status'];
                    $color = match($status) {
                        'approved' => 'badge-success',
                        'rejected' => 'badge-error',
                        default => 'badge-warning'
                    };
                ?>
                <span class="badge <?= $color ?>">
                    <?= ucfirst($status) ?>
                </span>
            </td>

            <td><?= date("d M Y", strtotime($row['created_at'])) ?></td>

            <td class="space-x-2">

                <?php if ($status == 'pending'): ?>

                    <a href="vendor_action.php?id=<?= $row['vendor_id'] ?>&action=approve"
                       class="btn btn-xs btn-success">
                        Approve
                    </a>

                    <a href="vendor_action.php?id=<?= $row['vendor_id'] ?>&action=reject"
                       class="btn btn-xs btn-error"
                       onclick="return confirm('Reject this vendor?')">
                        Reject
                    </a>

                <?php else: ?>

                    <span class="text-gray-400 text-sm">No action</span>

                <?php endif; ?>

            </td>

        </tr>

    <?php endwhile; ?>

    </tbody>

</table>

</div>
