<form id="form-edit-product">
    <input type="hidden" name="id_product" value="<?= $product->id_product ?>">

    <div class="form-floating">
        <input type="text" class="form-control mb-3" id="product_name" name="product_name"
            value="<?= $product->product_name ?>" required>
        <label for="product_name">Product Name</label>
    </div>

    <select class="form-control mb-3" name="id_category" id="id_category" required>
        <option value="">Select Category</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= $category->id_category ?>" <?= $category->id_category == $product->id_category ? 'selected' : '' ?>>
                <?= $category->category_name ?>
            </option>
        <?php endforeach; ?>
    </select>

    <div class="form-floating">
        <input type="number" class="form-control mb-3" id="price" name="price" value="<?= $product->price ?>" required>
        <label for="price">Price</label>
    </div>

    <textarea class="form-control" name="description" placeholder="Product description..."
        required><?= $product->description ?></textarea>

    <div class="text-end mt-3">
        <button class="btn btn-dark btn-submit">Save</button>
    </div>

</form>