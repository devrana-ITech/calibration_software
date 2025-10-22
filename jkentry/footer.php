



<?php

//$pdf->Cell(0, 10, 'House 2, Road 7/A, Sector 5, Uttara, Dhaka - 1230, Bangladesh', 0, false, 'C', 0, '', 0, false, 'T', 'M');
$pdf->SetY(-15);
$pdf->SetFont('helvetica', 'I', 8);
$pdf->Cell(0, 10, 'Page '.$pdf->getAliasNumPage().' of '.$pdf->getAliasNbPages(), 0, 0, 'C');
?>
