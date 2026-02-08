<?php require_once('layouts/header.php'); ?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-warning">
                        <i class="bi bi-pencil-square me-2"></i>Edit Configuration:
                        <?= $xe['version_name'] ?: 'Unnamed Vehicle' ?>
                    </h5>
                    <a href="/admin/cars" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                </div>
                <div class="card-body p-4">
                    <form action="/admin/cars/update/<?= $xe['id'] ?>" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $xe['id'] ?>">

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Base Model Series</label>
                                <select onchange="showSanPham(this)" name="model_id" id="model_id" class="form-select"
                                    required>
                                    <option value="" disabled>-- Select Series --</option>
                                    <?php if (!empty($danhSachModel)): ?>
                                        <?php foreach ($danhSachModel as $dongXe): ?>
                                            <option value="<?= $dongXe['id'] ?>" <?= $xe['model_id'] == $dongXe['id'] ? 'selected' : '' ?>>
                                                <?= $dongXe['name'] ?> (<?= $dongXe['generation'] ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold text-primary">Specific Version (Trim/Engine)</label>
                                <select name="car_id" id="car_version_select" class="form-select" required>
                                    <option value="<?= $xe['version_id'] ?>" selected><?= $xe['version_name'] ?>
                                    </option>
                                </select>
                                <small class="text-muted">Select base model above to load available versions.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Owner Name</label>
                                <input type="text" name="owner_name" class="form-control"
                                    value="<?= $xe['owner_name'] ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">License Plate</label>
                                <input type="text" name="license_plate" class="form-control"
                                    value="<?= $xe['license_plate'] ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Exterior Color</label>
                                <input type="text" name="color" class="form-control" value="<?= $xe['color'] ?>"
                                    required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Update Photo (Optional)</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                                <?php if (!empty($xe['image'])): ?>
                                    <div class="mt-2 d-flex align-items-center">
                                        <img src="/<?= $xe['image'] ?>" class="rounded shadow-sm border"
                                            style="width: 80px; height: 50px; object-fit: cover;">
                                        <span class="ms-2 small text-muted">Current Photo</span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-bold">Tuning / Modification Specs</label>
                                <textarea name="description" class="form-control" rows="3"
                                    placeholder="e.g. Stage 2 Remap, Akrapovic Exhaust..."><?= $xe['description'] ?></textarea>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning py-2 fw-bold text-dark">
                                <i class="bi bi-check-circle-fill me-1"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-4.0.0.js" integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U="
    crossorigin="anonymous"></script>
<script>
    function showSanPham(element) {
        console.log(element.value);
        var url = "/api/get-all-danhmuc/" + element.value;
        console.log(url);

        $.ajax({
            url: url,
            data: {},
            dataType: 'json',
            type: "GET",
            success: function (result) {
                console.log(result);
                console.log(1);
                // Lấy phần tử select
                var $select = $('#car_version_select');

                // Xóa hết option cũ
                $select.empty();

                // Thêm option mới từ result.data
                $.each(result.data, function (index, item) {
                    $select.append(
                        $('<option>', {
                            value: item.id,
                            text: item.name
                        })
                    );
                });

            },
            error: function (xhr, status, error) {
                console.log("Lỗi AJAX: " + status + " - " + error);
            }
        });
    }

</script>

<?php require_once('layouts/footer.php'); ?>