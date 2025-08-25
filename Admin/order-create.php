<?php include('includes/header.php'); ?>


<!-- Button trigger modal -->
<!-- <button type="button" class="btn btn-primary" data-toggle="modal" >
  Launch demo modal
</button> -->

<!-- Modal -->
<div class="modal fade" id="addCustomerModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Customer</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label >Enter Customer Name</label>
            <input type="text" class="form-control" id="c_name"/>
        </div>
           <div class="mb-3">
            <label >Enter Customer Phone No</label>
            <input type="text" class="form-control" id="c_phone"/>
        </div>
        
           <div class="mb-3">
            <label >Enter Customer Email (optional)</label>
            <input type="text" class="form-control" id="c_email"/>
        </div>
        

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary saveCustomer">Save</button>
      </div>
    </div>
  </div>
</div>


<div class="container-fluid px-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h4 class="mb-0">Create Order
                <a href="categories.php" class="btn btn-primary float-end">Back</a>
            </h4>
        </div>
        <div class="card-body">
            <?php alertMessage(); ?>

            <form action="order-code.php" method="POST">
                <div class="col-md-3 mb-3">
                    <label for="">Select Product </label>
                    <select name="product_id" class="form-select mySelect2">

                        <?php
                        $products =  getAll('products');
                        if ($products) {
                            if (mysqli_num_rows($products) > 0) {
                                foreach ($products as $prodItem) {
                        ?>
                                    <option value="<?= $prodItem['id']; ?>"><?= $prodItem['name']; ?></option>
                        <?php

                                }
                            } else {
                                echo '<option value="">No Product Found </option>';
                            }
                        } else {
                            echo '<option value="">Something Went Wrong </option>';
                        }



                        ?>
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label for="">Quantity</label>
                    <input type="number" name="quantity" value="1" class="form-control">
                </div>


                <div class="col-md-3 mb-3 text-end">
                    <br />
                    <button type="submit" name="addItem" class="btn btn-primary">Add Item</button>
                </div>
            </form>
        </div>
    </div>
    <div class="card-body" id="productArea">
        <?php
        if (isset($_SESSION['productItems'])) {
            $sessionProducts = $_SESSION['productItems'];
            if (empty($sessionProducts)) {
                unset($_SESSION['productItemId']);
                unset($_SESSION['productItems']);
            }
        ?>
            <div class="table-responsive mb-3" id="productContent">
                <table class="table table-borderd table-stripped">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total Price</th>
                            <th>Remove</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        foreach ($sessionProducts as $key => $item) :  ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= $item['name']; ?></td>
                                <td><?= $item['price']; ?></td>
                                <td>
                                    <div class="input-group qtyBox">
                                        <input type="hidden" value="<?= $item['product_id']; ?>" class="prodId">
                                        <button class="input-group-text decrement">-</button>
                                        <input type="text" value="<?= $item['quantity']; ?>" class="qty quantityInput" />
                                        <button class="input-group-text increment">+</button>
                                    </div>

                                </td>
                                <td><?= number_format($item['price'] * $item['quantity'], 0) ?></td>
                                <td>
                                    <a href="order-item-delete.php?index=<? $key; ?>" class="btn btn-danger">Remove</a>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-2">
                <hr>
                <div class="row">
                    <div class="col-md-4">
                        <label>Select Payment Mode</label>
                        <select id="payment_mode" class="form-select">
                            <option value="">-- Select Payement -- </option>
                            <option value="Cash Payment">Cash Payement</option>
                            <option value="Online Payement">Online Payement</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>Enter Customer Phone Number</label>
                        <input type="number" id="cphone" class="form-control" value="" />
                    </div>
                    <div class="col-md-4">
                        <br/>
                        <button type="button" class="btn btn-warning w-100 proceedToPlace" >Proceed  to place order</button>
                    </div>
                </div>
            </div>
        <?php
        } else {
            echo '<h5No Items Added</h5>';
        }
        ?>

    </div>


















    <?php

    // print_r($_SESSION['productItems']);

    ?>
</div>





<?php include('includes/footer.php'); ?>