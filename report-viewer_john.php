
<?php
// Get name and age from URL parameters
$cusID = isset($_GET['cusID']) ? $_GET['cusID'] : '245';
$work_order_id = isset($_GET['work_order_id']) ? $_GET['work_order_id'] : '363';
$uuc = isset($_GET['uuc']) ? $_GET['uuc'] : '1499';
$id = isset($_GET['id']) ? $_GET['id'] : '1403';

// Sanitize the input to prevent XSS attacks
$cusID = htmlspecialchars($cusID);
$work_order_id = htmlspecialchars($work_order_id);
$uuc = htmlspecialchars($uuc);
$id = htmlspecialchars($id);
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Viewer</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .header {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            padding: 0.5rem 0;
            margin-bottom: 0.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
            border: none;
            margin-bottom: 2rem;
        }
        .card-header {
            background: linear-gradient(120deg, #fdfbfb 0%, #ebedee 100%);
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            font-weight: 600;
            font-size: 1.2rem;
            padding: 1rem 1.5rem;
            border-radius: 12px 12px 0 0 !important;
        }
        .card-body {
            padding: 0.5rem;
        }
        .pdf-container {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
        }
        .alert-pdf {
            background-color: #e9f7fe;
            border-left: 4px solid #2196F3;
            border-radius: 4px;
            padding: 12px 15px;
            margin-top: 15px;
        }
        .footer {
            background-color: #343a40;
            color: white;
            padding: 1.5rem 0;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header class="header text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">Report Viewer</h1>
            <p class="lead">View and access important documents and reports</p>
        </div>
    </header>

    <!-- Main Content Section -->
    <section class="page mt-4 mb-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-header">
                        </div>
                        <div class="card-body">
                            <!-- <div class="card-text"> -->
                                <!-- <p></p> -->
                            <!--</div> -->
                            
                            <!-- PDF Viewer -->
                            <div class="pdf-container mt-4">
                                <object data="https://tgn24.com/tucal/calibration_report_by_equipment_child_pdf_new_format_2025.php?cusID=<?php echo $cusID; ?>&work_order_id=<?php echo $work_order_id; ?>&uuc=<?php echo $uuc; ?>&id=<?php echo $id; ?>" type="application/pdf" width="100%" height="600px">
                                    <div class="alert-pdf">
                                        <p>Your browser doesn't support embedded PDFs. Please download the PDF to view it: 
                                            <a href="https://tgn24.com/tucal/calibration_report_by_equipment_child_pdf_new_format_2025.php?cusID=245&work_order_id=363&uuc=1499&id=1403" class="btn btn-sm btn-primary ms-2">
                                                Download PDF
                                            </a>
                                        </p>
                                    </div>
                                </object>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer text-center">
        <div class="container">
            <p>© <?php echo date("Y"); ?> Report Viewer System. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>