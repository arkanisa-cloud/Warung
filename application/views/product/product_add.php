<form id="form-create-product">
    <div class="form-floating">
        <input type="text" class="form-control mb-3" id="product_name" name="product_name" required>
        <label for="product_name">Product Name</label>
    </div>

    <select class="form-control mb-3" name="id_category" id="id_category" required>
        <option value="">Select Category</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= $category->id_category ?>"><?= $category->category_name ?></option>
        <?php endforeach; ?>
    </select>

    <div class="form-floating">
        <input type="number" class="form-control mb-3" id="price" name="price" required>
        <label for="price">Price</label>
    </div>

    <textarea class="form-control" name="description" placeholder="Product description..." required></textarea>

    <div class="text-end mt-3">
        <button class="btn btn-dark btn-submit">Save</button>
    </div>

</form>