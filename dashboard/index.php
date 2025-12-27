<?php
// Include necessary files
include_once "header2.php";
include_once "nav.php";
require_once('../config.php'); // Include the database configuration

// Check if a filter is selected
$typeFilter = isset($_GET['type']) ? $_GET['type'] : 'all';

// Debug the selected filter
echo "Selected Filter: " . $typeFilter; // Debug statement

// Build the SQL query based on the filter
if ($typeFilter == 'all') {
    $sql = "SELECT p_name, p_passport, p_email, p_passworld, p_phone, p_gender, p_country, p_type, p_image FROM passenger";
} elseif ($typeFilter == 'Admin') {
    $sql = "SELECT p_name, p_passport, p_email, p_passworld, p_phone, p_gender, p_country, p_type, p_image FROM passenger WHERE p_type = 'Admin'";
} elseif ($typeFilter == 'User') {
    $sql = "SELECT p_name, p_passport, p_email, p_passworld, p_phone, p_gender, p_country, p_type, p_image FROM passenger WHERE p_type = 'User'";
} else {
    // Default query if no valid filter is selected
    $sql = "SELECT p_name, p_passport, p_email, p_passworld, p_phone, p_gender, p_country, p_type, p_image FROM passenger";
}

// Debug the SQL query
// echo "SQL Query: " . $sql; // Debug statement

// Execute the query
$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Selected Error: " . mysqli_error($conn));
}

// Fetch the results into an array
$passengers = [];
while ($row = mysqli_fetch_assoc($result)) {
    $passengers[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <!-- Add your CSS and JavaScript links here -->
</head>
<body>
    <ol class="breadcrumb">
        <li><a href="#"><em class="fa fa-home"></em></a></li>
        <li class="active"></li>
    </ol>
    <div class="content">
        <div class="container">
            <div class="page-title">
                <ol class="breadcrumb">
                    <li><a href="#"><em class="fa fa-home"></em></a></li>
                    <li class="active">
                        <h3 name="page">User Management</h3>
                    </li>
                </ol>

                <div class="box-body">
                    <div id="dataTables-example_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12 col-md-6">
                                <a href="add_user.php" class="btn btn-outline-success btn-classic" style="border-radius:0%">Add Passenger <i class="fas fa-plus-circle"></i></a>
                                <div id="dataTables-example_filter" class="dataTables_filter">
                                    <!-- Add a dropdown for filtering by user type -->
                                    <label>Filter by Type:
                                        <select id="typeFilter" onchange="filterByType()">
                                            <option value="all" <?php echo ($typeFilter === 'all') ? 'selected' : ''; ?>>All</option>
                                            <option value="Admin" <?php echo ($typeFilter === 'Admin') ? 'selected' : ''; ?>>Admin</option>
                                            <option value="User" <?php echo ($typeFilter === 'User') ? 'selected' : ''; ?>>User</option>
                                        </select>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <table width="100%" name="report" class="table table-hover dataTable no-footer dtr-inline" id="dataTables-example" role="grid" aria-describedby="dataTables-example_info" style="width: 100%;">
                                    <thead>
                                        <tr role="row">
                                            <th class="sorting_asc" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 81px;" aria-label="Name: activate to sort column descending" aria-sort="ascending">Name</th>
                                            <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 234px;" aria-label="Email: activate to sort column ascending">Passport</th>
                                            <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 106px;" aria-label="Role: activate to sort column ascending">Email</th>
                                            <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 55px;" aria-label="Type: activate to sort column ascending">Password</th>
                                            <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 70px;" aria-label="Status: activate to sort column ascending">Phone</th>
                                            <th class="no-print" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 58px;" aria-label=": activate to sort column ascending">Gender</th>
                                            <th class="no-print" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 58px;" aria-label=": activate to sort column ascending">Country</th>
                                            <th class="no-print" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 58px;" aria-label=": activate to sort column ascending">Type</th>
                                            <th class="no-print" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 58px;" aria-label=": activate to sort column ascending">Image</th>
                                            <th class="no-print" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 58px;" aria-label=": activate to sort column ascending">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        foreach ($passengers as $row) {
                                            $name = $row['p_name'];
                                            $passport = $row['p_passport'];
                                            $email = $row['p_email'];
                                            $passworld = $row['p_passworld'];
                                            $phone = $row['p_phone'];
                                            $gender = $row['p_gender'];
                                            $country = $row['p_country'];
                                            $type = $row['p_type'];
                                            $img = $row['p_image'];

                                            echo "
                                            <tr class='odd'>
                                                <td class='dtr-control sorting_1' tabindex='0'>$name</td>
                                                <td>$passport</td>
                                                <td>$email</td>
                                                <td>$passworld</td>
                                                <td>$phone</td>
                                                <td>$gender</td>
                                                <td>$country</td>
                                                <td>$type</td>
                                                <td>$img</td>
                                                <td class='text-right'>
                                                    <a href='edit_passenger.php?ed=$passport' class='btn btn-outline-info btn-rounded'>Edit <i class='fas fa-pen'></i></a>
                                                    <a href='del_passenger.php?dl=$passport' class='btn btn-outline-danger btn-rounded'>Delete <i class='fas fa-trash'></i></a>
                                                </td>
                                            </tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function filterByType() {
        // Get the selected filter value
        var type = document.getElementById("typeFilter").value;

        // Redirect to the same page with the filter parameter
        window.location.href = window.location.pathname + "?type=" + type;
    }
    </script>
</body>
</html>