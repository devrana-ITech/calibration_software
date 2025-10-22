<?php
// Define some content for the second table
$pdf->SetFont('helvetica', '', 10);

// Create a more complex HTML table with styles
$html = '
<table border="1" cellpadding="5">
    <thead>
        <tr style="background-color:#f2f2f2;">
            <th style="color: #ff0000;"><b>Item</b></th>
            <th style="color: #00ff00;"><b>Description</b></th>
            <th style="color: #0000ff;"><b>Price</b></th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Item 1</td>
            <td>First item description</td>
            <td>$10.00</td>
        </tr>
        <tr>
            <td>Item 2</td>
            <td>Second item description</td>
            <td>$20.00</td>
        </tr>
    </tbody>
</table>
';

// Output the HTML content for the second table
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Ln(10); // Add a line break after the table
?>
