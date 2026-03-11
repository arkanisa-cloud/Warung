<form id="form-create-stock">
    <select class="form-control mb-3" name="id_product" id="id_product" required>
        <option value="">Select Product</option>
        <?php foreach ($products as $product): ?>
            <option value="<?= $product->id_product ?>"><?= $product->product_name ?></option>
        <?php endforeach ?>
    </select>

    <div class="form-floating">
        <input class="form-control mb-3" type="number" name="stock" id="stock" required>
        <label for="stock">Stock</label>
    </div>

    <div class="text-end mb-3">
        <button class="btn btn-primary btn-submit">Save</button>
    </div>
</form>