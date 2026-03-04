<?php
include('crssession.php');
if (!session_id()) {
    session_start();
}
include 'dbconnect.php'; // Database connection
require 'vendor/autoload.php'; // PHPMailer
include 'sendemail.php';

// Handle batch processing (Tolak Pilihan)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['staffNos']) && isset($_POST['action'])) {
    $staffNos = $_POST['staffNos'];  // Array of selected staff numbers
    $action = $_POST['action'];

    if ($action == "reject_selected") {
        foreach ($staffNos as $staffNo) {
            $staffNo = mysqli_real_escape_string($con, $staffNo);
            $status = 3; // Rejected
            
            // Ask for alkStaffNo
            if (!isset($_POST['alkStaffNo']) || empty($_POST['alkStaffNo'])) {
                echo "<script>
                    var alkStaffNo = prompt('Masukkan No Staf ALK yang menyemak:');
                    if (alkStaffNo === null || alkStaffNo.trim() === '') {
                        alert('No Staf ALK diperlukan!');
                        window.location.href = 'terminatelist.php';
                    } else {
                        document.getElementById('alkStaffNoInput').value = alkStaffNo;
                        document.getElementById('batchRejectForm').submit();
                    }
                </script>";
                exit;
            }

            $alkStaffNo = mysqli_real_escape_string($con, $_POST['alkStaffNo']);
            $checkAlkQuery = "SELECT staffNo FROM alk WHERE staffNo = '$alkStaffNo'";
            $checkAlkResult = mysqli_query($con, $checkAlkQuery);

            if (!$checkAlkResult || mysqli_num_rows($checkAlkResult) == 0) {
                echo "<script>
                    alert('Error: The entered Alk Staff No ($alkStaffNo) does not exist in the system.');
                    window.location.href = 'terminatelist.php';
                </script>";
                exit;
            }

            // Ask for rejection reason
            if (!isset($_POST['reason']) || empty($_POST['reason'])) {
                echo "<script>
                    var reason = prompt('Nyatakan sebab keahlian tidak lengkap:');
                    if (reason === null || reason.trim() === '') {
                        alert('Reason is required!');
                        window.location.href = 'terminatelist.php';
                    } else {
                        document.getElementById('reasonInput').value = reason;
                        document.getElementById('batchRejectForm').submit();
                    }
                </script>";
                exit;
            }

            $reason = mysqli_real_escape_string($con, $_POST['reason']);

            // Retrieve email from users table
            $getEmailQuery = "SELECT u.email, u.firstName, u.lastName FROM users u 
                              JOIN applicant a ON a.email = u.email 
                              WHERE a.staffNo = '$staffNo'";
            $emailResult = mysqli_query($con, $getEmailQuery);

            if ($emailResult && mysqli_num_rows($emailResult) > 0) {
                $emailRow = mysqli_fetch_assoc($emailResult);
                $applicantEmail = trim($emailRow['email']);
                $applicantName = $emailRow['firstName'] . ' ' . $emailRow['lastName'];

                // Insert feedback
                $insertFeedbackQuery = "INSERT INTO alkApplicationFeedback (email, reason, dateGiven) VALUES ('$applicantEmail', '$reason', CURDATE())";
                mysqli_query($con, $insertFeedbackQuery);

                // Send email
                $emailSubject = 'Maklumbalas Keahlian';
                $emailBody = "<p>Salam sejahtera, $applicantName.</p>
                              <p>Permohonan keahlian anda telah ditolak kerana:</p>
                              <blockquote>$reason</blockquote>
                              <p>Sila hubungi pihak koperasi untuk maklumat lanjut.</p>";
                sendEmail($applicantEmail, $applicantName, $emailSubject, $emailBody);
            }

            // Update membershipend table
            $sql = "UPDATE membershipend 
                    SET status = $status, 
                        approveDate = CURDATE(), 
                        alkStaffNo = '$alkStaffNo' 
                    WHERE staffNo = '$staffNo'";
            mysqli_query($con, $sql);
        }

        echo "<script>alert('Selected applications have been rejected.'); window.location.href='terminatelist.php';</script>";
        exit;
    }
}

// Validate required GET parameters for single action
if (!isset($_GET['staffNo'], $_GET['action'])) {
    die("Error: Missing required parameters (staffNo or action).");
}

$staffNo = mysqli_real_escape_string($con, $_GET['staffNo']);
$action = $_GET['action'];
$status = null;
$alkStaffNo = null;
$approvalDate = date('Y-m-d'); // Set approvalDate to today’s date

