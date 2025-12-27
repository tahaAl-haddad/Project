<?php
    include_once "header2.php";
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
                                            <a href="add_trip.php" class="btn btn-outline-success btn-classic" style="border-radius:0%">Add <i class="fas fa-plus-circle"></i></a>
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
                                                                                <th  class="sorting_asc" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 81px;" aria-label="Name: activate to sort column descending" aria-sort="ascending">country noumber</th>
                                                                                <th  class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 234px;" aria-label="Email: activate to sort column ascending">country name</th>
                                                                                <th  class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 106px;" aria-label="Role: activate to sort column ascending">price</th>
                                                                              <!--  <th  class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 55px;" aria-label="Type: activate to sort column ascending">Time</th>-->
      
                                                                                    <div class="col-sm-12 col-md-6">

                                                                                        <!--  -->
                                                                                </th>

                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <?php
                                                                            require_once('../config.php');
                                                                            $sql = "select C_id,C_name,C_price from country";
                                                                            $result = mysqli_query($conn, $sql);
                                                                            if (!$result) {
                                                                                die("Selected Error");
                                                                            }
                                                                            while ($row = mysqli_fetch_assoc($result)) {
                                                                                $countryNo = $row['C_id'];
                                                                                $countryName = $row['C_name'];
                                                                                $countryPrice = $row['C_price'];
                                                                              //  $time = $row['T_time'];
                                                                                


                                                                                echo "
                                                                         <tr class='odd'>
                                                                        <td class='dtr-control sorting_1' tabindex='0'> $countryNo</td>
                                                                        <td>$countryName</td>
                                                                        <td>$countryPrice</td
                                                                        
                                                                         
                                                                        <td class='text-right'>
                                                                            <a href='edit_country.php?ed=$countryNo' class='btn btn-outline-info btn-rounded'>edit<i class='fas fa-pen'></i></a>
                                                                            <a href='del_country.php?dl=$countryNo' class='btn btn-outline-danger btn-rounded'>delete<i class='fas fa-trash'></i></a>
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
               