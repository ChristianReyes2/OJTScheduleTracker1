<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>OJT Daily Time Log</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: #f4f6fb;
            padding: 40px;
            color: #1f2937;
        }
        h2 { text-align: center; margin-bottom: 25px; font-weight: 700; }
        form {
            background: #fff;
            max-width: 680px;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }
        label { display: block; font-size: 14px; font-weight: 600; margin-top: 18px; margin-bottom: 6px; }
        input, textarea {
            width: 100%;
            padding: 12px 14px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            font-size: 14px;
            transition: all 0.2s ease;
        }
        input::placeholder, textarea::placeholder { color: #9ca3af; }
        input:focus, textarea:focus { outline: none; border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79,70,229,0.15); }
        textarea { resize: none; height: 80px; }
        button {
            width: 100%;
            margin-top: 25px;
            padding: 14px;
            font-size: 15px;
            font-weight: 600;
            color: white;
            background: #4f46e5;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.2s ease;
        }
        button:hover { background: #4338ca; transform: translateY(-1px); }
        table {
            margin-top: 40px;
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }
        th {
            background: #f9fafb;
            padding: 14px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            border-bottom: 1px solid #e5e7eb;
        }
        td { padding: 12px; font-size: 14px; text-align: center; border-bottom: 1px solid #f1f5f9; }
        tr:hover { background: #f9fafb; }
        @media (max-width:700px){ body{ padding:20px; } }
    </style>
</head>
<body>

<h2>OJT Daily Time Log</h2>

<form action="save.php" method="POST">
    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Date:</label>
    <input type="date" name="date" required>

    <label>Time In:</label>
    <input type="time" name="time_in" required>

    <label>Time Out:</label>
    <input type="time" name="time_out" required>

    <label>Remarks:</label>
    <textarea name="remarks"></textarea>

    <button type="submit">Save</button>
</form>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Date</th>
            <th>Time In</th>
            <th>Time Out</th>
            <th>Overtime (hrs)</th>
            <th>Total Hours</th>
            <th>Remarks</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $conn = new mysqli("localhost", "root", "", "ojt_db");
        if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

        $result = $conn->query("SELECT * FROM time_logs ORDER BY log_date DESC");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['log_date']}</td>
                <td>{$row['time_in']}</td>
                <td>{$row['time_out']}</td>
                <td>".number_format($row['overtime'], 2)."</td>
                <td>".number_format($row['total_hours'], 2)."</td>
                <td>{$row['remarks']}</td>
            </tr>";
        }
        $conn->close();
        ?>
    </tbody>
</table>

</body>
</html>
