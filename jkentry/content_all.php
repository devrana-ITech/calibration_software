<?php
// Assuming $id is passed to this script dynamically from the main.php loop
global $conn; // Use the global connection object
$order_child_no = $id; // or use the appropriate logic to determine $order_child_no

// SQL query to fetch the data
$sql = "
    SELECT 
        format((vrdt.avg_std - eeu.error2), length(substring_index(eeu.`resolution`,'.',-1))) as std_value, 
        format(vrdt.avg_uuc, length(substring_index(vrdt.`resolution`,'.',-1))) as uuc_value, 
        format((vrdt.avg_uuc - round((vrdt.avg_std - eeu.error2), length(substring_index(eeu.`resolution`,'.',-1)))), length(substring_index(eeu.`resolution`,'.',-1))) as error, 
        eeu.`exp_uncert`
    FROM 
        `error_exp_uncert` eeu, view_raw_data_t vrdt
    WHERE 
        eeu.`order_child_no` = $id AND
        eeu.std_e_id = vrdt.std_e_id AND
        eeu.id = vrdt.id AND
        eeu.specified_value = vrdt.spec_Value AND
        eeu.`order_child_no` = $id
    ORDER BY vrdt.id
";

$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}

// Check if any data was returned
if ($result->num_rows > 0) {
    // Start building the HTML table content
    $pdf->SetFont('helvetica', '', 10);

    // Start the table
    $html = '<table border="1" cellpadding="5">
                <thead>
                    <tr>
                        <th><b>Std Value</b></th>
                        <th><b>UUC Value</b></th>
                        <th><b>Error</b></th>
                        <th><b>Exp Uncert</b></th>
                    </tr>
                </thead>
                <tbody>';

    // Fetch the rows
    while ($row = $result->fetch_assoc()) {
        $html .= '<tr>
                    <td>' . $row['std_value'] . '</td>
                    <td>' . $row['uuc_value'] . '</td>
                    <td>' . $row['error'] . '</td>
                    <td>' . $row['exp_uncert'] . '</td>
                  </tr>';
    }

    // Close the table
    $html .= '</tbody></table>';

    // Output the HTML content for the table
    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Ln(10); // Add a line break after the table

} else {
    // No data found for the given $order_child_no
    $pdf->SetFont('helvetica', '', 12);
    $pdf->Write(0, 'No data available for this section.', '', 0, 'L', true, 0, false, false, 0);
}
?>
