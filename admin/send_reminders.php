<?php
session_start();
error_reporting(0);

require_once '../vendor/autoload.php';
include('includes/config.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$response = array();

if(strlen($_SESSION['alogin']) == 0) {
    $response['status'] = 'error';
    $response['message'] = 'User not logged in';
} else {

    $sql = "SELECT tblstudents.FullName, tblstudents.EmailId, tblbooks.BookName,
            tblbooks.ISBNNumber, tblissuedbookdetails.IssuesDate,
            tblissuedbookdetails.ReturnDate,
            tblissuedbookdetails.id AS rid
            FROM tblissuedbookdetails
            JOIN tblstudents ON tblstudents.StudentId = tblissuedbookdetails.StudentId
            JOIN tblbooks ON tblbooks.id = tblissuedbookdetails.BookId
            ORDER BY tblissuedbookdetails.id DESC";

    $query = $dbh->prepare($sql);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);

    if ($query->rowCount() > 0) {

        $response['status'] = 'success';
        $response['message'] = 'Alerts dispatched successfully';
        $response['details'] = array();

        foreach ($results as $result) {

            $returnDate = new DateTime($result->ReturnDate);
            $currentDate = new DateTime();
            $diff = $currentDate->diff($returnDate)->days;

            if ($result->ReturnDate == "" || $diff <= 3) {

                $mail = new PHPMailer(true);

                try {

                    // 🔥 SMTP CONFIG (Gmail Working)
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'roobanereny10@gmail.com';
                    $mail->Password   = 'ubip jpqi osfj kisa'; // ⭐ Put App Password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port       = 587;

                    // Sender = same as Gmail account
                    $mail->setFrom('roobanereny10@gmail.com', 'LibraryOS System');

                    // Recipient
                    $mail->addAddress($result->EmailId, $result->FullName);

                    // Email content
                    $mail->isHTML(true);
                    $mail->Subject = 'Book Return Reminder';

                    $body = 'Dear ' . $result->FullName . ',<br><br>';

                    if ($result->ReturnDate == "") {
                        $body .= 'You have not returned the book <b>"' .
                                 $result->BookName .
                                 '"</b>. Please return it immediately.<br><br>';
                    } else {
                        $body .= 'The return date for the book <b>"' .
                                 $result->BookName .
                                 '"</b> is approaching. Please return within 3 days.<br><br>';
                    }

                    $body .= 'Thank you.<br>Administration Team';

                    $mail->Body = $body;

                    $mail->send();

                    $response['details'][] = array(
                        'email' => $result->EmailId,
                        'status' => 'sent'
                    );

                } catch (Exception $e) {

                    $response['details'][] = array(
                        'email' => $result->EmailId,
                        'status' => 'failed',
                        'error' => $mail->ErrorInfo
                    );
                }
            }
        }

    } else {
        $response['status'] = 'error';
        $response['message'] = 'No records found';
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?>
