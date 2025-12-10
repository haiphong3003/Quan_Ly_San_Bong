<?php
$page_title = 'Danh sách sân - TOP1DATSAN';
$base_url = '..';
require_once '../includes/header.php';
?>

<div class="site-section">
    <div class="container">
        <h2 class="text-center mb-5">DANH SÁCH SÂN</h2>
        
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="loai_san">Lọc theo loại sân:</label>
                    <select class="form-control" id="loai_san">
                        <option value="">Tất cả loại sân</option>
                        <option value="5">Sân 5 người</option>
                        <option value="7">Sân 7 người</option>
                        <option value="11">Sân 11 người</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="quan">Lọc theo quận:</label>
                    <select class="form-control" id="quan">
                        <option value="">Tất cả quận</option>
                        <!-- Các option quận sẽ được thêm vào bằng JavaScript -->
                    </select>
                </div>
            </div>
        </div>

        <div class="row" id="danh-sach-san">
            <!-- Danh sách sân sẽ được thêm vào đây bằng JavaScript -->
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?> 