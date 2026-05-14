<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Healthcare System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f4f8; color: #333; }

        nav {
            background: #6ce6e6;
            padding: 12px 20px;
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }
        nav a {
            color: white;
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 4px;
            font-size: 14px;
        }
        nav a:hover { background: rgba(70, 68, 68, 0.2); }
        nav .brand { font-size: 18px; font-weight: bold; margin-right: 20px; }

        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }

        h2 { margin-bottom: 20px; color: #1a73e8; }

        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        th { background: #1adae8; color: white; padding: 12px; text-align: left; font-size: 14px; }
        td { padding: 10px 12px; border-bottom: 1px solid #eee; font-size: 14px; }
        tr:hover td { background: #f5f9ff; }

        .btn { display: inline-block; padding: 8px 16px; border-radius: 4px; text-decoration: none; font-size: 13px; border: none; cursor: pointer; }
        .btn-primary { background: #1a73e8; color: white; }
        .btn-success { background: #34a853; color: white; }
        .btn-danger  { background: #ea4335; color: white; }
        .btn-secondary { background: #888; color: white; }
        .btn:hover { opacity: 0.85; }

        form { background: white; padding: 24px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); max-width: 500px; }
        label { display: block; margin-bottom: 4px; font-size: 13px; font-weight: bold; color: #555; }
        input, textarea, select {
            width: 100%; padding: 9px 12px; border: 1px solid #ccc;
            border-radius: 4px; margin-bottom: 16px; font-size: 14px;
        }
        input:focus, textarea:focus { outline: none; border-color: #1a73e8; }

        .badge { padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .badge-red    { background: #fde8e8; color: #c62828; }
        .badge-green  { background: #e8f5e9; color: #2e7d32; }
        .badge-blue   { background: #e3f2fd; color: #1565c0; }
        .badge-orange { background: #fff3e0; color: #e65100; }

        .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .alert-success { background: #e8f5e9; color: #2e7d32; border-left: 4px solid #34a853; }
        .alert-danger  { background: #fde8e8; color: #c62828; border-left: 4px solid #ea4335; }

        .card { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); margin-bottom: 20px; }
        .card h3 { color: #1a73e8; margin-bottom: 12px; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card { background: white; border-radius: 8px; padding: 20px; text-align: center; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        .stat-card .number { font-size: 32px; font-weight: bold; color: #1a73e8; }
        .stat-card .label  { font-size: 13px; color: #888; margin-top: 4px; }

        .actions { display: flex; gap: 6px; }
        .mb-16 { margin-bottom: 16px; }
    </style>
</head>
<body>
<!-- <nav>
    <span class="brand">🏥 HealthCare</span>
    <a href="/healthcare/index.php">Dashboard</a>
    <a href="/healthcare/patients/list.php">Patients</a>
    <a href="/healthcare/patients/add.php">+ Add Patient</a>
    <a href="/healthcare/visits/list.php">All Visits</a>
    <a href="/healthcare/visits/add.php">+ Add Visit</a>
    <a href="/healthcare/reports/followups.php">Follow-ups</a>
    <a href="/healthcare/reports/monthly.php">Monthly</a>
    <a href="/healthcare/reports/birthdays.php">Birthdays</a>
    <a href="/healthcare/reports/summary.php">Summary</a>
</nav> -->

   <nav>
    <span class="brand">🏥 HealthCare</span>
    <a href="<?php echo str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-2); ?>index.php">Dashboard</a>
    <a href="<?php echo str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-2); ?>patients/list.php">Patients</a>
    <a href="<?php echo str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-2); ?>patients/add.php">+ Add Patient</a>
    <a href="<?php echo str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-2); ?>visits/list.php">All Visits</a>
    <a href="<?php echo str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-2); ?>visits/add.php">+ Add Visit</a>
    <a href="<?php echo str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-2); ?>reports/followups.php">Follow-ups</a>
    <a href="<?php echo str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-2); ?>reports/monthly.php">Monthly</a>
    <a href="<?php echo str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-2); ?>reports/birthdays.php">Birthdays</a>
    <a href="<?php echo str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-2); ?>reports/summary.php">Summary</a>
</nav>
<div class="container">
