<?php include('includes/header.php'); ?>

<div class="container-fluid px-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h4 class="mb-0">Add Category
                <a href="customer.php" class="btn btn-primary float-end">Back</a>
            </h4>
        </div>
        <div class="card-body">
            <?php alertMessage(); ?>
            <form action="code.php" method="POST">
                <div class="col-md-12 mb-3">
                    <label for="">Name *</label>
                    <input type="text" name="name" required class="form-control">
                </div>
                 <div class="col-md-12 mb-3">
                    <label for="">Email</label>
                    <input type="email" name="email" required class="form-control">
                </div>
                 <div class="col-md-12 mb-3">
                    <label for="">phone</label>
                    <input type="number" name="phone" required class="form-control">
                </div>
               

                   <div class="col-md-6">
                    <label for="">Status (UnChecked=Visible,Checked=Hodden) *</label>
                    <br/>
                   <input type="checkbox" name="status" style="width: 30px;height:30px;">
                </div>

                <div class="col-md-12 mb-3 text-end">
                    <br/>
                    <button type="submit" name="saveCustomer" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>

</div>





<?php include('includes/footer.php'); ?>