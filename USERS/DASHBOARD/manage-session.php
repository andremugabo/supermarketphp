<?php
include_once('../../INCLUDE/header.php');

// Redirect if not admin
if ($_SESSION['admin_user']['role'] !== 'ADMIN') {
    header("Location: unauthorized.php");
    exit();
}

$name = $_SESSION['admin_user']['firstname'] ?? 'Admin';
?>
<style>
    /* Modal Background */
.modal {
    display: none;
    position: fixed;
    z-index: 1050;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow-y: auto;
    background-color: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(2px);
}

/* Modal Box */
.modal-content {
    background-color: #ffffff;
    margin: 6% auto;
    padding: 30px;
    border-radius: 12px;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    position: relative;
    animation: fadeIn 0.3s ease-out;
}

/* Modal Header */
.modal-content h2 {
    margin-top: 0;
    font-size: 24px;
    color: #333;
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
}

/* Close Button */
.close-modal {
    position: absolute;
    top: 15px;
    right: 20px;
    font-size: 24px;
    font-weight: bold;
    color: #888;
    cursor: pointer;
    transition: color 0.2s;
}
.close-modal:hover {
    color: #e74c3c;
}

/* Form Elements */
.form-group {
    margin-bottom: 20px;
}
.form-group label {
    display: block;
    margin-bottom: 6px;
    color: #555;
    font-weight: 500;
}
.form-group input,
.form-group select {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    outline: none;
    transition: border-color 0.2s;
}
.form-group input:focus,
.form-group select:focus {
    border-color: #3498db;
}

/* Buttons */
.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
}
.form-actions button {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    transition: background-color 0.2s ease;
}
.form-actions button[type="submit"] {
    background-color: #2ecc71;
    color: #fff;
}
.form-actions button[type="submit"]:hover {
    background-color: #27ae60;
}
.form-actions button[type="button"] {
    background-color: #bdc3c7;
    color: #2c3e50;
}
.form-actions button[type="button"]:hover {
    background-color: #95a5a6;
}

/* Animation */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

</style>

<main class="main">
    <header class="main-header">
        <h1>Manage Sessions</h1>
        <div class="admin-actions">
            <input type="text" placeholder="Search..." aria-label="Search sessions" />
            <span class="notification-icon" title="Notifications">🔔</span>

            <div class="dropdown">
                <button class="dropdown-toggle" id="adminDropdown">👤 <?= htmlspecialchars($name) ?> ▾</button>
                <ul class="dropdown-menu" id="dropdownMenu">
                    <li><a href="settings.php">👤 Profile</a></li>
                    <li><a href="reports.php">📊 Reports</a></li>
                    <li><a href="?logout=1">🚪 Logout</a></li>
                </ul>
            </div>
        </div>
    </header>

    <div style="text-align: right; padding: 10px;">
        <button class="add-btn" onclick="openModal()" style="background-color: #007bff; color: white; border: none; padding: 10px 20px; font-weight: bold; border-radius: 6px; cursor: pointer;">➕ Add New Session</button>
    </div>

    <div class="msg" style="padding: 5px;">
        <?php 
        if (!empty($_SESSION['success_msg'])) {
            echo '<div class="success-msg">' . htmlspecialchars($_SESSION['success_msg']) . '</div>';
            unset($_SESSION['success_msg']);
        } elseif (!empty($_SESSION['fail_msg'])) {
            echo '<div class="fail-msg">' . htmlspecialchars($_SESSION['fail_msg']) . '</div>';
            unset($_SESSION['fail_msg']);
        }
        ?>
    </div>
    <section class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Reference</th>
                    <th>Session Date</th>
                    <th>Start Time</th>
                    <th>Terminal Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php 
                include_once "../../API/dao/session.php";

                $sessionObj = new Session();
                $sessions = $sessionObj->getAllSessions();
                $num = 0;

                if (!empty($sessions)) {
                    foreach ($sessions as $session) {
                        $num++;
            ?>
                <tr>
                    <td><?= $num ?></td>
                    <td><?= htmlspecialchars($session['s_ref']) ?></td>
                    <td><?= htmlspecialchars($session['session_date']) ?></td>
                    <td><?= htmlspecialchars($session['start_time']) ?></td>
                    <td><?= htmlspecialchars($session['terminal_time'] ?? '-') ?></td>
                    <td><?= $session['status'] === '1' ? 'Active' : 'Closed' ?></td>
                   
                    <td>
                         <?php 
                        if($session['status'] === '1'): ?>
                        <button class="delete-btn" onclick="confirmDelete(<?= $session['id'] ?>)">🗑️ Close</button>
                         <?php endif; ?>
                    </td>
                     
                </tr>
            <?php  
                    }
                } else {
                    echo '<tr><td colspan="8" style="text-align:center;">No sessions found.</td></tr>';
                }
            ?>
            </tbody>
        </table>
    </section>

    <!-- Modal -->
    <div id="sessionModal" class="modal">
        <div class="modal-content">
            <span onclick="closeModal()" class="close-modal">&times;</span>
            <h2>Add New Session</h2>
            <form method="POST" action="../../API/controller/sessionController.php?action=insert&userId=<?=$userId?>">
                <!-- <div class="form-group">
                    <label for="user_id">User ID:</label>
                    <input type="number" name="user_id" id="user_id" />
                </div>
                <div class="form-group">
                    <label for="s_ref">Session Reference:</label>
                    <input type="text" name="s_ref" id="s_ref" required />
                </div>
                <div class="form-group">
                    <label for="start_time">Start Time:</label>
                    <input type="time" name="start_time" id="start_time" />
                </div>
                <div class="form-group">
                    <label for="terminal_time">Terminal Time:</label>
                    <input type="time" name="terminal_time" id="terminal_time" />
                </div>
                <div class="form-group">
                    <label for="status">Status:</label>
                    <select name="status" id="status">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div> -->
                <div class="form-actions">
                    <button type="submit" name="submit">💾 Save Session</button>
                    <button type="button" onclick="closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
    function confirmDelete(id) {
        if (confirm("Are you sure you want to delete this session?")) {
            window.location.href = "../../API/controller/sessionController.php?action=delete&id=" + id;
        }
    }

    function openModal() {
        document.getElementById('sessionModal').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('sessionModal').style.display = 'none';
    }

    window.onclick = function(event) {
        const modal = document.getElementById('sessionModal');
        if (event.target === modal) {
            closeModal();
        }
    }
</script>


<?php include_once("../../INCLUDE/footer.php"); ?>
