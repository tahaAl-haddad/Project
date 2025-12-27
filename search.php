
<?php
$server = "localhost"; 
$username = "root";
$password = "";
$database = "ariline_db";
$conn = mysqli_connect ($server,$username,$password,$database);
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_GET['submit-search'])){
    $search=$conn->prepare("SELECT * FROM country where C_name LIKE ? OR C_price LIKE ?");
    $search_value="%".$_GET['search']."%";//علامة باقي القسمه يسمح بالبحث عن أي جزء من النص


    $search->bind_param('ss', $search_value, $search_value);
    $search->execute();
    $result = $search->get_result();
    if($result->num_rows > 0){
        echo "<table border='1'>";
        echo "<tr><th>Country Name</th><th>Price</th></tr>";
        while ($row = $result->fetch_assoc()){
            echo "<tr>";
            echo "<td>".$row['C_name']."</td>";
            echo "<td>".$row['C_price']."</td>";
            echo "</tr>";
        }
        echo "</table>";
    }else{
        echo "There are no results matching your search";
    }
}
?>
<form  method="GET">
    <input style = "  width: 100%;
    padding: 10px;
    margin: 5px 0 20px;
    display: inline-block;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;" type="text" name="search" placeholder="Search">
    <button style=" background-color: #4CAF50;
    color: white;
    border: none;
    padding: 10px 20px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 10px 2px;
    cursor: pointer;
    border-radius: 5px;" type="submit" name="submit-search">Search</button>
</form>
