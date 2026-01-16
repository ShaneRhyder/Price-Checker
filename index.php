<?php
include("connect.php");
//Variables For Price Checking
$btnState = "";
$productBarcode = "";
$newProductName = "";
$newProductPrice = "";
$clearInput = "";

if (isset($_POST['barcode'])) {
    $productBarcode = $_POST['barcode'];
}

//Query for displaying products
$query = "SELECT * FROM products WHERE isDeleted = 'No' AND barCode='$productBarcode'";
$result = executeQuery($query);

//Query for Updating Data
if (isset($_POST['saveBtn'])) {
    $newProductName = isset($_POST['productName']) ? $_POST['productName'] : '';
    $newProductPrice = isset($_POST['productPrice']) ? $_POST['productPrice'] : '';
    $newWholeSale = isset($_POST['wholeSale']) ? $_POST['wholeSale'] : '';
    $newQuantityPerSet = isset($_POST['quantityPerSet']) ? $_POST['quantityPerSet'] : '';
    $newHalfSet = isset($_POST['halfSet']) ? $_POST['halfSet'] : '';
    $newSet = isset($_POST['wholeSet']) ? $_POST['wholeSet'] : '';
    $newBox = isset($_POST['box']) ? $_POST['box'] : '';

    $editQuery = "UPDATE products SET productName='$newProductName', piece='$newProductPrice', wholeSale='$newWholeSale', halfSet='$newHalfSet', quantityPerSet='$newQuantityPerSet', halfSet='$newHalfSet', wholeSet='$newSet', box='$newBox' WHERE barCode='$productBarcode'";
    $editResult = executeQuery($editQuery);

    $productBarcode = $productBarcode;

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

//Query for Deleting Data
if (isset($_POST['deleteBtn'])) {
    $deleteQuery = "DELETE FROM products WHERE barCode='$productBarcode'";
    $deleteResult = executeQuery($deleteQuery);

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

//Add Product Section
$checkDuplicates = "";

if (isset($_POST['submitBtn'])) {
    $productBarCode = $_POST['inputBarCode'];
    $newProductName = $_POST['inputName'];
    $newPiece = $_POST['inputPiece'];
    $newWholeSale = $_POST['inputWholeSale'];
    $newQuantityPerSet = $_POST['inputQuantityPerSet'];
    $newHalfSet = $_POST['inputHalfSet'];
    $newSet = $_POST['inputSet'];
    $newBox = $_POST['inputBox'];


    $selectQuery = "SELECT * FROM products WHERE barCode='$productBarCode'";
    $selectResult = executeQuery($selectQuery);

    if (mysqli_num_rows($selectResult) > 0) {
        $checkDuplicates = "true";
    } else {
        $addQuery = "INSERT INTO `products`(`barCode`, `productName`, `piece`, `wholeSale`, `quantityPerSet`, `halfSet`, `wholeSet`, `box`, `isDeleted`) 
  SELECT '$productBarCode', '$newProductName', '$newPiece', '$newWholeSale', '$newQuantityPerSet', '$newHalfSet', '$newSet', '$newBox', 'No' 
  WHERE NOT EXISTS (SELECT * FROM `products` WHERE barCode = '$productBarCode')";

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
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
    <script>
        function confirmButton() {
            let answer = confirm("Confirm Delete?");

            if (answer) {
                document.getElementById("deleteProduct").click();
                console.log("true");
            } else {
                console.log("false");
            }
        }
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("barcode").focus();
            document.getElementById("barcode").value = "";
        });
    </script>
</head>

<body onload="btnState()" class="d-flex justify-content-center align-items-center mx-3 p-4" style="background-color: bisque; min-height: 100vh; overflow-y: auto;">
    <div class="container border rounded bg-white shadow p-4 position-relative">
        <!-- Top Center Section -->
        <div class="d-flex align-items-start justify-content-center flex-column row-gap-3">
            <div class="mb-auto w-10">
                <form method="POST" autocomplete="off">
                    <input type="number" class="form-control w-100 border-dark" placeholder="Barcode" name="barcode" id="barcode" value="<?php echo $productBarcode ?>" autocomplete="off">
                </form>
            </div>

            <div class="mx-auto">
                <h1 class="fw-bold copper-plate" style="color: #4d94d8;">F. SILVERO's STORE</h1>
                <h1 class="fw-bold text-center">Price Checker</h1>
            </div>

            <div class="d-flex flex-column row-gap-3 my-auto w-100">
                <?php
                if (mysqli_num_rows($result) > 0) {
                    $btnState = "false";
                    while ($products = mysqli_fetch_assoc($result)) {
                ?>
                        <div class="col-12">
                            <form method="POST" id="editProduct" autocomplete="off">
                                <input required type="hidden" name="barcode" value="<?php echo $productBarcode; ?>">
                                <div class="mx-auto mb-1" style="width:75%;" onclick="focusBarcode();">
                                    <p class="fw-bold mb-1">Prouct Name</p>
                                    <input required type="text" class="fw-bold text-center form-control mx-auto my-auto border-dark text-responsive" placeholder="Name"
                                        value="<?php echo $products['productName'] ?>" name="productName" id="productName" autocomplete="off" readonly style="background-color: rgb(255, 255, 255); color: grey;">
                                </div>

                                <div class="mx-auto mb-1" style="width:75%;" onclick="focusBarcode();">
                                    <p class="fw-bold mb-1">Piece</p>
                                    <input required type="text" class="fw-bold text-center form-control mx-auto my-auto border-dark text-responsive" placeholder="Piece"
                                        value="<?php echo $products['piece'] ?>" name="productPrice" id="productPrice" autocomplete="off" readonly style="background-color: rgb(255, 255, 255); color: grey;">
                                </div>

                                <div class="mx-auto mb-1" style="width:75%;" onclick="focusBarcode();">
                                    <p class="fw-bold mb-1">Whole Sale</p>
                                    <input required type="text" class="fw-bold text-center form-control mx-auto my-auto border-dark text-responsive" placeholder="Whole Sale"
                                        value="<?php echo $products['wholeSale'] ?>" name="wholeSale" id="wholeSale" autocomplete="off" readonly style="background-color: rgb(255, 255, 255); color: grey;">
                                </div>

                                <div class="mx-auto mb-1" style="width:75%;" onclick="focusBarcode();">
                                    <p class="fw-bold mb-1">Quantity Per Set</p>
                                    <input required type="text" class="fw-bold text-center form-control mx-auto my-auto border-dark text-responsive" placeholder="Quantity Per Set"
                                        value="<?php echo $products['quantityPerSet'] ?>" name="quantityPerSet" id="quantityPerSet" autocomplete="off" readonly style="background-color: rgb(255, 255, 255); color: grey;">
                                </div>

                                <div class="mx-auto mb-1" style="width:75%;" onclick="focusBarcode();">
                                    <p class="fw-bold mb-1">Half-Set</p>
                                    <input required type="text" class="fw-bold text-center form-control mx-auto my-auto border-dark text-responsive" placeholder="Half-Set"
                                        value="<?php echo $products['halfSet'] ?>" name="halfSet" id="halfSet" autocomplete="off" readonly style="background-color: rgb(255, 255, 255); color: grey;">
                                </div>

                                <div class="mx-auto mb-1" style="width:75%;" onclick="focusBarcode();">
                                    <p class="fw-bold mb-1">Set</p>
                                    <input required type="text" class="fw-bold text-center form-control mx-auto my-auto border-dark text-responsive" placeholder="Set"
                                        value="<?php echo $products['wholeSet'] ?>" name="wholeSet" id="wholeSet" autocomplete="off" readonly style="background-color: rgb(255, 255, 255); color: grey;">
                                </div>

                                <div class="mx-auto mb-1" style="width:75%;" onclick="focusBarcode();">
                                    <p class="fw-bold mb-1">Case</p>
                                    <input required type="text" class="fw-bold text-center form-control mx-auto my-auto border-dark text-responsive" placeholder="box"
                                        value="<?php echo $products['box'] ?>" name="box" id="box" autocomplete="off" readonly style="background-color: rgb(255, 255, 255); color: grey;">
                                </div>

                                <div class="d-flex justify-content-start column-gap-2 row-gap-3 mx-auto mt-2 w-75">
                                    <button class="btn btn-primary" name="saveBtn" id="saveBtn" style="display: none;">
                                        <h5 class="my-auto">Save</h5>
                                    </button>
                                    <button class="btn btn-secondary" id="cancelBtn" style="display: none;" onclick="cancelEdit()">
                                        <h5 class="my-auto">Cancel</h5>
                                    </button>
                                </div>
                            </form>
                        </div>
                    <?php
                    }
                } else {
                    $btnState = "true";

                    echo "
                        <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            var myModal = new bootstrap.Modal(document.getElementById('exampleModal'));

                            if ($productBarcode === null) {
                                myModal.hide();
                            } else {
                                myModal.show();
                                document.getElementById('inputBarCode').value = " . $productBarcode . ";
                            }
                        });

                        
                        </script>
                        ";
                    ?>
                    <div class="col-12">
                        <div class="mx-auto mb-1" style="width:75%;" onclick="focusBarcode();">
                            <p class="fw-bold mb-1">Name</p>
                            <input readonly type="text" class="fw-bold text-center form-control mx-auto my-auto border-dark text-responsive" placeholder="Name"
                                value="" name="productNameEmpty" autocomplete="off" onclick="">
                        </div>

                        <div class="mx-auto mb-1" style="width:75%;" onclick="focusBarcode();">
                            <p class="fw-bold mb-1">Piece</p>
                            <input readonly type="text" class="fw-bold text-center form-control mx-auto my-auto border-dark text-responsive" placeholder="Piece"
                                value="" name="productPriceEmpty" autocomplete="off" onclick="">
                        </div>

                        <div class="mx-auto mb-1" style="width:75%;" onclick="focusBarcode();">
                            <p class="fw-bold mb-1">Whole Sale</p>
                            <input readonly type="text" class="fw-bold text-center form-control mx-auto my-auto border-dark text-responsive" placeholder="Whole Sale"
                                value="" name="productPriceEmpty" autocomplete="off" onclick="">
                        </div>

                        <div class="mx-auto mb-1" style="width:75%;" onclick="focusBarcode();">
                            <p class="fw-bold mb-1">Quantity Per Set</p>
                            <input readonly type="text" class="fw-bold text-center form-control mx-auto my-auto border-dark text-responsive" placeholder="Quantity Per Set"
                                value="" name="productPriceEmpty" autocomplete="off" onclick="">
                        </div>

                        <div class="mx-auto mb-1" style="width:75%;" onclick="focusBarcode();">
                            <p class="fw-bold mb-1">Half-Set</p>
                            <input readonly type="text" class="fw-bold text-center form-control mx-auto my-auto border-dark text-responsive" placeholder="Half-Set"
                                value="" name="productPriceEmpty" autocomplete="off" onclick="">
                        </div>

                        <div class="mx-auto mb-1" style="width:75%;" onclick="focusBarcode();">
                            <p class="fw-bold mb-1">Set</p>
                            <input readonly type="text" class="fw-bold text-center form-control mx-auto my-auto border-dark text-responsive" placeholder="Set"
                                value="" name="productPriceEmpty" autocomplete="off" onclick="">
                        </div>

                        <div class="mx-auto mb-1" style="width:75%;" onclick="focusBarcode();">
                            <p class="fw-bold mb-1">Case</p>
                            <input readonly type="text" class="fw-bold text-center form-control mx-auto my-auto border-dark text-responsive" placeholder="Case"
                                value="" name="productPriceEmpty" autocomplete="off" onclick="">
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>

        <!-- Bottom Right Buttons -->
        <div class="d-flex flex-row float-end bottom-0 end-0 mt-3">
            <!--<button onclick="window.location.href='view.php';" class="btn btn-primary me-2">
                <h3 class="my-auto">Add</h3>
            </button>-->

            <!-- Button trigger modal -->
            <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#exampleModal" onclick="addFocus();">
                <h3 class="my-auto">Add</h3>
            </button>

            <!-- Add Product Modal -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Add Product</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form method="POST" autocomplete="off" id="addProduct">
                            <div class="modal-body">
                                <p class="mb-1 fw-bold">Bar Code</p>
                                <input required type="text" class="form-control mb-1" name="inputBarCode" id="inputBarCode" placeholder="Bar Code">
                                <p class="mb-1 fw-bold">Product Name</p>
                                <input required type="text" class="form-control mb-1" name="inputName" id="inputName" placeholder="Product Name">
                                <p class="mb-1 fw-bold">Per Piece</p>
                                <input required type="number" step="any" class="form-control mb-1" name="inputPiece" id="inputPiece" placeholder="Price Per Piece">
                                <p class="mb-1 fw-bold">Whole Sale</p>
                                <input type="number" step="any" class="form-control mb-1" name="inputWholeSale" id="inputWholeSale" placeholder="Whole Sale">
                                <p class="mb-1 fw-bold">Quantity Per Set</p>
                                <input type="number" step="any" class="form-control mb-1" name="inputQuantityPerSet" id="inputQuantityPerSet" placeholder="Quantity Per Set">
                                <p class="mb-1 fw-bold">Half-Set</p>
                                <input type="number" step="any" class="form-control mb-1" name="inputHalfSet" id="inputHalfSet" placeholder="Half-Set">
                                <p class="mb-1 fw-bold">Set</p>
                                <input type="number" step="any" class="form-control mb-1" name="inputSet" id="inputSet" placeholder="Set">
                                <p class="mb-1 fw-bold">Case</p>
                                <input type="number" step="any" class="form-control mb-1" name="inputBox" id="inputBox" placeholder="Case">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="window.location.href='index.php';">Cancel</button>
                                <button name="submitBtn" class="btn btn-primary">Add Product</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <button class="btn btn-warning me-2" id="editBtn" onclick="enableInput()">
                <h3 class="my-auto">Edit</h3>
            </button>
            <button class="btn btn-danger" id="deleteBtn" onclick="confirmButton()">
                <h3 class="my-auto">Delete</h3>
            </button>
        </div>
    </div>

    <form method="POST" autocomplete="off">
        <input type="hidden" name="barcode" value="<?php echo $productBarcode; ?>">
        <button type="submit" name="deleteBtn" id="deleteProduct" style="display: none;"></button>
    </form>

    <!-- Bootstrap JS and Popper.js -->
    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('click', function(event) {
            const barcodeInput = document.getElementById('barcode');
            const target = event.target;

            // Check if the click was inside a disabled input container
            const disabledInput = target.closest('input:disabled');
            const isOutsideUI = !target.closest('input, button, select, textarea, .modal, .dropdown, .btn');

            // Focus if:
            // - Clicked on (or inside) a disabled input (except barcode itself)
            // - OR clicked outside all major interactive UI
            if ((disabledInput && disabledInput !== barcodeInput) || isOutsideUI) {
                barcodeInput.focus();
            }
        });
    </script>

    <script>
        var boolFocus = true;

        function focusBarcode() {
            if (boolFocus) {
                document.getElementById('barcode').focus();
            }
        }

        function enableInput() {
            boolFocus = false;
            var productNameInput = document.getElementById('productName');
            productNameInput.removeAttribute("readonly");
            productNameInput.style.color = "black";

            setTimeout(() => {
                productNameInput.focus();
                var length = productNameInput.value.length;
                productNameInput.setSelectionRange(length, length);
            }, 0);

            ['productPrice', 'wholeSale', 'quantityPerSet', 'halfSet', 'wholeSet', 'box'].forEach(id => {
                var input = document.getElementById(id);
                input.removeAttribute("readonly");
                input.style.color = "black";
            });

            document.getElementById('cancelBtn').style.display = "";
            document.getElementById('saveBtn').style.display = "";
        }

        function cancelEdit() {
            document.getElementById('barcode').focus;
        }

        function btnState() {
            var deleteBtnDisabled = document.getElementById('deleteBtn');
            var editBtnDisabled = document.getElementById('editBtn');

            deleteBtnDisabled.disabled = <?php echo $btnState ?>;
            editBtnDisabled.disabled = <?php echo $btnState ?>;


            if (deleteBtnDisabled.readonly && editBtnDisabled.readonly) {
                deleteBtnDisabled.style.color = "grey";
                editBtnDisabled.style.color = "grey";
            }
        }

        var modal = document.getElementById('exampleModal');

        modal.addEventListener('shown.bs.modal', function() {
            document.getElementById('inputBarCode').focus();
        });

        modal.addEventListener('hidden.bs.modal', function() {
            window.location.href = 'index.php';
        });
    </script>
    <!-- Computation for sets -->
    <script>
        //For Adding Products
        var addSetPrice = document.getElementById('inputQuantityPerSet')
        var addWholeSale = document.getElementById('inputWholeSale');
        var addHalfSet = document.getElementById('inputHalfSet');
        var addSet = document.getElementById('inputSet');

        var addInputs = document.querySelectorAll('#inputQuantityPerSet, #inputWholeSale');

        addInputs.forEach(function(input) {
            input.addEventListener('input', function() {
                var addPrice = parseFloat(addWholeSale.value);
                var addQuantityPerSet = parseFloat(addSetPrice.value);
                addHalfSet.value = !isNaN(addPrice) ? (addPrice * addQuantityPerSet / 2).toFixed(2) : 0;
                addSet.value = !isNaN(addPrice) ? (addPrice * addQuantityPerSet).toFixed(2) : 0;
            });
        });

        //For Editing Products
        var editSetPrice = document.getElementById('quantityPerSet')
        var editWholeSale = document.getElementById('wholeSale');
        var editHalfSet = document.getElementById('halfSet');
        var editSet = document.getElementById('wholeSet');

        var editInputs = document.querySelectorAll('#quantityPerSet, #wholeSale');

        editInputs.forEach(function(input) {
            input.addEventListener('input', function() {
                var editPrice = parseFloat(editWholeSale.value);
                var editQuantityPerSet = parseFloat(editSetPrice.value);
                editHalfSet.value = !isNaN(editPrice) ? (editPrice * editQuantityPerSet / 2).toFixed(2) : 0;
                editSet.value = !isNaN(editPrice) ? (editPrice * editQuantityPerSet).toFixed(2) : 0;
            });
        });

        var addForm = document.getElementById('addProduct');

        addForm.addEventListener("keydown", function(event) {
            if (event.key === "Enter") {
                event.preventDefault();
            }
        });

        var editForm = document.getElementById('editProduct')

        editForm.addEventListener("keydown", function(event) {
            if (event.key === "Enter") {
                event.preventDefault();
            }
        });
    </script>
</body>

</html>