<?php
session_start();
require_once "../dao/session.php";

$session = new Session();
$action = $_GET['action'] ?? '';
switch ($action) {

    // INSERT: Create new session
    case 'insert':
        if (isset($_POST['submit']) && !empty($_GET['userId'])) {
            $user_id = $_GET['userId'];
            $checkOpenSession = $session->countSessionsByStatus($status = '1');
            $count = $session->getSessionCount();

            if($checkOpenSession == 0){
                $count++;
                $date = date('D/d-M-Y');
                if($count < 10){
                    $s_ref = "SESSION-".$date."-00".$count;
                }else if($count >= 10 && $count < 100){
                    $s_ref = "SESSION-".$date."-0".$count;
                }else {
                    $s_ref = "SESSION-".$date."-".$count;
                } 

                if ($user_id && $s_ref) {
                    $_SESSION['current_session'] = $s_ref;
                    $session->addSession($user_id, $s_ref);
                    $_SESSION['success_msg'] = "Session added successfully!";
                } else {
                    $_SESSION['fail_msg'] = "Invalid input!";
                }

            }else {
                $_SESSION['fail_msg'] = "First Close an Open Session";
            }
        } else {
            $_SESSION['fail_msg'] = "User ID and Reference are required!";
        }
        header("Location: ../../USERS/DASHBOARD/manage-session.php");
        exit;

    // UPDATE: Update session details
    case 'update':
        if (isset($_POST['update']) && isset($_GET['id'])) {
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            $start_time = $_POST['start_time'] ?? '';
            $terminal_time = $_POST['terminal_time'] ?? '';
            $status = $_POST['status'] ?? '1';

            if ($id && !empty($start_time) && $status !== '') {
                $session->updateSession($id, $start_time, $terminal_time, $status);
                $_SESSION['success_msg'] = "Session updated successfully!";
            } else {
                $_SESSION['fail_msg'] = "Invalid input!";
            }
        } else {
            $_SESSION['fail_msg'] = "Required fields are missing!";
        }
        header("Location: ../../USERS/DASHBOARD/manage-session.php");
        exit;

    // TERMINATE: Mark session as ended
    case 'terminate':
        if (isset($_GET['id'])) {
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            if ($id) {
                $sessionData = $session->getSessionById($id);
                if ($sessionData && $sessionData['status'] === '1') {
                    $now = date("H:i:s");
                    $session->updateSession($id, $sessionData['start_time'], $now, '0');
                    $_SESSION['success_msg'] = "Session terminated successfully!";
                } else {
                    $_SESSION['fail_msg'] = "Session not found or already inactive.";
                }
            } else {
                $_SESSION['fail_msg'] = "Invalid session ID!";
            }
        } else {
            $_SESSION['fail_msg'] = "Session ID missing!";
        }
        header("Location: ../../USERS/DASHBOARD/manage-session.php");
        exit;

    // DELETE: Permanently remove a session
    case 'delete':
        if (isset($_GET['id'])) {
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            if ($id) {
                 $now = date("H:i:s");
                $session->deleteSession($id,$now);
                header('location:../../');
                $_SESSION['success_msg'] = "Session deleted successfully!";
                session_destroy();
            } else {
                $_SESSION['fail_msg'] = "Invalid session ID!";
            }
        } else {
            $_SESSION['fail_msg'] = "Session ID is missing!";
        }
        header("Location: ../../USERS/DASHBOARD/manage-session.php");
        exit;

    // DEFAULT: Invalid action
    default:
        $_SESSION['fail_msg'] = "Invalid action!";
        header("Location: ../../USERS/DASHBOARD/manage-session.php");
        exit;
}
