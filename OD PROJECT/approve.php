<?php
session_start();
require_once 'config.php';
require('tcpdf/tcpdf.php');
require 'vendor/autoload.php'; // PHPMailer

// Check if logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? '';
$role = $_GET['role'] ?? '';
$action = $_GET['action'] ?? '';
if (empty($id) || !in_array($role, ['Tutor', 'HOD']) || !in_array($action, ['approve', 'reject'])) {
    die("Invalid request!");
}

// Fetch request
$stmt = $pdo->prepare("SELECT * FROM od_requests WHERE id = ?");
$stmt->execute([$id]);
$request = $stmt->fetch();

if (!$request) {
    die("Request not found!");
}

// Update status
if ($role === 'Tutor' && !$request['tutor_approved_at']) {
    $status = ($action === 'approve') ? 'Pending HOD Approval' : 'Rejected';
    $stmt = $pdo->prepare("UPDATE od_requests SET tutor_approved_at = ?, status = ? WHERE id = ?");
    $stmt->execute([$action === 'approve' ? date('Y-m-d H:i:s') : null, $status, $id]);
    $nextRecipient = ($action === 'approve') ? 'hod_email@example.com' : $request['student_name'] . '@example.com';
} elseif ($role === 'HOD' && $request['tutor_approved_at'] && !$request['hod_approved_at']) {
    $status = ($action === 'approve') ? 'Approved' : 'Rejected';
    $stmt = $pdo->prepare("UPDATE od_requests SET hod_approved_at = ?, status = ? WHERE id = ?");
    $stmt->execute([$action === 'approve' ? date('Y-m-d H:i:s') : null, $status, $id]);
    $nextRecipient = $request['student_name'] . '@example.com';
} else {
    die("Invalid approval stage!");
}

// Regenerate PDF
$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', true);
$pdf->SetTitle('ON DUTY LETTER');
$pdf->AddPage();
$pdf->SetFont('times', '', 16);
$html = '<div style="text-align:center;"><h1>ON DUTY LETTER</h1></div>';
$pdf->writeHTML($html, true, false, false, false, '');
$date1Formatted = date('F j, Y', strtotime($request['date_applied']));
$dateFormatted = date('F j, Y', strtotime($request['date_od']));
$hodAddress = "Head of the Department<br>Department of {$request['department']}<br>Adhiyamaan College of Engineering(Autonomous)<br>Hosur-635109";
$statusText = $status;
$pdf->writeHTML("
    <style>*{text-align: left;}</style>
    <p>{$request['student_name']} ({$request['reg_no']})<br>{$request['year']} year {$request['department']}-{$request['section']} section<br>Adhiyamaan College of Engineering(Autonomous)<br>Hosur-635109</p>
    <p>$date1Formatted</p>
    <p>$hodAddress</p>
    <p><b>RESPECTED MADAM/SIR,</b><br></p>
    <p><b>Sub:</b> Requesting for On-duty</p>
    <p>As I am going to participate in <b>{$request['reason']}</b>" . (!empty($request['other_reason']) ? " ({$request['other_reason']})" : "") . " which is going to be held on <b>$dateFormatted</b> at <b>{$request['location']}</b>. So please kindly provide on-duty for <b>$dateFormatted</b>. Do kindly oblige.<br><br>Thanking you,<br><br><b>Yours faithfully</b><br>{$request['student_name']}</p>
    <p>Status: $statusText</p>
");
if ($role === 'Tutor' && $action === 'approve') {
    $pdf->Cell(0, 40, 'TUTOR SIGN: [Approved]', 0, 0, 'L', 0, false, false, false, 'T');
} elseif ($role === 'HOD' && $action === 'approve') {
    $pdf->Cell(0, 40, 'TUTOR SIGN: [Approved]', 0, 0, 'L', 0, false, false, false, 'T');
    $pdf->Cell(0, 40, 'HOD SIGN: [Approved]', 0, 1, 'R', 0, false, false, false, 'T');
}

if (!file_exists('documents')) mkdir('documents', 0777, true);
$pdf->Output($request['pdf_path'], 'F');

// Send email to next recipient
$mail = new PHPMailer\PHPMailer\PHPMailer();
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'your_email@gmail.com';
$mail->Password = 'your_app_password';
$mail->SMTPSecure = 'tls';
$mail->Port = 587;
$mail->setFrom('your_email@gmail.com', 'OD System');
$mail->addAddress($nextRecipient);
$mail->addAttachment($request['pdf_path']);
$mail->Subject = ($action === 'approve' && $role === 'Tutor') ? 'OD Request for HOD Approval' : "OD Request $status";
$mail->Body = "The OD request for {$request['student_name']} (ID: $id) is now $statusText. Please review or download the attached letter.";
$mail->send();

header("Location: admin.php");
exit;
?>