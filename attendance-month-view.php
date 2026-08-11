<?php
require_once __DIR__ . '/backend/bootstrap.php';
Auth::requireEmployee();

$empId = Session::getUserId();
$attendanceModel = new AttendanceModel($db);
$empModel = new EmployeeModel($db);

// Get employee data
$empData = $empModel->getEmployeeById($empId);
$profilePicUrl = getProfilePicUrl($empData['Profile_pic'] ?? null);

// Get month and year from GET or use current month/year
$month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');
$year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

// Calculate navigation
$prevMonth = $month - 1;
$prevYear = $year;
if ($prevMonth < 1) {
    $prevMonth = 12;
    $prevYear--;
}

$nextMonth = $month + 1;
$nextYear = $year;
if ($nextMonth > 12) {
    $nextMonth = 1;
    $nextYear++;
}

// Calendar calculations
$firstDayOfMonth = date('Y-m-d', strtotime("$year-$month-01"));
$daysInMonth = date('t', strtotime($firstDayOfMonth));
$startDayOfWeek = (int)date('w', strtotime($firstDayOfMonth)); // 0 (Sun) to 6 (Sat)
$monthName = date('F', strtotime($firstDayOfMonth));

// Fetch attendance data for the month
$startDate = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-01";
$endDate = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-$daysInMonth";
$attendanceRecords = $attendanceModel->getAttendanceByEmployee($empId, $startDate, $endDate);

// Fetch approved leaves for the month
$leaveModel = new LeaveModel($db);
$stmt = $db->prepare("SELECT * FROM Leaves WHERE Emp_id = ? AND Status = 'Approved' AND ((Start_date BETWEEN ? AND ?) OR (End_date BETWEEN ? AND ?))");
$stmt->execute([$empId, $startDate, $endDate, $startDate, $endDate]);
$leaves = $stmt->fetchAll();

$attendanceMap = [];
foreach ($attendanceRecords as $record) {
    $attendanceMap[$record['Date']] = $record['Status'];
}

