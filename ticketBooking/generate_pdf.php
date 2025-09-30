<?php
    session_start();
    $trainNumber = $_SESSION['train_number'];
    $departureTime = $_SESSION['departure_time'];
    $arrivalTime = $_SESSION['arrival_time'];
    //$availableSeats = $_GET['available_seats'];
    
    // Get the username of the user accessing the script
    $username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Unknown';
    
    date_default_timezone_set('Asia/Kolkata');
    // Get the current date and time
    $currentDateTime = date('Y-m-d H:i:s');
    
    // Generate ticket PDF using TCPDF
    require_once('TCPDF-main/tcpdf.php');
    
    // Clear any existing output
    ob_clean();
    
    // Extend TCPDF
    class MyPDF extends TCPDF {
        public function Header() {
            $this->SetFont('helvetica', 'B', 14);
            $this->Cell(0, 10, 'Indian Railways Ticket', 0, false, 'C', 0, '', 0, false, 'M', 'M');
            $this->Ln(10);
        }
    }
    
    // Create new PDF document
    $pdf = new MyPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetTitle('Indian Railways Ticket');
    $pdf->SetMargins(10, 10, 10);
    $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
    $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
    $pdf->SetAutoPageBreak(TRUE, 10);
    $pdf->SetFont('helvetica', '', 12);
    
    // Add a page
    $pdf->AddPage();
    
    // Content
    $pdf->Cell(0, 10, "Username: $username", 0, true);
    $pdf->Cell(0, 10, "Date and Time: $currentDateTime", 0, true);
    $pdf->Cell(0, 10, "Train Number: $trainNumber", 0, true);
    $pdf->Cell(0, 10, "Departure Time: $departureTime", 0, true);
    $pdf->Cell(0, 10, "Arrival Time: $arrivalTime", 0, true);
    //$pdf->Cell(0, 10, "Available Seats: $availableSeats", 0, true);
    
    // Output PDF
    $pdf->Output('ticket.pdf', 'D');
    

    ?>