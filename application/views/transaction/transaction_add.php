<form id="form-create-transaction">
    <select class="form-control mb-3" name="id_product" id="id_product" required>
        <option value="">Select Product</option>
        <?php foreach ($products as $product): ?>
            <option value="<?= $product->id_product ?>" data-price="<?= $product->price ?>"
                data-stock="<?= $product->stock ?>"><?= $product->product_name ?>
            </option>
        <?php endforeach ?>
    </select>

    <div class="form-floating">
        <input class="form-control mb-3" type="number" name="available_stock" id="available_stock" readonly>
        <label for="available_stock">Available Stock</label>
    </div>

    <div class="form-floating">
        <input class="form-control mb-3" type="number" name="total_transaction" id="total_transaction" required>
        <label for="total_transaction">Quantity</label>
    </div>

    <div class="form-floating">
        <input class="form-control mb-3" type="number" name="total_price" id="total_price" readonly>
        <label for="total_price">Price</label>
    </div>

    <div class="text-end mb-3">
        <button class="btn btn-primary btn-submit">Save</button>
    </div>
</form>