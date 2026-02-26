<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Records | Analytics</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@300;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .container { max-width: 1100px; }
        
        .title-massive {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 3.5rem;
            letter-spacing: 3px;
        }

        .table-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: slideUp 0.8s ease-out;
        }

        .table { color: white !important; }
        
        .table thead th {
            border-bottom: 2px solid #00d4ff;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 1px;
            color: #00d4ff;
            background: transparent;
        }

        .table tbody tr {
            transition: 0.3s;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            background: transparent;
        }

        .table tbody tr:hover {
            background: rgba(255, 255, 255, 0.08) !important;
            transform: scale(1.005);
        }

        .badge-present { background: #10b981; box-shadow: 0 0 10px rgba(16, 185, 129, 0.4); }
        .badge-absent { background: #ef4444; box-shadow: 0 0 10px rgba(239, 68, 68, 0.4); }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="animated-bg"></div>

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-end mb-4 text-white">
            <div>
                <h2 class="title-massive mb-0">ATTENDANCE <span class="text-info">RECORDS</span></h2>
                <p class="opacity-50 mb-0">Real-time event tracking analytics</p>
            </div>
            <a href="dashboard.html" class="btn btn-info rounded-pill px-4 fw-bold shadow-sm">Add New Entry</a>
        </div>

        <div class="table-container shadow-lg">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Dept</th>
                            <th>Sem</th>
                            <th>Event</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        if (file_exists("data.csv") && ($file = fopen("data.csv", "r")) !== FALSE) {
                            while (($data = fgetcsv($file)) !== FALSE) {
                                // Basic validation to skip empty lines
                                if(empty($data[0])) continue;

                                $statusClass = ($data[4] == "Present") ? "badge-present" : "badge-absent";
                                
                                // Staggered delay logic: each row slides in 0.1s after the previous one
                                $delay = 0.1 * $i;

                                echo "<tr style='animation: slideUp 0.5s ease-out {$delay}s both;'>
                                    <td class='text-info fw-bold'>{$i}</td>
                                    <td class='fw-semibold'>" . htmlspecialchars($data[0]) . "</td>
                                    <td><span class='opacity-75'>" . htmlspecialchars($data[1]) . "</span></td>
                                    <td>" . htmlspecialchars($data[2]) . "</td>
                                    <td><strong>" . htmlspecialchars($data[3]) . "</strong></td>
                                    <td><span class='badge {$statusClass}'>" . htmlspecialchars($data[4]) . "</span></td>
                                    <td class='small opacity-50'>" . htmlspecialchars($data[5]) . "</td>
                                    <td class='text-center'>
                                        <a href='delete.php?id={$i}' class='btn btn-outline-danger btn-sm rounded-pill px-3' onclick='return confirm(\"Purge this record?\")'>Delete</a>
                                    </td>
                                </tr>";
                                $i++;
                            }
                            fclose($file);
                        } else {
                            echo "<tr><td colspan='8' class='text-center py-5 opacity-50'>No records found in database.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <p class="text-center mt-4 text-white-50 small">Total Records: <?php echo ($i-1); ?></p>
    </div>
</body>
</html>