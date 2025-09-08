<?php
$conn = mysqli_connect("localhost","root","","demo_3");

if(!$conn){
    die("Database Connection Failed: " . mysqli_connect_error());
}

$sql = "SELECT recruiter_id, recruiter_name FROM recruiters";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }

        .container {
            display: flex;
            gap: 40px;
            justify-content: center;
            align-items: center;
            margin-top: 100px;

        }

        /* Left panel (form) */
        .info {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 400px;

        }

        .form-title {
            font-size: 25px;
            font-weight: bold;
            margin: 0;
            /* remove default h2 margin */
            padding: 0;
            /* remove default padding */
            line-height: 1.2;
            /* reduce vertical spacing */
            text-align: center;

        }

        .bill {
            font-size: 14px;
            font-weight: bold;
        }




        .insideinfo label {
            font-weight: 50px;
            font-size: 20px;
            margin-top: 20px;
            display: block;
        }

        .insideinfo input {
            width: 80%;
            padding: 8px;
            margin-top: 10px;
            margin-bottom: 10px;
            border-radius: 6px;

            font-size: 14px;
            background-color: rgba(255, 255, 255, 0.8) !important;
            border: 1px solid rgba(0, 0, 0, 0.2) !important;
        }

        .insideinfo input:focus {
            border-color: #00bfa6;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 191, 166, 0.5);
        }
        select {
    width: 85%;       /* Adjust width as per need */
    padding: 8px;     /* Same padding as input box */
    margin-top: 10px;
    margin-bottom: 10px;
    border-radius: 6px;
    font-size: 14px;
    background-color: rgba(255, 255, 255, 0.8) !important;
    border: 1px solid rgba(0, 0, 0, 0.2) !important;
}

