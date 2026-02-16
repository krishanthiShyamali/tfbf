<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['id'])) {
    header("Location: login1.php");
    exit();
}
$userID = $_SESSION['id'];
$user_query = "SELECT name FROM user WHERE id = '$userID'";
$user_result = mysqli_query($conn, $user_query) or die(mysqli_error($conn));

if(mysqli_num_rows($user_result) > 0) {
    $user_row = mysqli_fetch_assoc($user_result);
    $usersname = $user_row['name'];
} else {
    $username = "Unknown";
}

if (isset($_POST['submit'])) {
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    $date = date("Y-m-d H:i:s");
    $username = $usersname;
    $recipient = isset($_POST['recipient']) ? $_POST['recipient'] : '0';

    $insertSql = "INSERT INTO chat (subject, date, message, username, recipient) VALUES ('$subject', '$date', '$message', '$username', '$recipient')";
    if ($conn->query($insertSql) !== TRUE) {
        echo '<div class="alert alert-danger" role="alert">Error sending message: ' . $conn->error . '</div>';
    } else {
        echo '<div class="alert alert-success" role="alert">Message sent successfully!</div>';
        echo '<script>setTimeout(function(){ location.reload(); }, 1000);</script>';
    }
}

$selectSqlSent = "SELECT * FROM chat WHERE username = '$usersname' ORDER BY date DESC";
$resultSent = $conn->query($selectSqlSent);

$selectSqlReceived = "SELECT * FROM chat WHERE recipient = '$userID' ORDER BY date DESC";
$resultReceived = $conn->query($selectSqlReceived);

$selectSqlAll = "SELECT * FROM chat WHERE recipient = 0 AND username != '$usersname' ORDER BY date DESC";
$resultAll = $conn->query($selectSqlAll);

$replyChatID = isset($_GET['reply_id']) ? $_GET['reply_id'] : null;

if ($replyChatID) {
    $replySubject = '';
    $getChatSql = "SELECT subject FROM chat WHERE chat_id = $replyChatID";
    $resultReply = $conn->query($getChatSql);
    if ($resultReply->num_rows > 0) {
        $row = $resultReply->fetch_assoc();
        $replySubject = 'Re: ' . $row['subject'];
    }
}

