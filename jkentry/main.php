<?php
require_once(__DIR__ . '/tcpdf/tcpdf.php');  // Ensure the correct path to TCPDF

// Step 1: Database connection
$servername = "localhost";
$username = "tgn24_tucyl";
$password = "{a7Sx.#Mr2%*";
$dbname = "tgn24_tucyl";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Step 2: Get 'work_order_id' from the URL
$work_order_id = isset($_GET['work_order_id']) ? $_GET['work_order_id'] : die('work_order_id is not set in the URL');

// Step 3: Fetch 'id' from 'work_order_child' table
//$query = "SELECT id FROM work_order_child WHERE work_order_id = '$work_order_id'";

$query = "SELECT * FROM `work_order_chd` where order_mst_id= '$work_order_id'";
$result = $conn->query($query);

if (!$result) {
    die("Query failed: " . $conn->error);
}

// Step 4: Create a new PDF document
$pdf = new TCPDF();

// Set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('John Doe');
$pdf->SetTitle('TCPDF Example');
$pdf->SetSubject('TCPDF Tutorial');
$pdf->SetKeywords('TCPDF, PDF, example, test, guide');

// Add a page
$pdf->AddPage();

// Include header
include('header.php');

// Step 5: Loop through the result set and dynamically include content files
while ($row = $result->fetch_assoc()) {
    $id = $row['service_id'];
    
    // Construct the file name based on the current ID
    $fileName = "content_$id.php";
    
    
    // Check if the file exists before including to avoid errors
    if (file_exists($fileName)) {
        include($fileName);
    } else {
        // Optionally handle the case where the file does not exist
        echo "File $fileName does not exist.";
    }
}

// Include footer
include('footer.php');

// Close the database connection
$conn->close();

// Output the PDF document
$pdf->Output('example.pdf', 'I');
?>
