<?php
session_start();
if (!isset($_SESSION['admin'])) { 
    header("Location: ../index.php"); 
    exit; 
}

require_once("../config/db.php");
include("../includes/header.php");
include("../includes/sidebar.php");

// Query to fetch all contact messages with their status
$sql = "SELECT id, name, email, phone, message, created_at, status FROM contact_messages ORDER BY created_at DESC";
$res = $conn->query($sql);

// Close connection
$conn->close();
?>

<div class="container py-4">
    <div class="card shadow-lg rounded-4">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fa-solid fa-envelope me-2"></i>Contact Messages</h4>
        </div>

        <div class="card-body">
            <?php if ($res->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th><i class="fa-solid fa-hashtag"></i> ID</th>
                                <th><i class="fa-solid fa-user"></i> Name</th>
                                <th><i class="fa-solid fa-envelope"></i> Email</th>
                                <th><i class="fa-solid fa-phone"></i> Phone</th>
                                <th><i class="fa-solid fa-comment-dots"></i> Message</th>
                                <th><i class="fa-solid fa-calendar-day"></i> Submitted At</th>
                                <th><i class="fa-solid fa-cogs"></i> Actions</th>
                                <th><i class="fa-solid fa-check-circle"></i> Status</th> <!-- Added Status Column -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $res->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= htmlspecialchars($row['phone']) ?></td>
                                    <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
                                    <td><?= $row['created_at'] ?></td>
                                    <td>
                                        <div class="d-flex justify-content-center">
                                            <!-- Reply Button -->
                                            <a href="reply_message.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm me-2">
                                                <i class="fa-solid fa-reply"></i> Reply
                                            </a>
                                            <!-- Delete Button -->
                                            <!-- <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">
                                                <i class="fa-solid fa-times-circle"></i> Delete
                                            </a> -->
                                        </div>
                                    </td>
                                    <td>
                                        <!-- Display the status of the message (unreplied/replied) -->
                                        <?php if ($row['status'] == 'unreplied'): ?>
                                            <span class="badge bg-warning text-dark">Unreplied</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Replied</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-center text-muted fw-bold">
                    <i class="fa-solid fa-face-sad-tear me-2"></i>No messages found.
                </p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
