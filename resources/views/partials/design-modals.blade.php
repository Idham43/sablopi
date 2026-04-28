<div class="modal-overlay" id="uploadModal">
    <div class="modal-content">
        <button class="close-modal-btn" data-modal-id="uploadModal">&times;</button>
        <p class="text-muted small mt-2">Maksimal ukuran file: 5 MB</p>
        <h5 class="font-weight-bold"><i class="fas fa-image"></i> Upload Gambar</h5>
        <input type="file" class="form-control-file mt-2" id="imageUpload" accept="image/*">
    </div>
</div>

<div class="modal-overlay" id="textModal">
    <div class="modal-content">
        <button class="close-modal-btn" data-modal-id="textModal">&times;</button>
        <h5 class="font-weight-bold"><i class="fas fa-font"></i> Tambah Teks</h5>
        <input type="text" class="form-control" id="textInput" placeholder="Masukkan teks...">
        <label class="mt-2">Gaya Font:</label>
        <select class="form-control" id="fontFamilySelect">
            <option value="Arial, sans-serif">Arial</option>
            <option value="Verdana, sans-serif">Verdana</option>
            <option value="Georgia, serif">Georgia</option>
            <option value="'Courier New', monospace">Courier New</option>
            <option value="'Brush Script MT', cursive">Brush Script</option>
            <option value="'Impact', sans-serif">Impact</option>
        </select>
        <label class="mt-2">Warna Teks:</label>
        <div class="color-options" id="textColorOptions"></div>
        <button class="btn btn-primary btn-block mt-3" id="addTextBtn">Tambah Teks</button>
    </div>
</div>