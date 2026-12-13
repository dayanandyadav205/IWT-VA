<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <bookname>Tables</bookname>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            /* border-spacing: 20px; */

        }

        table th,
        td {
            border: 1px solid black;

        }

        th,
        td {
            padding: 20px;
        }
    </style>
</head>

<body>
    <?php include '../include/header.php'; ?>

    <main>
        <h1>HTML Tables</h1>
        <table>
            <tr>
                <th rowspan="2">S. No</th>
                <th rowspan="2">Student Name</th>
                <th rowspan="2">Student Enrollment No.</th>
                <th rowspan="2">Branch</th>
                <th colspan="8">CGPA</th>
                <th rowspan="2">Section</th>
            </tr>

            <tr>

                <td>I</td>
                <td>II</td>
                <td>III</td>
                <td>IV</td>
                <td>V</td>
                <td>VI</td>
                <td>VII</td>
                <td>VIII</td>
            </tr>

            <tr>
                <td>1</td>
                <td>Amit Kumar</td>
                <td>0832CS2410011</td>
                <td>CSE</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>A</td>
            </tr>

            <tr>
                <td>1</td>
                <td>Amit Kumar</td>
                <td>0832CS2410011</td>
                <td>CSE</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>A</td>
            </tr>

            <tr>
                <td>1</td>
                <td>Amit Kumar</td>
                <td>0832CS2410011</td>
                <td>CSE</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>A</td>
            </tr>

            <tr>
                <td>1</td>
                <td>Amit Kumar</td>
                <td>0832CS2410011</td>
                <td>CSE</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>6.5</td>
                <td>A</td>
            </tr>
        </table>

        <h1>table 2</h1>
        <table>
            <tr>
                <th>S. No</th>
                <th>Student Name</th>
                <th>Student Enrollment No.</th>
                <th>Branch</th>
                <th>Semester</th>
                <th>Section</th>
            </tr>

            <tr>
                <td>1</td>
                <td>Amit Kumar</td>
                <td>0832CS2410011</td>
                <td>CSE</td>
                <td>V</td>
                <td>A</td>
            </tr>

            <tr>
                <td>1</td>
                <td>Amit Kumar</td>
                <td>0832CS2410011</td>
                <td>CSE</td>
                <td>V</td>
                <td>A</td>
            </tr>

            <tr>
                <td>1</td>
                <td>Amit Kumar</td>
                <td>0832CS2410011</td>
                <td>CSE</td>
                <td>V</td>
                <td>A</td>
            </tr>

            <tr>
                <td>1</td>
                <td>Amit Kumar</td>
                <td>0832CS2410011</td>
                <td>CSE</td>
                <td>V</td>
                <td>A</td>
            </tr>

            <tr>
                <td>1</td>
                <td>Amit Kumar</td>
                <td>0832CS2410011</td>
                <td>CSE</td>
                <td>V</td>
                <td>A</td>
            </tr>
        </table>

        <h3>For more details please download PPT of Unit-II from <a href="/downloads.php">Downloads</a> </h3>

    </main>

    <?php include '../include/footer.php'; ?>
</body>

</html>