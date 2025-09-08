<?php
session_start();
if (!empty($_SESSION['message'])) {
    echo "<div style='padding:10px; background:#d4edda; color:#155724; border-radius:5px; margin:10px 0;'>";
    echo $_SESSION['message'];
    echo "</div>";
    unset($_SESSION['message']); // remove after displaying
}
// DB connect
$conn = mysqli_connect('localhost','root','', 'demo_3');
if (!$conn) die('Connection failed: '.mysqli_connect_error());

// fetch rows
$sql = "SELECT i.recruiter_id, i.invoice_id, i.client_name, 
               r.recruiter_name, 
               i.sub_total, i.gst_amount, i.total_amount, i.created_date
        FROM invoices1 i
        JOIN recruiters r ON i.recruiter = r.recruiter_id";
$res = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
  <head>
  <meta charset="utf-8"><title>INVOICES DATA</title>
  <link rel="stylesheet" href="style.css?v=1">
  <style>
  .btw_button {
    margin-top:50px;
    background: blue;
    color: white;
    padding: 10px 20px;
  }
  .navbar {
      display: flex;
      background: #fdfdff;
      padding: 10px;
      align-items: center;
      border-radius:10px;
      justify-content: center;
      gap:30px;
      margin-left:750px;
      
    }
    .navbar a {
      color: #7a6ff0;
      text-decoration: none;
      padding: 10px 15px;
      font-weight: bold;
      
    
    }
    .navbar a:hover {
      background: #f5f5f5;
      border-radius: 10px;
    }
    .mailer {
    border-radius: 10px;
    margin-top: 100px;
    margin-left: 100px;
    width: 180px;           /* a bit wider */
    padding: 10px 15px;     /* more padding for better click area */
    background-color: #7a6ff0  ;  /* green button */
    color: white;                /* text color */
    font-size: 16px;             /* readable font */
    font-weight: bold;
    border: none;                /* remove default border */
    cursor: pointer;             /* pointer on hover */
    transition: background 0.3s, transform 0.2s; /* smooth hover effect */
}

.mailer:hover {
    background-color:  #7a6ff0;  /* darker green on hover */
    transform: scale(1.05);     /* subtle zoom effect */
}


</style>

</head>
<body>
  <div class="navbar">
    <a href="client1.php">Home</a>
    <a href="mailer.php">E-Mail</a>
    </div>
  
  <?php if(!empty($_GET['success'])): ?>
    <div class="ok"> Invoice List</div>
  <?php endif; ?>
  <br><br>
  <table>
    <tr>
      <th>recruiter_id</th><th>invoice_id</th><th>client_name </th><th>recruiter</th><th>sub_total</th><th>gst_amount</th><th>total_amount </th><th>created_date</th><th>Actions</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($res)): ?>
      <tr>
        <td><?=htmlspecialchars($row['recruiter_id'])?></td>
        <td><?=htmlspecialchars($row['invoice_id'])?></td>
        <td><?=htmlspecialchars($row['client_name'])?></td>
        <td><?=htmlspecialchars($row['recruiter_name'])?></td>
        <td><?=number_format(htmlspecialchars($row['sub_total']), 2)?></td>
<td><?=number_format(htmlspecialchars($row['gst_amount']), 2)?></td>
<td><?=number_format(htmlspecialchars($row['total_amount']), 2)?></td>
        <td><?=htmlspecialchars($row['created_date'])?></td>
        <td>
<a href="pdf.php?recruiter_id=<?= $row['recruiter_id'] ?>" title="Download PDF">📄pdf</a>


        </td>
    
        
      </tr>
    <?php endwhile; ?>
  </table>
  <a href="client1.php">
    <button class="btw_button">⮜ previous page</button>
   
</a>
  
  
</div>
<form action="new.php" method="POST">
    <!-- hidden fields thevai illa, session la irukku -->
    <button type="submit" name="send_mail" class="mailer">
      📧 Send Invoice Email
    </button>
  </form>




</body>
</html>
<?php mysqli_close($conn); ?>
