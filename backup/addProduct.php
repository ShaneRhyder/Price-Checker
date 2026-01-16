<?php
include("connect.php");

$checkDuplicates = "";

if (isset($_POST['submitBtn'])) {
  $productBarcode = $_POST['barcode'];
  $newProductName = $_POST['productName'];
  $newProductPrice = $_POST['productPrice'];

  $selectQuery = "SELECT * FROM products WHERE barCode='$productBarcode'";
  $selectResult = executeQuery($selectQuery);

  if (mysqli_num_rows($selectResult) > 0) {
    $checkDuplicates = "true";
  } else {
    $addQuery = "INSERT INTO `products`(`barCode`, `productName`, `piece`, `isDeleted`) 
  SELECT '$productBarcode', '$newProductName', '$newProductPrice', 'No' 
  WHERE NOT EXISTS (SELECT * FROM `products` WHERE barCode = '$productBarcode')";

    $addResult = executeQuery($addQuery);
    $checkDuplicates = "false";
    header("Location: index.php");
    exit();
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inventory Management</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      document.getElementById("barcode").focus();

      console.log("<?php echo $checkDuplicates; ?>");
    });
  </script>
</head>

<body class="d-flex justify-content-center align-items-center vh-100 mx-3" style="background-color: palevioletred;">
  <div class="container border rounded bg-white shadow p-4 position-relative" style="max-width: 1280px; height: 80%;">
    <!-- Top Center Section -->
    <div class="d-flex align-items-start justify-content-center flex-column row-gap-3" style="height: 70%;">
      <div class="mb-auto w-10">
        <form method="POST">
          <input required type="text" class="form-control w-100" placeholder="Barcode" name="barcode" id="barcode" value="" autocomplete="off">
      </div>

      <div class="mx-auto">
        <h1>Add Product</h1>
      </div>

      <div class="d-flex flex-column row-gap-3 my-auto w-100">

        <div>
          <input required type="text" class="text-center form-control mx-auto" placeholder="Name"
            value="" name="productName" id="productName" autocomplete="off" style="font-size: 5vw; width:75%; background-color: rgb(145, 189, 255);">
        </div>

        <div>
          <input required type="text" class="text-center form-control mx-auto" placeholder="Price"
            value="" name="productPrice" id="productPrice" autocomplete="off" style="font-size: 5vw; width:75%; background-color: rgb(248, 111, 111);">
        </div>
        <div class="d-flex justify-content-start column-gap-2 row-gap-3 mx-auto my-auto w-75">
          <button class="btn btn-primary" name="submitBtn" onclick="duplicateAlert();">
            <h5 class="my-auto">Submit</h5>
          </button>
          </form>
          <button class="btn btn-secondary" onclick="window.location.href='index.php';">
            <h5 class="my-auto">Cancel</h5>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS and Popper.js -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>