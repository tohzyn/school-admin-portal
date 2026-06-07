<?php

// Include the main TCPDF library (search for installation path).
require_once('tcpdf.php');


// Extend the TCPDF class to create custom Header and Footer
class MYPDF extends TCPDF {

	//Page header
	public function Header() {
		// Logo
		$image_file = K_PATH_IMAGES.'mainlogo.jpg';
		$this->Image($image_file, 10, 10, 30, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
		// Set font
		$this->setFont('helvetica', 'B', 20);
		// Title
		$this->Cell(0, 15, 'FULLSTATURE INTL. SCHOOL', 0, true, 'C', 0, '', 0, false, 'M', 'M');
		$this->Ln(0);
		$this->setFont('helvetica', 'B', 10);
		$this->Cell(0, 15, 'Address: off ode aye road, okitipupa, ondo state', 0, true, 'R', 0, '', 0, false, 'M', 'M');
		$this->Ln(0);
		$this->Cell(0, 15, 'Contact: 090-233-72442', 0, true, 'R', 0, '', 0, false, 'M', 'M');
		$this->Ln(0);
		$this->Cell(0, 15, 'E-mail: fusis@gmail.com', 0, true, 'R', 0, '', 0, false, 'M', 'M');
		$this->Ln(0);
		$style2 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
		$this->Line(5, 40, 200, 40, $style2);

		$this->Ln(0);

	}

	// Page footer
	public function Footer() {
		// Position at 15 mm from bottom
		$this->setY(-15);
		// Set font
		$this->setFont('helvetica', 'I', 8);
		// Page number
		$style2 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));

		

		$this->Cell(0, 10, 'Generated @ '. date('d-m-Y H:i:s'), 'T', false, 'L', 0, '', 0, false, 'T', 'M');
		$this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 'T', false, 'R', 0, '', 0, false, 'T', 'M');
	}
}

// create new PDF document
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set document information
$pdf->setCreator(PDF_CREATOR);
$pdf->setAuthor('OLuwatosin');
$pdf->setTitle('Payment receipt for Transaction');
$pdf->setSubject('Payment Receipt');
$pdf->setKeywords('Payment, PDF, Receipt, Transaction, Fee');

// set default header data
$pdf->setHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

// set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// set default monospaced font
$pdf->setDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
$pdf->setMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->setHeaderMargin(PDF_MARGIN_HEADER);
$pdf->setFooterMargin(PDF_MARGIN_FOOTER);

// set auto page breaks
$pdf->setAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
	require_once(dirname(__FILE__).'/lang/eng.php');
	$pdf->setLanguageArray($l);
}

// ---------------------------------------------------------
$pageW = $pdf->getPageWidth();
$pageH = $pdf->getPageHeight();

$x = ($pageW - 60)/2;
$y = ($pageH - 60)/2;
// set font
$pdf->setFont('freeserif', 'BI', 14);

// add a page
$pdf->AddPage();
// draw jpeg image
$pdf->setAlpha(0.5);
$pdf->Image(K_PATH_IMAGES.'mainlogo.jpg', $x, $y, 80, 80, '', '', '', false, 72, false, false, 0);

// restore full opacity
$pdf->setAlpha(1);

// restore full opacity
$pdf->setAlpha(1);
$pdf->Ln(30);

// set some text to print
$txt = <<<EOD
Transction Payment Receipt
EOD;

// print a block of text using Write()
$pdf->Write(0, $txt, '', 0, 'C', true, 0, false, false, 0);
$pdf->Ln(15);
// ---------------------------------------------------------
$pdf->setFont('courier', 'B', 11);
// this will be the payment details listing section
$customerDetails = '
<div>Student Name: Omoge Oluwatosin</div>
<div>Class: SS2</div>
<div>Transaction ID: fusis-9000202000200</div>
<div>Payment Description: School fees payment</div>
<div>Date: 2024-06-07 20:10</div>
';
$pdf->writeHTML($customerDetails, true, false, false, false,'L');

// this will contain payment infos

$pdf->Ln(5);

$pdf->setLineStyle(array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0)));
$pdf->setFillColor(255,255,0);
$pdf->setTextColor(0,0,0);

$pdf->setFont('pdfacourier', 'BI', 12);
// table headers 
$pdf->MultiCell(60, 5, 'Description', 1, 'C', false, 0);

$pdf->MultiCell(40, 5, 'Amounts', 1, 'C', false, 1);

$pdf->setFont('pdfacourier', 'B', 11);
// table body

// row1 
$pdf->MultiCell(60, 5, 'Total Amount', 1, 'C', false, 0);

$pdf->MultiCell(40, 5, '20,000', 1, 'C', false, 1);

// row2 

$pdf->MultiCell(60, 5, 'Paid Amount', 1, 'C', false, 0);

$pdf->MultiCell(40, 5, '10,000', 1, 'C', false, 1);

// row3

$pdf->MultiCell(60, 5, 'Outstanding Amount', 1, 'C', false, 0);

$pdf->MultiCell(40, 5, '10,000', 1, 'C', false, 1);




$pdf->Ln(20);
$pdf->MultiCell(60, 5, 'Admin Signatures:', 0, 'R', false, 0);

$pdf->MultiCell(40, 5, '', 'B', 'C', false, 1);

//Close and output PDF document
$pdf->Output('payment_receipt_2.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+
