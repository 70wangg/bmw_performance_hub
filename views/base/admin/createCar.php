<?php require_once('layouts/header.php'); ?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-success">
                        <i class="bi bi-plus-circle-fill me-2"></i>Add New Vehicle
                    </h5>
                    <a href="/admin/cars" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                </div>
                <div class="card-body p-4">
                    <form action="/admin/cars/store" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Base Model Series</label>
                                <select onchange="showSanPham(this)" name="model_id" id="model_id" class="form-select"
                                    required>
                                    <option value="" selected disabled>-- Select Series --</option>
                                    <?php if (!empty($danhSachModel)): ?>
                                        <?php foreach ($danhSachModel as $dongXe): ?>
                                            <option value="<?= $dongXe['id'] ?>">
                                                <?= $dongXe['name'] ?> (<?= $dongXe['generation'] ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold text-primary">Specific Version (Trim/Engine)</label>
                                <select name="version_id" id="car_version_select" class="form-select" required>
                                    <option value="">-- Please select a model first --</option>
                                </select>
                                <small class="text-muted">Select base model above to load available versions.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Owner Name</label>
                                <input type="text" name="owner_name" class="form-control" placeholder="Enter owner name"
                                    required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">License Plate</label>
                                <input type="text" name="license_plate" class="form-control"
                                    placeholder="e.g. 30A-123.45" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Exterior Color</label>
                                <input type="text" name="color" class="form-control" placeholder="e.g. Alpine White"
                                    required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Upload Photo</label>
                                <input type="file" name="image" class="form-control" accept="image/*" required>
                            </div>

                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-bold">Tuning Specs</label>
                                <textarea name="description" class="form-control" rows="3"
                                    placeholder="List modifications (Stage 1, Exhaust, Wheels...)"></textarea>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success py-2 fw-bold">Add Vehicle</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function showSanPham(element) {
        var modelId = element.value;
        var $select = $('#car_version_select');

        // Nếu không có giá trị (chọn lại dòng mặc định)
        if (!modelId) {
            $select.html('<option value="">-- Please select a model first --</option>');
            return;
        }

        var url = "/api/get-all-danhmuc/" + modelId;

        $.ajax({
            url: url,
            type: "GET",
            dataType: 'json',
            beforeSend: function () {
                // Hiển thị trạng thái đang tải dữ liệu
                $select.html('<option value="">Loading versions...</option>');
            },
            success: function (result) {
                $select.empty();

                // Kiểm tra nếu API trả về mảng dữ liệu hợp lệ
                if (result && result.data && result.data.length > 0) {
                    $select.append('<option value="" selected disabled>-- Select Version --</option>');
                    $.each(result.data, function (index, item) {
                        $select.append(
                            $('<option>', {
                                value: item.id,
                                text: item.name // Đảm bảo trường 'name' này khớp với dữ liệu từ getModelList
                            })
                        );
                    });
                } else {
                    $select.append('<option value="">No versions found for this model</option>');
                }
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error: " + status + " - " + error);
                $select.html('<option value="">Error loading data. Try again.</option>');
            }
        });
    }
</script>

<?php require_once('layouts/footer.php'); ?>