// Ask for alkStaffNo first if action is reject
if ($action === 'reject' && !isset($_GET['alkStaffNo'])) {
    echo "<script>
        var alkStaffNo = prompt('Masukkan No Staf ALK yang menyemak:');
        if (alkStaffNo === null || alkStaffNo.trim() === '') {
            alert('No Staf ALK diperlukan!');
            window.location.href = 'terminatelist.php';
        } else {
            window.location.href = 'terminatelistprocess.php?staffNo=$staffNo&action=$action&alkStaffNo=' + encodeURIComponent(alkStaffNo);
        }
    </script>";
    exit;
}

// Check if alkStaffNo exists in the alk table
$alkStaffNo = mysqli_real_escape_string($con, $_GET['alkStaffNo']);
$checkAlkQuery = "SELECT staffNo FROM alk WHERE staffNo = '$alkStaffNo'";
$checkAlkResult = mysqli_query($con, $checkAlkQuery);

if (!$checkAlkResult || mysqli_num_rows($checkAlkResult) == 0) {
    echo "<script>
        alert('Error: The entered Alk Staff No ($alkStaffNo) does not exist in the system.');
        window.location.href = 'terminatelist.php';
    </script>";
    exit;
}

// Now, prompt for reason if action is reject and reason is not set
if ($action === 'reject' && !isset($_GET['reason'])) {
    echo "<script>
        var reason = prompt('Nyatakan sebab keahlian tidak lengkap:');
        if (reason === null || reason.trim() === '') {
            alert('Reason is required!');
            window.location.href = 'terminatelist.php';
        } else {
            window.location.href = 'terminatelistprocess.php?staffNo=$staffNo&action=$action&alkStaffNo=$alkStaffNo&reason=' + encodeURIComponent(reason);
        }
    </script>";
    exit;
}

// Set status and handle reject reason
if ($action === 'approve') {
    $status = 2; // Approved
    $membershipStatus = 6;
} elseif ($action === 'reject') {
    $status = 3; // Rejected
    $reason = mysqli_real_escape_string($con, $_GET['reason']);

    // Retrieve email from users table
    $getEmailQuery = "SELECT u.email, u.firstName, u.lastName FROM users u 
                      JOIN applicant a ON a.email = u.email 
                      WHERE a.staffNo = '$staffNo'";
    $emailResult = mysqli_query($con, $getEmailQuery);

    if ($emailResult && mysqli_num_rows($emailResult) > 0) {
        $emailRow = mysqli_fetch_assoc($emailResult);
        $applicantEmail = trim($emailRow['email']);
        $applicantName = $emailRow['firstName'] . ' ' . $emailRow['lastName'];

        // Insert feedback
        $insertFeedbackQuery = "INSERT INTO alkApplicationFeedback (email, reason, dateGiven) VALUES ('$applicantEmail', '$reason', CURDATE())";
        mysqli_query($con, $insertFeedbackQuery);

        // Send email
        $emailSubject = 'Maklumbalas Keahlian';
        $emailBody = "<p>Salam sejahtera, $applicantName.</p>
                      <p>Permohonan keahlian anda telah ditolak kerana:</p>
                      <blockquote>$reason</blockquote>
                      <p>Sila hubungi pihak koperasi untuk maklumat lanjut.</p>";
        sendEmail($applicantEmail, $applicantName, $emailSubject, $emailBody);
    }
}

// Update membershipend table
$sql = "UPDATE membershipend SET status = $status, approveDate = CURDATE(), alkStaffNo = '$alkStaffNo' WHERE staffNo = '$staffNo'";
mysqli_query($con, $sql);

if (mysqli_query($con, $sql)) {

    if($status === 2){
    $membershipSql = "UPDATE membership 
        SET membershipStatus = $membershipStatus
        WHERE staffNo = '$staffNo'";

    if (!mysqli_query($con, $membershipSql)) {
            error_log("SQL Error (Membership Update): " . mysqli_error($con), 0);
            echo "<script type='text/javascript'>
                    alert('Error updating membership status: " . mysqli_error($con) . "');
                    window.location.href = 'terminatelist.php';
                  </script>";
            exit();
        }
    }

    echo "<script type='text/javascript'>
            alert('Status updated successfully.');
            window.location.href = 'terminatelist.php';
          </script>";
}

mysqli_close($con);
?>
