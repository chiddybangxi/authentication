<?php
    session_start();

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    
    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';


    if(isset($_POST['submit'])){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $subject=$_POST['subject'];
        $message=$_POST['message'];

    
    
//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    // $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();      
    
    $mail->SMTPOptions = array(
        'ssl' => array(
        'verify_peer' => false,
        'verify_peer_name' => false,
        'allow_self_signed' => true
        )
        );//Send using SMTP
  
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
   
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
 
    $mail->Username   = 'chidiagu1@gmail.com';                     //SMTP username
 
    $mail->Password   = 'nubcffoqnnbuellx';                               //SMTP password
  
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption ENCRYPTION_SMTPS 465
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('chidiagu1@gmail.com', 'chiddy');
    $mail->addAddress('laurethaonyemalu@yahoo.com', 'chinwe');     //Add a recipient
    
    // $mail->addAddress('ellen@example.com');               //Name is optional
    // $mail->addReplyTo('info@example.com', 'Information');
    // $mail->addCC('cc@example.com');
    // $mail->addBCC('bcc@example.com');

    //Attachments
    // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Here is the test mail';
    $mail->Body    = '<h3>new message alert</h3>
                      <h4>name:'.$name.' </h4>
                      <h4>email: '.$email.'</h4>
                      <h4>subject:'.$subject.' </h4>
                      <h4>message: '.$message.'</h4>
                        ';
    // $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    if($mail->send()){
                $_SESSION['status']="thanks for using this service";
                header("location:{$_SERVER["HTTP_REFERER"]}");
                exit(0);
    }else{
        $_SESSION['status']="Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        header("location:{$_SERVER["HTTP_REFERER"]}");
        exit(0);
    }
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

    }
    else{
        header('lekkiphase1');
        exit(0);
    }

    
?>