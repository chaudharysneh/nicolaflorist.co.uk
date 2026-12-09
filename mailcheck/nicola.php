<?php
$path = realpath(dirname(__FILE__));
include_once '../include/class-library.php';
$mail = new PHPMailer();
if (isset($_POST['user_email']) && !empty($_POST['user_email'])) {
    //print_r($_POST); die;
    $mail->CharSet = "UTF-8";
    $mail->IsSMTP();
    $mail->Debugoutput = 'html';
    $mail->SMTPAuth = false;
    $mail->SMTPDebug = 1;
    $mail->SMTPSecure = "tls";

    $mail->Host = "n3plcpnl0072.prod.ams3.secureserver.net";
    $mail->Port = 587;
    $mail->Username = "info@theflowercorner.biz";
    $mail->Password = "21BroadStreet*";

//    $mail->Host = "n3plcpnl0072.prod.ams3.secureserver.net";
//    $mail->Port = 25;
//    $mail->Username = "weborders@nicolaflorist.co.uk";
//    $mail->Password = "Cntgb005*";

    $mail->IsHTML(true);
    $mail->From = "info@fleurdelisflorist.co.uk";
    $mail->FromName = "Flower Corner";
    $mail->Sender = "info@fleurdelisflorist.co.uk"; // indicates ReturnPath header
    //$mail->AddReplyTo("orders@nicolaflorist.co.uk", "Nicola"); // indicates ReplyTo headers
    $mail->Subject = "Test mail";
    $mail->Body = "<p>Test mail content...</p>";
    $mail->AddAddress($_POST['user_email']);
    if (!$mail->Send()) {
        $error = 'Mail error: ' . $mail->ErrorInfo;
        print_r($error);
    } else {
        $error = 'Message sent Successfully!';
        print_r($error);
    }
}
?>

<form name="frm" method="post" action="">
    <input type="email" value="" name="user_email">
    <input type="submit" name="summit" value="Submit">
</form>
