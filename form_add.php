<form method="POST" action="index.php" class="product-form">
    <input type="hidden" name="action" value="add">
    
    <div class="form-group">
        <label for="name">Nama Produk:</label>
        <input type="text" id="name" name="name" required>
    </div>
    
    <div class="form-group">
        <label for="description">Deskripsi:</label>
        <textarea id="description" name="description" rows="3" required></textarea>
    </div>
    
    <div class="form-group">
        <label for="price">Harga (Rp):</label>
        <input type="number" id="price" name="price" min="0" step="1000" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Tambah Produk</button>
</form>