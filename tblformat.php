<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zone Data Table</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        .vertical-align-middle {
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>Parameter</th>
                <th>Specified Value</th>
                <th>STD</th>
                <th>UUC</th>
                <th>Error</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td rowspan="3" class="vertical-align-middle">Temperature</td>
                <td>-100</td>
                <td>100.00</td>
                <td>100.11</td>
                <td>0.11</td>
            </tr>
            <tr>
                <td>0</td>
                <td>0.00</td>
                <td>0.01</td>
                <td>0.01</td>
            </tr>
            <tr>
                <td>100</td>
                <td>99.991</td>
                <td>100.010</td>
                <td>-0.019</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