td select {
    width: 100%;
    padding: 6px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.client-dropdown{
    width: 85%;
 padding:5px;
 height: 37px;


}     
.btw_button {
            color: #5c4ef6;
            border-color: black;
            font-weight: bold;
            border-radius: 10px;
            font-size: 18px;
            padding: 8px 20px;
            cursor: pointer;
            display: block;
            margin-bottom: -610px;
            margin-left: -250px;
            width: 210px;
            height: 40px;
        }



        /* Right panel (table) */
        .table-container {

            background: white;
            background-color: #7a6ff0;

            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 800px;
            position: relative;
            top: -100px;
            height: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;

        }


        th {

            color: white;
            padding: 10px;
            text-align: center;
        }

        td {
            padding: 10px;

            border-top: 1px solid #ddd;
            border-bottom: none;
        }

        td input {
            width: 100%;
            /* fill the whole cell width */
            padding: 6px;
            /* same spacing in all cells */
            box-sizing: border-box;
            /* avoid overflow */
            border: 1px solid #ccc;
            border-radius: 4px;

        }


        tbody tr:first-child td {
            border-top: 1px solid #ddd;
            border-bottom: none;
        }

        td input:focus {
            outline: none;
            border-color: #7a6ff0;
            box-shadow: 0 0 4px #7a6ff0;
        }

        .invoice-summary {

            padding: 10px;
            background: #fdfdff;
            border-radius: 8px;
            width: 450px;
            margin-left: -520px;
            /* pushes to right */
            font-size: 14px;
            margin-bottom: -330px;

        }

        .invoice-summary div {

            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
            /* reduced spacing */
            font-size: 16px;
        }

        .invoice-summary span {
            display: flex;
            justify-content: space-between;
            /* left la label, right la value */
            margin-left: 380px;
            margin-top: 10px;
        }


        .button-wrapper {
            position: absolute;



            margin-left: 1150px;
            margin-top: -450px;

        }

        .add-invoice-btn {
            border-radius: 10px;
            height: 30px;
            width: 150px;
            color: #7a6ff0;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-bottom:50px;
        }

        input[type="date"] {
            width: 165px;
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
    </style>
</head>

<body>
    <div class="navbar">
    <a href="client1.php">Home</a>
    <a href="mailer.php">E-Mail</a>
    </div>


    <div class="container">


        <!-- Left Panel -->
        <div class="info">


            <form action="client.php" method="post">
                <h1 class="form-title">Generate Invoice</h1>

                <div class="insideinfo">
                    <label>Invoice ID:</label>
                    <input type="text" name="invoice_id" placeholder="">

                    <label>Recruiter:</label>
                    <select name="recruiter">
                        <option value="">-- Select Recruiter --</option>
                        <?php while($row = mysqli_fetch_assoc($result)) { ?>
                        <option value="<?php echo $row['recruiter_id']; ?>">
                            <?php echo $row['recruiter_name']; ?>
                        </option>
                        <?php } ?>
                    </select>
                    <label>Client Name:</label>
                    <select name="client_name" id="clientSelect">
                <option value="">-- Select Client --</option>
                <option value="riyas sheriff" data-email="riyassheriff82006@gmail.com">riyas sheriff</option>
                <option value="riyas kahn" data-email="riyassheriff08@gmail.com"> riyas kahn </option>
               <option value="vy bogs" data-email="vy@bogs.com">Vy Bogs</option>
              <option value="vy voxel" data-email="vy@voxel.com">Vy Voxel</option>
              </select>

<!-- This will store the selected client's email -->
                <input type="hidden" name="client_email" id="clientEmail">
                <script>
document.addEventListener("DOMContentLoaded", function () {
    const clientSelect = document.getElementById("clientSelect");
    const clientEmailInput = document.getElementById("clientEmail");

    clientSelect.addEventListener("change", function () {
        const selectedOption = clientSelect.options[clientSelect.selectedIndex];
        const email = selectedOption.getAttribute("data-email") || "";

        clientEmailInput.value = email;

        console.log("Selected Email: ", clientEmailInput.value); 
});
 });
</script>




                    <label>
                        <p><i class="fa-solid fa-user"></i> Bill To :</p>

                    </label>
                    <div class="bill">
                        vy
                    </div>
                    <div id="form-error" class="error-msg"
                        style="color:rgb(38, 31, 31); font-size:18px; margin-top:5px;"></div>


                </div>

        </div>


        <!-- Right Panel -->
        <div class="button-wrapper">
            <button type="button" class="add-invoice-btn" onclick="addInvoiceRow()">+ Add Invoice</button>
        </div>

        <div class="table-container">

            <table>
                <thead>
                    <tr>
                        <th>Candidate Name</th>
                        <th>Job Title</th>
                        <th>DOJ</th>
                        <th>Monthly Remuneration</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody id="invoice-body">
                    <tr>
                        <td><input type="text" placeholder=""></td>
                        <td>
            <select name="job_title" class="job-dropdown">
                <option value="">-- Select Job Title --</option>
                <option value="Software Engineer">Software Engineer</option>
                <option value="HR Manager">HR Manager</option>
                <option value="Data Analyst">Data Analyst</option>
                <option value="UI/UX Designer">UI/UX Designer</option>
                <option value="Project Manager">Project Manager</option>
            </select>
        </td>
                        <td><input type="date" name="created_date" placeholder="yyyy-mm-dd"></td>
                        <td><input type="number" placeholder=""></td>
                        <td class="delete-cell">
                            <button type="button" onclick="deleteRow(this)"
                                style="background:none;border:none;cursor:pointer;">
                                🗑️
                            </button>

                        </td>
                    </tr>

                </tbody>

            </table>
            <div id="table-error" class="error-msg" style="color:rgb(37, 30, 30); font-size:18px; margin-top:5px;">
            </div>
        </div>

        <div class="invoice-summary">
            <div class="sub_total">
                <strong>
                    Sub Total: <span id="sub_total_display">0.00</span>
                </strong>
                <input type="hidden" name="sub_total" id="sub_total" value="0.00">
            </div>

            <div class="cgst">
                <strong>
                    CGST (9%): <span id="cgst_display">0.00</span>
                </strong>
                <input type="hidden" id="cgst" value="0.00">
            </div>

            <div class="sgst">
                <strong>
                    SGST (9%): <span id="sgst_display">0.00</span>
                </strong>
                <input type="hidden" id="sgst" value="0.00">
            </div>

            <!-- Single GST amount (CGST + SGST) -->
            <input type="hidden" name="gst_amount" id="gst_amount" value="0.00">

            <div>
                <strong>
                    Total: <span id="total_display">0.00</span>
                </strong>
                <input type="hidden" name="total_amount" id="Total" value="0.00">
            </div>


        </div>
        <button type="submit" class="btw_button" name="submit">+ Save Invoivce</button>


    </div>

    </div>
    </form>

    </div>
    <script src="client.js" defer></script>
</body>

</html>