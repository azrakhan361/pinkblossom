<?php
/**
 * PinkBlossom Email Helper
 * Handles HTML email generation and sending notifications via PHPMailer.
 */

require_once __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!defined('MASTER_ADMIN_EMAIL')) {
    include_once 'config.php';
}

/**
 * Logs email content to a file for local development testing.
 */
function log_simulated_email($to, $subject, $message) {
    $log_file = __DIR__ . '/email_log.txt';
    $log_entry = "==================================================\n";
    $log_entry .= "[" . date('Y-m-d H:i:s') . "] EMAIL SENT/LOGGED\n";
    $log_entry .= "TO: $to\n";
    $log_entry .= "SUBJECT: $subject\n";
    $log_entry .= "--------------------------------------------------\n";
    $log_entry .= $message . "\n";
    $log_entry .= "==================================================\n\n";
    error_log($log_entry, 3, $log_file);
}

/**
 * Sends a styled HTML email using PHPMailer (SMTP).
 */
function send_styled_email($to, $subject, $html_content) {
    // Always log for records
    log_simulated_email($to, $subject, $html_content);

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption
        $mail->Port       = SMTP_PORT;

        // Recipients
        $mail->setFrom(SMTP_USER, SMTP_FROM_NAME);
        $mail->addAddress($to);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $html_content;

        // Don't send if default values are still present
        if (SMTP_USER !== 'your-email@gmail.com' && SMTP_PASS !== 'your-app-password') {
            $mail->send();
            return true;
        } else {
             error_log("Email not sent: SMTP credentials not configured in config.php");
             return false;
        }
    } catch (Exception $e) {
        error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}

/**
 * Sends order confirmation to customer and admin.
 */
function sendOrderConfirmation($order_id, $connection) {
    $sql = "SELECT * FROM orders WHERE id = $order_id";
    $res = mysqli_query($connection, $sql);
    $order = mysqli_fetch_assoc($res);

    if (!$order) return false;

    $items_sql = "SELECT * FROM order_items WHERE order_id = $order_id";
    $items_res = mysqli_query($connection, $items_sql);
    
    $items_html = "";
    while($item = mysqli_fetch_assoc($items_res)) {
        $items_html .= "<tr><td style='padding:10px; border-bottom:1px solid #eee;'>{$item['product_name']}</td><td style='padding:10px; border-bottom:1px solid #eee;'>x{$item['quantity']}</td><td style='padding:10px; border-bottom:1px solid #eee;'>Rs. ".number_format($item['price'])."</td></tr>";
    }

    $customer_email = $order['email'];
    $order_num = $order['order_number'];
    
    $message_body = "
    <div style='font-family: Arial, sans-serif; color: #333; max-width: 600px; margin: auto; border: 1px solid #eee; padding: 20px; border-radius: 10px;'>
        <div style='text-align: center; margin-bottom: 20px;'>
            <h1 style='color: #d63384; margin: 0;'>PinkBlossom</h1>
            <p style='color: #777; font-size: 14px;'>Luxury Fragrances</p>
        </div>
        <h2 style='color: #333;'>Thank you for your order!</h2>
        <p>Dear {$order['customer_name']},</p>
        <p>Your order <strong>#$order_num</strong> has been placed successfully. We are preparing it for you.</p>
        
        <table style='width: 100%; border-collapse: collapse; margin: 20px 0;'>
            <thead>
                <tr style='background: #f9f9f9;'>
                    <th style='text-align: left; padding: 10px;'>Product</th>
                    <th style='text-align: left; padding: 10px;'>Qty</th>
                    <th style='text-align: left; padding: 10px;'>Price</th>
                </tr>
            </thead>
            <tbody>
                $items_html
            </tbody>
            <tfoot>
                <tr>
                    <td colspan='2' style='padding: 10px; text-align: right;'><strong>Total Amount:</strong></td>
                    <td style='padding: 10px;'><strong>Rs. ".number_format($order['total_amount'])."</strong></td>
                </tr>
            </tfoot>
        </table>
        
        <div style='background: #fef1f6; padding: 15px; border-radius: 8px; margin-top: 20px;'>
            <p style='margin: 0;'><strong>Shipping Address:</strong><br>{$order['address']}, {$order['city']}, {$order['zip']}</p>
        </div>
        
        <p style='margin-top: 30px; font-size: 14px; color: #777;'>If you have any questions, reply to this email.</p>
    </div>";

    // Send to Customer
    send_styled_email($customer_email, "Order Confirmation - #$order_num", $message_body);

    // Send Alert to Admin
    $admin_body = "<p>New order received: <strong>#$order_num</strong></p><p>Total: Rs. ".number_format($order['total_amount'])."</p><a href='http://localhost/perfeum/allorders.php'>View Orders</a>";
    send_styled_email(MASTER_ADMIN_EMAIL, "NEW ORDER ALERT - #$order_num", $admin_body);

    return true;
}

/**
 * Sends status update notification to customer.
 */
function sendStatusUpdateEmail($order_id, $new_status, $connection) {
    $sql = "SELECT * FROM orders WHERE id = $order_id";
    $res = mysqli_query($connection, $sql);
    $order = mysqli_fetch_assoc($res);

    if (!$order) return false;

    $customer_email = $order['email'];
    $order_num = $order['order_number'];

    $message_body = "
    <div style='font-family: Arial, sans-serif; color: #333; max-width: 600px; margin: auto; border: 1px solid #eee; padding: 20px; border-radius: 10px;'>
        <div style='text-align: center; margin-bottom: 20px;'>
            <h1 style='color: #d63384; margin: 0;'>PinkBlossom</h1>
        </div>
        <h2>Order Status Updated</h2>
        <p>Dear {$order['customer_name']},</p>
        <p>The status of your order <strong>#$order_num</strong> has been updated to:</p>
        <div style='text-align: center; padding: 20px; background: #f8f9fa; border-radius: 8px; margin: 20px 0;'>
            <h3 style='color: #d63384; margin: 0; text-transform: uppercase;'>$new_status</h3>
        </div>
        <p>You can track your order in your <a href='http://localhost/perfeum/my_orders.php'>My Orders</a> section.</p>
    </div>";

    send_styled_email($customer_email, "Order #$order_num Status Updated: $new_status", $message_body);
    return true;
}
?>
