<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Multiplication Table</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1a1a1a, #2d2d2d);
            color: #fff;
            min-height: 100vh;
        }

        .header {
            text-align: center;
            padding: 25px;
            font-size: clamp(28px, 5vw, 42px);
            font-weight: bold;
            background: linear-gradient(90deg, #b8860b, #ffd700);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            border-bottom: 3px solid #ffd700;
            margin-bottom: 20px;
        }

        .table-wrapper {
            width: 100vw;
            height: calc(100vh - 100px);
            padding: 15px;
            overflow: auto;
        }

        table {
            width: 100%;
            height: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        td {
            border: 1px solid #daa520;
            text-align: center;
            font-weight: bold;
            font-size: clamp(14px, 2.5vw, 24px);
            padding: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        /* Both tiles are gold with dark gold text */
        .dark-tile {
            background: #d4af37;
            color: #8b6914;
        }

        .light-tile {
            background: #ffd700;
            color: #b8860b;
        }

        td:hover {
            background: #ffed4e !important;
            color: #654321 !important;
            transform: scale(1.08);
            box-shadow: 0 5px 20px rgba(255, 215, 0, 0.7);
        }
    </style>
</head>
<body>

<div class="header">Multiplication Table</div>

<div class="table-wrapper">
    <table>
        <?php
        $size = 12;
        for($row = 0; $row <= $size; $row++) {
            echo "<tr>";
            for($col = 0; $col <= $size; $col++) {
                $value = $row * $col;
                $class = (($row + $col) % 2 == 0) ? "dark-tile" : "light-tile";
                echo "<td class='$class'>$value</td>";
            }
            echo "</tr>";
        }
        ?>
    </table>
</div>

</body>
</html>