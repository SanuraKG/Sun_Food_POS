<?php include('includes/header.php'); ?>

<div class="container-fluid px-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h4 class="mb-0">Orders
                <a href="products.php" class="btn btn-primary float-end">Back</a>
            </h4>
        </div>
        <div class="card-body">
            <?php
            $query =  "SELECT o. * , c.* FROM orders o, customers c WHERE c.id = o.customer_id ORDER BY o.id DESC";
            $order = mysqli_query($conn, $query);
            if ($orders) {
                if (mysqli_num_rows($orders) > 0) {

                    ?>

                    <table class="table table-stripped table-borderd align-items-center justify-content-center">
                        <thead>
                            <tr>
                                <th>Tracking No</th>
                                 <th>C Name</th>
                                  <th>C Phone</th>
                                   <th>Order Date</th>
                                   <th>Order Status</th>
                                    <th>Payment Status</th>
                                    <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($orders as $orderItem) : ?>
                                <tr>
                                    <td class="fw-bold"><?= $orderItem['tracking_no'];?></td>
                                    <td><?=$orderItem['name'];?></td>
                                    <td><?=$orderItem['phone'];?></td>
                                    <td><?=date('d M, Y',strtotime($orderItem['order_date']));?></td>
                                    <td><?=$orderItem['order_status'];?></td>
                                    <td><?=$orderItem['payment_mode'];?></td>
                                    <td>
                                        <a href="orders-view.php?<?= $orderItem['tracking_no']; ?>" class="btn btn-info mb-0 px-2 btn-sm">View</a>
                                        <a href="orders-view-print.php?track=<? $orderItem['tracking_no']; ?>" class="btn btn-primary mb-0 px-2 btn-sm">Print</a>
                                    </td>
                                </tr>
                                <?php endforeach;?>
                               
                        </tbody>

                    </table>
                    <?php
                } else {

                    echo "<h5> No RecordsAvailable</h5>";
                }
            } else {
                echo "<h5>SOmething Went Wrong</h5> ";
            }


            ?>





        </div>
    </div>
 
</div>





<?php include('includes/footer.php'); ?>