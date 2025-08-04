<?php

require('../databases/config/db.config.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/phpmailer/phpmailer/src/Exception.php';
require 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
require 'vendor/phpmailer/phpmailer/src/SMTP.php';
require 'vendor/autoload.php';

class MailerFeedback extends Database {

    public function push_client_mailer() {

        if (isset($_REQUEST['verify_email_form'])) {

            header('Content-type: application/json');

            $enable_mailer = $_REQUEST['verify_email_form'];

            switch ($enable_mailer) {

                case 1:

                    // Validate Email

                    $query_user_email = $this->connection->prepare(
                                                                
                        "SELECT user_id, name, email  FROM users
    
                        WHERE email = '".trim($_REQUEST['verify_email'], "'")."'"
            
                    );
            
                    $query_user_email->execute();
            
                    $get_data_count = $query_user_email->rowCount();

                    $user_email = $query_user_email->fetch(PDO::FETCH_ASSOC);

                    if ($get_data_count == 0) {

                        $response = array(
                            'status' => 0,
                            'icon' => 'error',
                            'title' => 'Cannot proceed verification',
                            'description' => 'Please check your valid email or contact our system provider for your assistance',
                        );

                        echo json_encode($response);

                    } else {

                        try {

                            //======== Mailer ========>
    
                            // $usernameMailer = null;
                            // $passwordMailer = null;
    
                            $usernameMailer = "_mainaccount@casloan-app.com";
                            $passwordMailer = "m@trix120518";
    
                            //Server settings
    
                            $mail = new PHPMailer;
                            $mail->isSMTP();
                            $mail->Username = $usernameMailer;
                            $mail->Password = $passwordMailer;
                            $mail->SMTPAuth = true; 
                            $mail->SMTPSecure = 'ssl';
                            $mail->SMTPAutoTLS = false;
                            $mail->Host = 'mail.casloan-app.com';
                            $mail->Port = 465;
    
                            $mail->setFrom('contact.paystore@gmail.com', 'Paystore Business Center');
                            $mail->addAddress($user_email['email'], $user_email['name']);
    
                            $link = 2;
    
                            switch ($link) {

                                case 1:
                                    
                                    $link = "https://paystorecenter.com/paystore-admin/reset-account?user_id=".$user_email['user_id']."";
                                    
                                    break;

                                case 2:
                                    
                                    $link = "http://localhost/apps/paystore-staging/paystore-admin/reset-account?user_id=".$user_email['user_id']."";
                                    
                                    break;
                                
                                default:

                                    return false;

                                    break;

                            }
    
                            $body_message = '<section class="inner-page mail">
                                                <div class="container">
                                                    <hr/>
                                                    <div class="row">
                                                        <div class="col-md-12 form-group">
                                                            <label class="text-center">
                                                                <img src="https://paystorecenter.com/paystore-admin/public/img/logo.png" width="30%"/>
                                                            </label>
                                                        </div>
                                                        <div class="col-md-12 form-group">

                                                            Dear <strong>' . $user_email['name'] . '</strong> <br/><br/>

                                                            To proceed with your reset account, please proceed to this link : <br/>

                                                            <a href="' . $link . '">' . $link . '</a>

                                                        </div>
                                                    </div>
                                                </div>
                                            </section>' ;
                        
                            //Content
                            
                            $mail->isHTML(true);
                            $mail->Subject = 'Paystore Business Center (Do Not Reply)';
                            $mail->Body = $body_message;
                            $mail->AltBody = strip_tags($body_message);
    
                            header('Content-type: application/json');
    
                            if (!$mail->send()) {
    
                                $response = array(
                                    'status' => 0,
                                    'icon' => 'error',
                                    'title' => 'Email Verification could not be processed',
                                    'description' => 'Please contact our system provider - : (' . $mail->ErrorInfo . ')',
                                );
    
                                echo json_encode($response);
    
                            } else {
    
                                $response = array(
                                    'status'=> 1,
                                    'icon' => 'success',
                                    'title' => 'Email has been successfully sent',
                                );
    
                                echo json_encode($response);
    
                            }
    
                        } catch (Exception $e) {
    
                            return $mail->ErrorInfo;
                            
                        }

                    }

                    break;

                default :

                    return false;

            }

        }

    }

}

$mailer = new MailerFeedback();
$mailer->push_client_mailer();

?>