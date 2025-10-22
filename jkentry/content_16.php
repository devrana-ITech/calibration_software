<?php
// Define some content for the third table
$pdf->SetFont('helvetica', '', 10);

// Create a complex HTML table with merged cells
$html = '
<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th colspan="3" style="background-color:#cccccc;"><b>Complex Table Header</b></th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td rowspan="2">Row 1, Col 1 (merged with Row 2)</td>
            <td>Row 1, Col 2</td>
            <td>Row 1, Col 3</td>
        </tr>
        <tr>
            <td colspan="2">Row 2, Col 2 and Col 3 (merged)</td>
        </tr>
        <tr>
            <td>Row 3, Col 1</td>
            <td>Row 3, Col 2</td>
            <td>Row 3, Col 3</td>
        </tr>
    </tbody>
</table>
';

// Output the HTML content for the third table
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Ln(10); // Add a line break after the table
?>
