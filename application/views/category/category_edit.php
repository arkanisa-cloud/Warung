<form id="form-edit-category">
    <input type="hidden" id="id_category" name="id_category" value="<?= $category->id_category?>">

    <div class="form-floating">
        <input type="text" class="form-control mb-3" id="category_name" name="category_name"
            value="<?= $category->category_name ?>" required>
        <label for="category_name">Category Name</label>
    </div>

    <div class="text-end mt-3">
        <button class="btn btn-dark btn-submit ">Submit</button>
    </div>
</form>