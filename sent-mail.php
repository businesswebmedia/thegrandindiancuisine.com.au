<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
require 'vendor/autoload.php';

       
           $cname = $_POST['name'];
           $cemail= $_POST['email'];
           $ctime = $_POST['time'];
           $cdate = $_POST['date'];
           $cnumber = $_POST['number_contact'];
           $cguest = $_POST['number'];
           if(($cname != NULL) &&($cemail != NULL)&&($ctime != NULL)&&($cdate != NULL)&& ($cnumber != NULL) &&($cguest != NULL) ){
            //Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = 0;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'mail.thegrandindiancuisine.com.au';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'order@thegrandindiancuisine.com.au';                     //SMTP username
    $mail->Password   = 'thegrandindiancuisine';                               //SMTP password
    $mail->SMTPSecure ='ssl';            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('order@thegrandindiancuisine.com.au', 'The Grand Indian Cuisine');
    $mail->addAddress('sony-vicky@hotmail.com', 'The Grand Indian Cuisine');     //Add a recipient
    $mail->addReplyTo('order@thegrandindiancuisine.com.au', 'Table Booking');


    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Table Booking';
    $mail->Body    = '<b>Customer Details</b><br>Name: '.$cname.'<br>Email: '. $cemail.'<br>Guest No.: '.$cguest.'<br>Contact No.: '.$cnumber.'<br>Date: '.$cdate.'<br>Time: '.$ctime.'<br>';

    $mail->send();
    echo '<span class="message-php" style="align-item:center;">Message has been sent</span>';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

        }
        
    ?>
