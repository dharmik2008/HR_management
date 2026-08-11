<?php
require_once __DIR__ . '/../backend/bootstrap.php';
Auth::requireAdmin();

$empModel = new EmployeeModel($db);
$employees = $empModel->getAllEmployees(1000); // Get all for report
$companyName = "HELIX HRMS";

// Calculate stats
$totalMonthly = 0;
foreach ($employees as $emp) {
    $totalMonthly += $emp['Salary'] ?? 0;
}
$totalAnnual = $totalMonthly * 12;
$avgMonthly = count($employees) > 0 ? $totalMonthly / count($employees) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../assets/HELIX.png">
    <title>Payroll Report - <?php echo date('Y-m-d'); ?></title>
    <style>
        body { font-family: 'Inter', sans-serif; color: #333; line-height: 1.5; margin: 40px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #eee; padding-bottom: 20px; }
        .logo { height: 50px; margin-bottom: 10px; }
        .title { font-size: 24px; font-weight: bold; color: #764ba2; margin-bottom: 5px; }
        .subtitle { color: #666; font-size: 14px; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 30px; }
        .stat-card { background: #f8fafc; border: 1px solid #e5e7eb; padding: 15px; border-radius: 10px; text-align: center; }
        .stat-value { font-size: 20px; font-weight: bold; color: #764ba2; }
        .stat-label { font-size: 10px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 11px; }
        th { background: #764ba2 !important; color: white !important; padding: 12px 10px; text-align: left; -webkit-print-color-adjust: exact; }
        td { padding: 10px; border-bottom: 1px solid #eee; vertical-align: middle; }
        tr:nth-child(even) { background: #f9f9f9; }
        
        .currency { font-family: 'Courier New', monospace; font-weight: bold; }
        .footer { margin-top: 50px; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 20px; }
        
        @media print {
            body { margin: 20px; }
            .no-print { display: none; }
        }

        .action-bar { margin: 20px; display: flex; justify-content: flex-end; gap: 10px; }
        .btn { padding: 10px 20px; border-radius: 6px; border: none; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-size: 14px; }
        .btn-primary { background: #764ba2; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</head>
<body>
    <div class="action-bar no-print">
        <a href="payroll.php" class="btn btn-secondary">Back</a>
        <button onclick="downloadPDF()" class="btn btn-danger">Download PDF</button>
        <button onclick="window.print()" class="btn btn-primary">Print Report</button>
    </div>

    <div id="reportContent">
        <div class="header">
            <img src="../assets/HELIX.png" alt="Logo" class="logo">
            <div class="title"><?php echo $companyName; ?></div>
            <div class="subtitle">Complete Payroll Summary Report</div>
            <div style="font-size: 12px; color: #999; margin-top: 5px;">Generated on <?php echo date('d M Y, h:i A'); ?></div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">₹<?php echo number_format($totalMonthly, 2); ?></div>
                <div class="stat-label">Total Monthly Payroll</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">₹<?php echo number_format($totalAnnual, 2); ?></div>
                <div class="stat-label">Estimated Annual Budget</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">₹<?php echo number_format($avgMonthly, 2); ?></div>
                <div class="stat-label">Average Employee Salary</div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 10%;">ID</th>
                    <th style="width: 30%;">Employee Name</th>
                    <th style="width: 25%;">Email</th>
                    <th style="width: 17%;">Monthly (INR)</th>
                    <th style="width: 18%;">Annual (INR)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($employees as $emp): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($emp['Emp_code']); ?></strong></td>
                    <td><?php echo htmlspecialchars($emp['Emp_firstName'] . ' ' . $emp['Emp_lastName']); ?></td>
                    <td><?php echo htmlspecialchars($emp['Emp_email']); ?></td>
                    <td class="currency">₹<?php echo number_format($emp['Salary'] ?? 0, 2); ?></td>
                    <td class="currency">₹<?php echo number_format(($emp['Salary'] ?? 0) * 12, 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="background: #f1f5f9; font-weight: bold;">
                    <td colspan="3" style="text-align: right; padding: 15px;">TOTAL PAYROLL EXPENDITURE:</td>
                    <td class="currency">₹<?php echo number_format($totalMonthly, 2); ?></td>
                    <td class="currency">₹<?php echo number_format($totalAnnual, 2); ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="footer">
            Confidential Payroll Report - Distributed to Authorized Personnel Only<br>
            © <?php echo date('Y'); ?> <?php echo $companyName; ?>
        </div>
    </div>

    <script>
        function downloadPDF() {
            const element = document.getElementById('reportContent');
            const opt = {
                margin:       10,
                filename:     'payroll_report_<?php echo date('Y-m-d'); ?>.pdf',
                image:        { type: 'jpeg', quality: 1.0 },
                html2canvas:  { scale: 2, useCORS: true },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        }

        window.onload = function() {
            if(window.location.search.includes('auto=1')) {
                downloadPDF();
            }
        };
    </script>
</body>
</html>
