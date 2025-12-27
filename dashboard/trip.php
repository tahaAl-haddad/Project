<?php
    include_once "header2.php";
    include_once "nav.php";
 ?>
                <ol class="breadcrumb">
                    <li><a href="#">
                            <em class="fa fa-home"></em>
                        </a></li>
                    <li class="active"></li>
                </ol>
                <div class="content">
                    <div class="container">
                        <div class="page-title">
                            <ol class="breadcrumb">
                                <li><a href="#">
                                        <em class="fa fa-home"></em>
                                    </a></li>
                                <li class="active">
                                    <h3 name="page">Trip mangment</h3>
                                </li>
                            </ol>

                            <div class="box-body">
                                <div id="dataTables-example_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                    <div class="row">


                                        <div class="col-sm-12 col-md-6">
                                            <a href="add_trip.php" class="btn btn-outline-success btn-classic" style="border-radius:0%">Add Trip<i class="fas fa-plus-circle"></i></a>
                                            <div id="dataTables-example_filter" class="dataTables_filter">

                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div id="dataTables-example_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                                <div class="row">
                                                    <div class="col-sm-12 col-md-6"></div>

                                                    <div class="col-sm-12 col-md-6"></div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div id="dataTables-example_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                                            <div class="row">
                                                                <div class="col-sm-12 col-md-6"></div>
                                                                <div class="col-sm-12 col-md-6"></div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm-12">
                                                                    <table width="100%" name="report" class="table table-hover dataTable no-footer dtr-inline" id="dataTables-example" role="grid" aria-describedby="dataTables-example_info" style="width: 100%;">
                                                                        <thead>
                                                                            <tr role="row">
                                                                                <th  class="sorting_asc" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 81px;" aria-label="Name: activate to sort column descending" aria-sort="ascending">Trip number</th>
                                                                                <th  class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 234px;" aria-label="Email: activate to sort column ascending">Passport</th>
                                                                                <th  class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 106px;" aria-label="Role: activate to sort column ascending">Country</th>
                                                                                <th  class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 55px;" aria-label="Type: activate to sort column ascending">Time</th>
      
                                                                                    <div class="col-sm-12 col-md-6">

                                                                                        <!--  -->
                                                                                </th>

                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <?php
                                                                            require_once('../config.php');
                                                                            $sql = "select T_id,p_passport,C_id,T_time from trip";
                                                                            $result = mysqli_query($conn, $sql);
                                                                            if (!$result) {
                                                                                die("Selected Error");
                                                                            }
                                                                            while ($row = mysqli_fetch_assoc($result)) {
                                                                                $trip = $row['T_id'];
                                                                                $passport = $row['p_passport'];
                                                                                $country = $row['C_id'];
                                                                                $time = $row['T_time'];
                                                                                


                                                                                echo "
                                                                         <tr class='odd'>
                                                                        <td class='dtr-control sorting_1' tabindex='0'> $trip</td>
                                                                        <td>$passport</td>
                                                                        <td>$country</td>
                                                                        <td>$time</td>
                                                                        <td class='text-right'>
                                                                            <a href='edit_trip.php?ed=$trip' class='btn btn-outline-info btn-rounded'>edit<i class='fas fa-pen'></i></a>
                                                                            <a href='del_trip.php?dl=$trip' class='btn btn-outline-danger btn-rounded'>delete<i class='fas fa-trash'></i></a>
                                                                        </td>
                                                                        </tr>";
                                                                            }
                                                                            mysqli_close($conn);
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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
                </div>
               