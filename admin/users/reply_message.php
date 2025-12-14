<?php
ob_start();  // Start output buffering to be safe
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

require_once("../config/db.php");

// Validate message ID first
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid message ID.";
    exit;
}

$message_id = $_GET['id'];

// Fetch the message from DB
$sql = "SELECT id, name, email, message, created_at FROM contact_messages WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $message_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Message not found.";
    exit;
}

$message = $result->fetch_assoc();

// Handle form submission BEFORE including any output
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reply_subject = $_POST['reply_subject'];
    $reply_message = $_POST['reply_message'];
    $user_email = $message['email'];

    $from_email = "breezebike69@gmail.com";
    $boundary = md5(time());
    $headers = "From: $from_email\r\n";
    $headers .= "Reply-To: $from_email\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: multipart/mixed; boundary=\"{$boundary}\"\r\n";

    // Email body start
    $body = "--{$boundary}\r\n";
    $body .= "Content-Type: text/html; charset=UTF-8\r\n";
    $body .= "Content-Transfer-Encoding: 7bit\r\n\r\n";

    $body .= "
    <html>
    <head><title>{$reply_subject}</title></head>
    <body style='background-color:#f8f9fa; font-family:Arial,sans-serif;'>
        <table width='100%' cellpadding='0' cellspacing='0' style='padding:30px 0;'>
            <tr>
                <td align='center'>
                    <table width='600' cellpadding='0' cellspacing='0' style='background-color:#fff; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1); padding:30px;'>
                        <tr>
                            <td>
                                <h2 style='color:#0d6efd; margin-bottom:20px;'>{$reply_subject}</h2>
                                <p style='font-size:16px; color:#333;'>Dear <strong>{$message['name']}</strong>,</p>
                                <p style='font-size:16px; color:#333;'>Thank you for reaching out.</p>
                                <p style='font-size:16px; color:#333;'>".nl2br(htmlspecialchars($reply_message))."</p>
                                <p style='font-size:14px; color:#6c757d; margin-top:30px;'>
                                    Best regards,<br>
                                    <strong style='color:#17a2b8;'>BreezeBike Team</strong>
                                </p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>
    </html>\r\n";

    // Handle attachment if exists
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
        $file_tmp = $_FILES['attachment']['tmp_name'];
        $file_name = basename($_FILES['attachment']['name']);
        $file_type = mime_content_type($file_tmp);
        $file_data = chunk_split(base64_encode(file_get_contents($file_tmp)));

        $body .= "--{$boundary}\r\n";
        $body .= "Content-Type: {$file_type}; name=\"{$file_name}\"\r\n";
        $body .= "Content-Transfer-Encoding: base64\r\n";
        $body .= "Content-Disposition: attachment; filename=\"{$file_name}\"\r\n\r\n";
        $body .= $file_data . "\r\n";
    }

    $body .= "--{$boundary}--";

    // Send email
    if (mail($user_email, $reply_subject, $body, $headers)) {
        // Mark as replied in DB
        $update_sql = "UPDATE contact_messages SET status = 'replied' WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param('i', $message_id);
        $update_stmt->execute();

        // Redirect to avoid form resubmission on refresh
        header("Location: reply_message.php?id={$message_id}&sent=1");
        exit;
    } else {
        // If mail failed, we'll show error later in HTML
        $mail_error = true;
    }
}

// Now include the page header and sidebar (output starts here)
include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="container py-4">
    <div class="card shadow-lg rounded-4">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0"><i class="fa-solid fa-reply me-2"></i>Reply to Message</h4>
        </div>

        <div class="card-body">

            <?php if (isset($_GET['sent']) && $_GET['sent'] == 1): ?>
                <p class='alert alert-success'>Reply sent successfully with attachment!</p>
            <?php elseif (!empty($mail_error)): ?>
                <p class='alert alert-danger'>Failed to send the reply.</p>
            <?php endif; ?>

            <form action="reply_message.php?id=<?= htmlspecialchars($message['id']) ?>" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="user_name" class="form-label"><i class="fa-solid fa-user me-2"></i>Name</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($message['name']) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label for="user_email" class="form-label"><i class="fa-solid fa-envelope me-2"></i>Email</label>
                    <input type="email" class="form-control" value="<?= htmlspecialchars($message['email']) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label for="user_message" class="form-label"><i class="fa-solid fa-comment me-2"></i>Original Message</label>
                    <textarea class="form-control" rows="5" disabled><?= htmlspecialchars($message['message']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="reply_subject" class="form-label"><i class="fa-solid fa-heading me-2"></i>Subject</label>
                    <input type="text" class="form-control" name="reply_subject" required placeholder="REPLY FROM BREEZEBIKE">
                </div>

                <div class="mb-3">
                    <label for="reply_message" class="form-label"><i class="fa-solid fa-reply me-2"></i>Your Reply</label>
                    <textarea class="form-control" name="reply_message" rows="5" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="attachment" class="form-label"><i class="fa-solid fa-paperclip me-2"></i>Attach Image or Video (optional)</label>
                    <input type="file" class="form-control" name="attachment" accept="image/*,video/mp4">
                </div>

                <button type="submit" class="btn btn-success"><i class="fa-solid fa-paper-plane me-2"></i>Send Reply</button>
            </form>
        </div>
    </div>
</div>

<?php 
$conn->close();
include_once '../includes/footer.php'; 
ob_end_flush(); // send output buffer
?>
