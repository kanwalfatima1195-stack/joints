<?php
include 'dbconnection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Result Sheet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>Id</th>
      <th>Student Name</th>
      <th>Result</th>
      <th>Student Address</th>
      <th>Student No</th>
    </tr>
  </thead>

  <tbody>
    <?php
    $query = "SELECT studentinformation.*, studentresult.result 
              FROM studentinformation 
              INNER JOIN studentresult 
              ON studentinformation.id = studentresult.studentid";

    $result = mysqli_query($connection, $query);

    while ($row = mysqli_fetch_assoc($result)) {
    ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['studentname']; ?></td>
            <td><?php echo $row['result']; ?></td>
            <td><?php echo $row['studentaddress']; ?></td>
            <td><?php echo $row['studentno']; ?></td>
        </tr>
    <?php } ?>
  </tbody>
</table>

</body>
</html>