// Add leaves to the map
foreach ($leaves as $leave) {
    $start = strtotime($leave['Start_date']);
    $end = strtotime($leave['End_date']);
    
    for ($current = $start; $current <= $end; $current += 86400) {
        $dateStr = date('Y-m-d', $current);
        // Only add if no attendance record already exists for that day
        if (!isset($attendanceMap[$dateStr])) {
            $attendanceMap[$dateStr] = 'Leave';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="assets/HELIX.png">
    <title>Attendance Month View | HRMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/dark-mode.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: "Inter", system-ui, -apple-system, sans-serif; }
        .sidebar { min-height: 100vh; background: #ffffff; color: #0f172a; display: flex; flex-direction: column; gap: 1.5rem; border-right: 1px solid #e5e7f0; }
        .sidebar a { color: #0f172a; text-decoration: none; }
        .sidebar a.active, .sidebar a:hover { color: #0d6efd; }
        .card { border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-radius: 16px; }
        .nav-pill { display: flex; align-items: center; gap: 0.65rem; padding: 0.7rem 0.9rem; border-radius: 12px; font-weight: 600; color: #0f172a; transition: 0.2s ease; }
        .nav-pill i { font-size: 1.05rem; opacity: 0.9; color: #0d6efd; }
        .nav-pill:hover { background: #e7f1ff; color: #0d6efd; }
        .nav-pill.active { background: #e7f1ff; color: #0d6efd; box-shadow: 0 10px 25px rgba(13,110,253,0.15); }

        /* Calendar Styles */
        .calendar-container {
            max-width: 500px;
            margin: 0 auto;
        }
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 15px;
            background: #bdbdbd;
            border-radius: 12px 12px 0 0;
        }
        .calendar-header h2 {
            margin: 0;
            font-size: 1.1rem;
            color: #333;
            font-weight: 700;
        }
        .calendar-header .btn-nav {
            background: none;
            border: none;
            font-size: 1rem;
            color: #000;
            font-weight: bold;
            padding: 0 8px;
            text-decoration: none;
        }
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            border-left: 1px solid #dee2e6;
            border-top: 1px solid #dee2e6;
            background: #fff;
        }
        .calendar-day-header {
            background: #ffffff;
            padding: 6px;
            text-align: center;
            font-weight: 700;
            color: #333;
            border-right: 1px solid #dee2e6;
            border-bottom: 1px solid #dee2e6;
            font-size: 0.75rem;
        }
        .calendar-day {
            background: #ffffff;
            aspect-ratio: 1.5/1;
            padding: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            border-right: 1px solid #dee2e6;
            border-bottom: 1px solid #dee2e6;
            transition: all 0.2s ease;
        }
        .calendar-day.empty {
            background: #fff;
        }
        .day-number {
            font-size: 0.85rem;
            font-weight: 400;
            color: #333;
            z-index: 2;
        }
        
        .status-present { background-color: #4CAF93; color: white; } /* Teal like image */
        .status-absent { background-color: #F86262; color: white; } /* Red like image */
        .status-wfh { background-color: #FFA726; color: white; }
        .status-leave { background-color: #29B6F6; color: white; }
        
        .calendar-day.has-status .day-number {
            color: white;
            font-weight: 500;
        }
        
        .calendar-day.has-status {
            margin: 1px;
            border-radius: 2px;
        }

        .legend {
            display: flex;
            gap: 15px;
            justify-content: center;
            padding: 12px;
            background: white;
            border-radius: 0 0 12px 12px;
        }
        .legend-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.75rem;
        }
        .legend-color {
            width: 12px;
            height: 12px;
            border-radius: 3px;
        }

        @media (max-width: 768px) {
            .calendar-day {
                aspect-ratio: 1/1;
                padding: 5px;
            }
            .calendar-day-header {
                padding: 10px 5px;
                font-size: 0.7rem;
            }
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-3 col-lg-2 sidebar p-4 d-flex flex-column">
            <a href="employee-dashboard.php" class="d-flex align-items-center mb-3 text-decoration-none">
                <img src="assets/HELIX.png" alt="HELIX Logo" style="height:60px; width:auto; max-width:100%; border-radius:8px; object-fit:contain; margin-right:10px;">
                <div class="fw-bold" style="color:#4f46e5;">HELIX</div>
            </a>
            <nav class="sidebar-nav mt-2">
                <a class="nav-pill" href="employee-dashboard.php"><i class="bi-speedometer2"></i>Dashboard</a>
                <a class="nav-pill active" href="attendance.php"><i class="bi-calendar-check"></i>Attendance</a>
                <a class="nav-pill" href="leaves.php"><i class="bi-journal-check"></i>Leaves</a>
                <a class="nav-pill" href="tasks.php"><i class="bi-list-task"></i>Tasks</a>
                <a class="nav-pill" href="projects.php"><i class="bi-diagram-3"></i>Projects</a>
                <a class="nav-pill" href="documents.php"><i class="bi-file-earmark-text"></i>Documents</a>
            </nav>
            <?php include __DIR__ . '/partials/sidebar-footer.php'; ?>
        </aside>

        <main class="col-md-9 col-lg-10 p-4">
            <?php 
            require_once __DIR__ . '/backend/models/NotificationModel.php';
            $notificationModel = new NotificationModel($db);
            $unreadCount = $notificationModel->getUnreadCount('employee', $empId);
            $pageTitle = 'Attendance Month View';
            $pageSubtitle = 'Visual representation of your monthly attendance';
            $headerProfilePic = $profilePicUrl;
            include __DIR__ . '/partials/header-component.php'; 
            ?>

            <div class="mb-4 d-flex justify-content-between align-items-center mt-3">
                <a href="attendance.php" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-2"></i>Back to List
                </a>
            </div>

            <div class="calendar-container">
            <div class="card overflow-hidden">
                <div class="calendar-header">
                    <a href="?month=<?php echo $prevMonth; ?>&year=<?php echo $prevYear; ?>" class="btn-nav">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                    <h2 class="fw-bold"><?php echo $monthName . ' ' . $year; ?></h2>
                    <a href="?month=<?php echo $nextMonth; ?>&year=<?php echo $nextYear; ?>" class="btn-nav">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </div>

                <div class="calendar-grid">
                    <?php
                    $days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                    foreach ($days as $day) {
                        echo "<div class='calendar-day-header'>$day</div>";
                    }

                    // Empty cells before the first day
                    for ($i = 0; $i < $startDayOfWeek; $i++) {
                        echo "<div class='calendar-day empty'></div>";
                    }

                    // Days of the month
                    for ($d = 1; $d <= $daysInMonth; $d++) {
                        $currentDate = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-" . str_pad($d, 2, '0', STR_PAD_LEFT);
                        
                        $status = $attendanceMap[$currentDate] ?? null;
                        $title = "";
                        
                        if ($status) {
                            $title = "Status: " . $status;
                            
                            // Check if there's a specific attendance record for more info
                            foreach ($attendanceRecords as $r) {
                                if ($r['Date'] == $currentDate) {
                                    // Could add check-in/out here if needed, 
                                    // but we removed them as per previous requests.
                                    break;
                                }
                            }
                        }
                        
                        $class = '';
                        if ($status) {
                            $class = 'has-status status-' . strtolower($status);
                        }
                        
                        echo "<div class='calendar-day $class' title='" . htmlspecialchars($title) . "'>";
                        echo "<span class='day-number'>$d</span>";
                        echo "</div>";
                    }

                    // Empty cells after the last day
                    $totalCellsUsed = $startDayOfWeek + $daysInMonth;
                    $remainingCells = (ceil($totalCellsUsed / 7) * 7) - $totalCellsUsed;
                    for ($i = 0; $i < $remainingCells; $i++) {
                        echo "<div class='calendar-day empty'></div>";
                    }
                    ?>
                </div>

                <div class="p-4 bg-white border-top">
                    <div class="legend">
                        <div class="legend-item">
                            <div class="legend-color status-present"></div>
                            <span>Present</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color status-absent"></div>
                            <span>Absent</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color status-wfh"></div>
                            <span>WFH</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color status-leave"></div>
                            <span>Leave</span>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/nav-notifications-dot.js"></script>
<script src="assets/js/dark-mode.js"></script>
</body>
</html>
