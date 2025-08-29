<?php
session_start();
require '../config.php';

// ✅ Only admins allowed
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// ✅ Handle delete message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $msg_id = intval($_POST['delete_id']);
    $conn->query("DELETE FROM messages WHERE message_id = $msg_id");
}

// ✅ Fetch all messages
$messages = $conn->query("
    SELECT m.*, 
           sender.full_name AS sender_name, sender.role AS sender_role,
           receiver.full_name AS receiver_name, receiver.role AS receiver_role
    FROM messages m
    LEFT JOIN users sender ON m.sender_id = sender.id
    LEFT JOIN users receiver ON m.receiver_id = receiver.id
    ORDER BY m.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Messages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .navbar {
            background: #212529;
        }

        .navbar-brand {
            font-weight: bold;
            color: #fff !important;
        }

        .inbox-card {
            margin-top: 2rem;
        }

        .inbox-table-container {
            max-height: 450px;
            overflow-y: auto;
        }

        .inbox-table th,
        .inbox-table td {
            font-size: 0.9rem;
            vertical-align: middle;
        }

        footer {
            margin-top: auto;
            background: #212529;
            color: #aaa;
            padding: 1rem 0;
            text-align: center;
        }
    </style>
</head>

<body>

    <!-- ✅ Top Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Direct Messages</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="messages">Messages</a></li>
                    <li class="nav-item"><a class="nav-link" href="adminDashboard">Back</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ✅ Messages Table -->
    <div class="container">
        <div class="card shadow inbox-card">
            <div class="card-header bg-dark text-white fw-bold d-flex justify-content-between align-items-center">
                <span>All Messages</span>
                <!-- 🔍 Search Box -->
                <input type="text" id="searchBox" class="form-control form-control-sm w-25" placeholder="Search messages...">
            </div>
            <div class="card-body p-0 inbox-table-container">
                <table class="table table-striped table-hover inbox-table mb-0" id="messagesTable">
                    <thead class="table-dark">
                        <tr>
                            <th>Subject</th>
                            <th>Sender</th>
                            <th>Receiver</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Message</th>
                            <th>Attachment</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($messages && $messages->num_rows > 0): ?>
                            <?php while ($msg = $messages->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($msg['subject']) ?></td>
                                    <td><?= htmlspecialchars($msg['sender_name'] ?? 'Unknown') ?> (<?= ucfirst($msg['sender_role'] ?? '-') ?>)</td>
                                    <td><?= htmlspecialchars($msg['receiver_name'] ?? 'Unknown') ?> (<?= ucfirst($msg['receiver_role'] ?? '-') ?>)</td>
                                    <td><?= date("M d, Y H:i", strtotime($msg['created_at'])) ?></td>
                                    <td>
                                        <span class="badge <?= $msg['status'] == 'unread' ? 'bg-warning text-dark' : 'bg-success' ?>">
                                            <?= ucfirst($msg['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= nl2br(htmlspecialchars($msg['message_text'])) ?></td>
                                    <td>
                                        <?php if ($msg['attachment']): ?>
                                            <a href="../uploads/<?= $msg['attachment'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">View</a>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <form method="post" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                            <input type="hidden" name="delete_id" value="<?= $msg['message_id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">No messages found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ✅ Footer -->
    <footer>
        <div class="container">
            <small>&copy; <?= date("Y") ?> Accofinda | All Rights Reserved </small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // 🔍 Search filter
        document.getElementById("searchBox").addEventListener("keyup", function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll("#messagesTable tbody tr");

            rows.forEach(row => {
                let text = row.innerText.toLowerCase();
                row.style.display = text.includes(filter) ? "" : "none";
            });
        });
    </script>
</body>

</html>