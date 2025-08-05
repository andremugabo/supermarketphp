<?php
session_start();
require_once "../dao/orders.php";
require_once "../dao/Session.php";


$ordersDao = new Orders();
$sessionDao = new Session();
$action = $_GET['action'] ?? '';




switch($action){
    case 'insert':
        if(isset($_POST['create_order'])){
            echo "here";
            $customer = $_POST['customer_name'];
            $phone = $_POST['phone'];
            $s_ref = $_POST['session_id'];
            $user_id = $_POST['user_id'];

            $count = $ordersDao->getOrderCount();

            if (!empty($customer) && !empty($phone) && !empty($s_ref) && !empty($user_id))
            {
                $count++;
                if($count < 10){
                    $order_ref = "O-00".$count;
                }else if($count >=10 && $count < 100){
                    $order_ref = "O-0".$count;
                }else {
                    "O-".$count;
                }

                if($s_ref){
                    $getSession = $sessionDao->selectSession($s_ref);
                    $session_id = $getSession['id'];
                    $ordersDao->addOrder($order_ref,$customer,$phone,$session_id,$user_id);
                    $_SESSION['success_msg'] = "Order created  successfully!";
                }else{
                     $_SESSION['fail_msg'] = "There is no session";
                }    




            }else{
                $_SESSION['fail_msg'] = "Fill out all required text field";
            }



        }else{
            $_SESSION['fail_msg'] = "Invalid Action";
        }
         header("Location: ../../USERS/DASHBOARD/manage-orders.php");
        exit;
    case 'update':
        
        break;
    default:

        break;    
}
















?>