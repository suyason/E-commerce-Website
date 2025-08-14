<?php
include ("config.php");
include ("util.php");
if (isset($_POST["submit"])) {

   $target_file = upload_image($_FILES);

   $name = $_POST["name"];
   $price = $_POST["price"];
   $conn->query("insert into product_name_price(name,price) values('$name',$price)");
   $id = mysqli_insert_id($conn);
    $stmt = $conn->prepare("insert into products(pnp,image,brand,quantity) values(?,?,?,?)");
    $stmt->bind_param("issi",$id,$target_file,$_POST["brand"],$_POST["quantity"]);

    $stmt->execute();
    header("location: viewProducts.php");
}else {
    echo "something went wrong";
}
?>