<?php
require('tcpdf/tcpdf.php');
require 'vendor/autoload.php'; // For PHPMailer
use PHPMailer\PHPMailer\PHPMailer;

session_start();

// Validate CSRF token
if (!isset($_POST['token']) || $_POST['token'] !== $_SESSION['token']) {
    die(json_encode(['success' => false, 'message' => 'Invalid CSRF token']));
}

// Database connection
try {
    $dsn = 'mysql:host=localhost;dbname=od_system';
    $username = 'root';
    $password = '';
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]));
}

// Retrieve and validate form data
$studentName = isset($_POST['studentName']) ? htmlspecialchars(trim($_POST['studentName'])) : '';
$regNo = isset($_POST['regNo']) ? htmlspecialchars(trim($_POST['regNo'])) : '';
$Year = isset($_POST['Year']) ? (int)$_POST['Year'] : '';
$Department = isset($_POST['Department']) ? htmlspecialchars(trim($_POST['Department'])) : '';
$Section = isset($_POST['Section']) ? htmlspecialchars(trim($_POST['Section'])) : '';
$date = isset($_POST['date']) ? $_POST['date'] : '';
$date1 = isset($_POST['date1']) ? $_POST['date1'] : '';
$reason = isset($_POST['reason']) ? htmlspecialchars(trim($_POST['reason'])) : '';
$Location = isset($_POST['Location']) ? htmlspecialchars(trim($_POST['Location'])) : '';
$otherReason = isset($_POST['otherReason']) ? htmlspecialchars(trim($_POST['otherReason'])) : '';

if (empty($studentName) || empty($regNo) || empty($Year) || empty($Department) || empty($Section) || empty($date1) || empty($date) || empty($reason) || empty($Location)) {
    die(json_encode(['success' => false, 'message' => 'All fields are required']));
}
if ($reason === 'Other' && empty($otherReason)) {
    die(json_encode(['success' => false, 'message' => 'Please specify the other reason']));
}

// Store data in database
try {
    $stmt = $pdo->prepare("INSERT INTO od_requests (student_name, reg_no, year, department, section, date_applied, date_od, reason, other_reason, location, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
    $stmt->execute([$studentName, $regNo, $Year, $Department, $Section, $date1, $date, $reason, $otherReason, $Location]);
    $requestId = $pdo->lastInsertId();
} catch (PDOException $e) {
    die(json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]));
}

// Generate PDF
$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', true);
$pdf->SetTitle('ON DUTY LETTER');
$pdf->AddPage();
$pdf->SetFont('times', '', 16);

$html = '<div style="text-align:center;"><h1>ON DUTY LETTER</h1></div>';
$pdf->writeHTML($html, true, false, false, false, '');

$date1Formatted = date('F j, Y', strtotime($date1));
$dateFormatted = date('F j, Y', strtotime($date));

$pdf->writeHTML("
    <style>*{text-align: left;}</style>
    <p>
        $studentName ($regNo)<br>
        $Year year $Department-$Section section<br>
        Adhiyamaan College of Engineering(Autonomous)<br>
        Hosur-635109
    </p>
    <p>$date1Formatted</p>
    <p>
        Head of the Department<br>
        Department of $Department<br>
        Adhiyamaan College of Engineering(Autonomous)<br>
        Hosur-635109
    </p>
    <p><b>RESPECTED MADAM/SIR,</b><br></p>
    <p><b>Sub:</b> Requesting for On-duty</p>
    <p>
        As I am going to participate in <b>$reason</b>" . ($reason === 'Other' ? " ($otherReason)" : "") . " which is going to be held on <b>$dateFormatted</b> at <b>$Location</b>. 
        So please kindly provide on-duty for <b>$dateFormatted</b>. Do kindly oblige.<br><br>
        Thanking you,<br><br>
        <b>Yours faithfully</b><br>
        $studentName
    </p>
");

$pdf->writeHTMLCell(0, '', '', '', ' ', 0, 1, false, true, 'L');
$pdf->Cell(0, 40, 'TUTOR SIGN:', 0, 0, 'L', 0, false, false, false, 'T');
$pdf->Cell(0, 40, 'HOD SIGN:', 0, 1, 'R', 0, false, false, false, 'T');

// Save PDF
$pdfDir = 'documents';
if (!is_dir($pdfDir)) {
    mkdir($pdfDir, 0777, true);
}
$pdfFileName = preg_replace('/[^A-Za-z0-9\-]/', '_', $studentName) . '-' . $regNo . '-od.pdf';
$pdfPath = "$pdfDir/$pdfFileName";
$pdf->Output($pdfPath, 'F');

// Update database with PDF path
$stmt = $pdo->prepare("UPDATE od_requests SET pdf_path = ? WHERE id = ?");
$stmt->execute([$pdfPath, $requestId]);

// Send email to Tutor (example)
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'your-email@gmail.com'; // Replace with your Gmail
    $mail->Password = 'your-app-password'; // Replace with your Gmail App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = 465;

    $mail->setFrom('your-email@gmail.com', 'OD System');
    $mail->addAddress('tutor-email@example.com'); // Replace with Tutor's email
    $mail->addAttachment($pdfPath);

    $mail->isHTML(true);
    $mail->Subject = 'New OD Request from ' . $studentName;
    $mail->Body = "A new OD request has been submitted by $studentName ($regNo). Please review the attached PDF.";
    $mail->send();
} catch (Exception $e) {
    // Handle email error silently or log it
}

// Return success response
echo json_encode(['success' => true, 'message' => 'OD request submitted successfully']);
?>