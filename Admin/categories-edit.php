<?php include('includes/header.php'); ?>

<div class="container-fluid px-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h4 class="mb-0">Edit Category
                <a href="categories.php" class="btn btn-primary float-end">Back</a>
            </h4>
        </div>
        <div class="card-body">
            <?php alertMessage(); ?>
            <form action="code.php" method="POST">


                <?php

                $parmValue = checkParamId('id');
                if (!is_numeric($parmValue)) {
                    echo '<h5>' . $parmValue . '</h5>';
                    return false;
                }
                echo $parmValue;
                $category = getById('categories', $parmValue);
                if ($category['status'] == 200) {
                ?>


                    <input type="hidden" name="categoryId" value="<?= $category['data']['id']; ?>">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="">Name *</label>
                            <input type="text" name="name" value="<?= $category['data']['name']; ?>" required class="form-control">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="">Description *</label>
                            <textarea name="description" required class="form-control" rows="3" value="<?= $category['data']['description']; ?>"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label for="">Status (UnChecked=Visible,Checked=Hodden) *</label>
                            <br />
                            <input type="checkbox" name="status" value="<?= $category['data']['status'] == true ? 'checked' : ''; ?>" style="width: 30px;height:30px;">
                        </div>

                        <div class="col-md-12 mb-3 text-end">
                            <br />
                            <button type="submit" name="saveCategory" class="btn btn-primary">Save</button>
                        </div>
                    </div>

                <?php
                } else {
                    echo '<h5>' . $category['message'] . '</h5>';
                }

                ?>






            </form>
        </div>
    </div>

</div>





<?php include('includes/footer.php'); ?>