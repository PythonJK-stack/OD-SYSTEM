<?php
require('tcpdf/tcpdf.php');

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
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

    // Basic validation
    if (empty($studentName) || empty($regNo) || empty($Year) || empty($Department) || empty($Section) || empty($date1) || empty($date) || empty($reason) || empty($Location)) {
        die("All fields are required!");
    }
    if ($reason === 'Other' && empty($otherReason)) {
        die("Please specify the other reason!");
    }

    // Create PDF
    $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', true);
    $pdf->SetTitle('ON DUTY LETTER');
    $pdf->AddPage();
    $pdf->SetFont('times', '', 16);

    // Header
    $html = '<div style="text-align:center;"><h1>ON DUTY LETTER</h1></div>';
    $pdf->writeHTML($html, true, false, false, false, '');

    // Format dates
    $date1Formatted = date('F j, Y', strtotime($date1));
    $dateFormatted = date('F j, Y', strtotime($date));

    // Letter content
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

    // Output PDF for download
    $pdfFileName = preg_replace('/[^A-Za-z0-9\-]/', '_', $studentName) . '-' . $regNo . '-od.pdf';
    $pdf->Output($pdfFileName, 'D');
} else {
    echo "Form submission error!";
}
?>