// Get recipient name for display
function getRecipientName($recipient, $conn, $userID) {
    if ($recipient == 0) {
        return 'All Users';
    }
    $recipientQuery = "SELECT name FROM user WHERE id = '$recipient'";
    $recipientResult = $conn->query($recipientQuery);
    if ($recipientResult && $recipientResult->num_rows > 0) {
        $recipientRow = $recipientResult->fetch_assoc();
        return $recipientRow['name'];
    }
    return 'Unknown User';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Chat Service - The Farmer's Best Friend</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="img/favicon.ico" rel="icon">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/mobile-enhancements.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #34AD54 0%, #2d8f47 100%);
            --card-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            --card-hover-shadow: 0 12px 40px rgba(0, 0, 0, 0.18);
        }

        body {
            background: linear-gradient(to bottom, #f8f9fa 0%, #ffffff 100%);
            min-height: 100vh;
        }

        .chat-header {
            background: var(--primary-gradient);
            padding: 2.5rem 0;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(52, 173, 84, 0.2);
        }

        .elegant-card {
            background: white;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            border: none;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .card-header-elegant {
            background: linear-gradient(135deg, #263A4F 0%, #1e2d3f 100%);
            color: white;
            padding: 1.5rem;
            font-weight: 600;
            font-size: 1.25rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-header-elegant i {
            font-size: 1.5rem;
        }

        .form-group-elegant {
            margin-bottom: 1.5rem;
        }

        .form-group-elegant label {
            font-weight: 600;
            color: #263A4F;
            margin-bottom: 0.75rem;
            display: block;
            font-size: 0.95rem;
        }

        .form-control-elegant {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.875rem 1.25rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-control-elegant:focus {
            border-color: #34AD54;
            background: white;
            box-shadow: 0 0 0 0.2rem rgba(52, 173, 84, 0.15);
            outline: none;
        }

        .btn-send {
            background: var(--primary-gradient);
            border: none;
            border-radius: 10px;
            padding: 0.875rem 2rem;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(52, 173, 84, 0.3);
        }

        .btn-send:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 173, 84, 0.4);
            color: white;
        }

        .message-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .message-table thead {
            background: linear-gradient(135deg, #263A4F 0%, #1e2d3f 100%);
            color: white;
        }

        .message-table thead th {
            padding: 1rem;
            font-weight: 600;
            text-align: left;
            border: none;
        }

        .message-table tbody tr {
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.2s ease;
        }

        .message-table tbody tr:hover {
            background: #f8f9fa;
        }

        .message-table tbody td {
            padding: 1rem;
            vertical-align: middle;
        }

        .message-subject {
            font-weight: 600;
            color: #263A4F;
        }

        .message-date {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .message-text {
            color: #495057;
            max-width: 300px;
            word-wrap: break-word;
        }

        .recipient-badge {
            display: inline-block;
            background: rgba(52, 173, 84, 0.1);
            color: #34AD54;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .btn-reply {
            background: var(--primary-gradient);
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-weight: 600;
            color: white;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-reply:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 173, 84, 0.3);
            color: white;
        }

        .empty-message {
            text-align: center;
            padding: 3rem 2rem;
            color: #6c757d;
        }

        .empty-message i {
            font-size: 3rem;
            color: #dee2e6;
            margin-bottom: 1rem;
        }

        .tabs-container {
            margin-bottom: 2rem;
        }

        .nav-tabs-elegant {
            border-bottom: 2px solid #e9ecef;
        }

        .nav-tabs-elegant .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            color: #6c757d;
            font-weight: 600;
            padding: 1rem 1.5rem;
            transition: all 0.3s ease;
        }

        .nav-tabs-elegant .nav-link:hover {
            color: #34AD54;
            border-bottom-color: rgba(52, 173, 84, 0.3);
        }

        .nav-tabs-elegant .nav-link.active {
            color: #34AD54;
            border-bottom-color: #34AD54;
            background: transparent;
        }

        .tab-content {
            margin-top: 1.5rem;
        }

        @media (max-width: 768px) {
            .message-table {
                font-size: 0.85rem;
            }

            .message-table thead th,
            .message-table tbody td {
                padding: 0.75rem 0.5rem;
            }

            .message-text {
                max-width: 150px;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid px-5 d-none d-lg-block">
        <div class="row gx-5 py-3 align-items-center">
            <div class="col-lg-3"></div>
            <div class="col-lg-6">
                <div class="d-flex align-items-center justify-content-center">
                    <a href="index.html" class="navbar-brand ms-lg-5">
                        <h1 class="m-0 display-4 text-primary"><span class="text-secondary">The Farmer's </span>Best Friend</h1>
                    </a>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="d-flex align-items-center justify-content-end">
                    <a class="btn btn-primary btn-square rounded-circle me-2" href="logout.php" title="Logout"><i class="bi bi-box-arrow-right"></i></a>
                    <a class="btn btn-primary btn-square rounded-circle me-2" href="settings1.php" title="Settings"><i class="bi bi-gear"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="chat-header">
        <div class="container text-center">
            <h1 class="text-white mb-2"><i class="bi bi-chat-dots me-2"></i>Chat Service</h1>
            <p class="text-white mb-0">Connect and communicate with other users</p>
        </div>
    </div>

    <div class="container mb-5">
        <!-- Send Message Form -->
        <div class="elegant-card">
            <div class="card-header-elegant">
                <i class="bi bi-send"></i>
                <span>Send Message</span>
            </div>
            <div class="card-body p-4">
                <form action="" method="post">
                    <div class="form-group-elegant">
                        <label for="recipient"><i class="bi bi-person me-2"></i>Recipient</label>
                        <select class="form-control form-control-elegant" id="recipient" name="recipient">
                            <option value="0">All Users</option>
                            <?php
                            $user_query = "SELECT id, name FROM user WHERE id != '$userID'";
                            $user_result = mysqli_query($conn, $user_query) or die(mysqli_error($conn));
                            while ($user_row = mysqli_fetch_assoc($user_result)) {
                                echo "<option value='{$user_row['id']}'>{$user_row['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group-elegant">
                        <label for="subject"><i class="bi bi-tag me-2"></i>Subject</label>
                        <input type="text" class="form-control form-control-elegant" id="subject" name="subject" 
                               value="<?= empty($replySubject) ? 'Default Subject' : htmlspecialchars($replySubject) ?>" required>
                    </div>
                    <div class="form-group-elegant">
                        <label for="message"><i class="bi bi-chat-text me-2"></i>Message</label>
                        <textarea class="form-control form-control-elegant" id="message" name="message" rows="5" 
                                  placeholder="Type your message here..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-send" name="submit">
                        <i class="bi bi-send me-2"></i>Send Message
                    </button>
                </form>
            </div>
        </div>

        <!-- Messages Tabs -->
        <div class="tabs-container">
            <ul class="nav nav-tabs nav-tabs-elegant" id="messageTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="sent-tab" data-bs-toggle="tab" data-bs-target="#sent" type="button" role="tab">
                        <i class="bi bi-send me-2"></i>Sent Messages
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="received-tab" data-bs-toggle="tab" data-bs-target="#received" type="button" role="tab">
                        <i class="bi bi-inbox me-2"></i>Received Messages
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">
                        <i class="bi bi-people me-2"></i>Public Messages
                    </button>
                </li>
            </ul>
        </div>

        <div class="tab-content" id="messageTabsContent">
            <!-- Sent Messages Tab -->
            <div class="tab-pane fade show active" id="sent" role="tabpanel">
                <div class="elegant-card">
                    <div class="card-header-elegant">
                        <i class="bi bi-send-fill"></i>
                        <span>Messages Sent by You</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="message-table">
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Date</th>
                                        <th>Message</th>
                                        <th>Recipient</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($resultSent->num_rows > 0): ?>
                                        <?php while ($rowSent = $resultSent->fetch_assoc()): ?>
                                            <tr>
                                                <td class="message-subject"><?= htmlspecialchars($rowSent['subject']) ?></td>
                                                <td class="message-date"><?= date('M j, Y g:i A', strtotime($rowSent['date'])) ?></td>
                                                <td class="message-text"><?= htmlspecialchars($rowSent['message']) ?></td>
                                                <td>
                                                    <span class="recipient-badge">
                                                        <?= $rowSent['recipient'] == 0 ? 'All Users' : getRecipientName($rowSent['recipient'], $conn, $userID) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="?reply_id=<?= $rowSent['chat_id'] ?>" class="btn btn-reply">
                                                        <i class="bi bi-reply me-1"></i>Reply
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5">
                                                <div class="empty-message">
                                                    <i class="bi bi-inbox"></i>
                                                    <p>No messages sent by you yet.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Received Messages Tab -->
            <div class="tab-pane fade" id="received" role="tabpanel">
                <div class="elegant-card">
                    <div class="card-header-elegant">
                        <i class="bi bi-inbox-fill"></i>
                        <span>Messages Received by You</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="message-table">
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Date</th>
                                        <th>Message</th>
                                        <th>Sender</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($resultReceived->num_rows > 0): ?>
                                        <?php while ($rowReceived = $resultReceived->fetch_assoc()): ?>
                                            <tr>
                                                <td class="message-subject"><?= htmlspecialchars($rowReceived['subject']) ?></td>
                                                <td class="message-date"><?= date('M j, Y g:i A', strtotime($rowReceived['date'])) ?></td>
                                                <td class="message-text"><?= htmlspecialchars($rowReceived['message']) ?></td>
                                                <td>
                                                    <span class="recipient-badge" style="background: rgba(255, 153, 51, 0.1); color: #FF9933;">
                                                        <?= htmlspecialchars($rowReceived['username']) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="?reply_id=<?= $rowReceived['chat_id'] ?>" class="btn btn-reply">
                                                        <i class="bi bi-reply me-1"></i>Reply
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5">
                                                <div class="empty-message">
                                                    <i class="bi bi-inbox"></i>
                                                    <p>No messages received yet.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- All Users Messages Tab -->
            <div class="tab-pane fade" id="all" role="tabpanel">
                <div class="elegant-card">
                    <div class="card-header-elegant">
                        <i class="bi bi-people-fill"></i>
                        <span>Public Messages (Sent to All Users)</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="message-table">
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Date</th>
                                        <th>Message</th>
                                        <th>Sender</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($resultAll->num_rows > 0): ?>
                                        <?php while ($rowAll = $resultAll->fetch_assoc()): ?>
                                            <tr>
                                                <td class="message-subject"><?= htmlspecialchars($rowAll['subject']) ?></td>
                                                <td class="message-date"><?= date('M j, Y g:i A', strtotime($rowAll['date'])) ?></td>
                                                <td class="message-text"><?= htmlspecialchars($rowAll['message']) ?></td>
                                                <td>
                                                    <span class="recipient-badge" style="background: rgba(52, 173, 84, 0.1); color: #34AD54;">
                                                        <?= htmlspecialchars($rowAll['username']) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="?reply_id=<?= $rowAll['chat_id'] ?>" class="btn btn-reply">
                                                        <i class="bi bi-reply me-1"></i>Reply
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5">
                                                <div class="empty-message">
                                                    <i class="bi bi-inbox"></i>
                                                    <p>No public messages available.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php $conn->close(); ?>
</body>
</html>
