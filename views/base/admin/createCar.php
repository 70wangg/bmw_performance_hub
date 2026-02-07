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
                                <select name="model_id" id="model_id" class="form-select" required>
                                    <option value="" selected disabled>-- Select Series --</option>
                                    <?php foreach($danhSachModel as $dongXe): ?>
                                        <option value="<?= $dongXe['id'] ?>">
                                            <?= $dongXe['ten_dong_xe'] ?> (<?= $dongXe['the_he'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold text-primary">Specific Version (Trim/Engine)</label>
                                <select name="version_id" id="car_version_select" class="form-select" required>
                                    <option value="" selected disabled>-- Select base model first --</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Owner Name</label>
                                <input type="text" name="owner_name" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">License Plate</label>
                                <input type="text" name="license_plate" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Exterior Color</label>
                                <input type="text" name="color" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Upload Photo</label>
                                <input type="file" name="image" class="form-control" accept="image/*" required>
                            </div>

                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-bold">Tuning Specs</label>
                                <textarea name="description" class="form-control" rows="3"></textarea>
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

<script>
document.getElementById('model_id').addEventListener('change', function() {
    const modelId = this.value;
    const versionSelect = document.getElementById('car_version_select');

    if (!modelId) {
        versionSelect.innerHTML = '<option value="">-- Select base model first --</option>';
        return;
    }

    versionSelect.innerHTML = '<option value="">Loading...</option>';

    fetch(`/admin/cars/get-versions/${modelId}`)
        .then(res => res.json())
        .then(data => {
            versionSelect.innerHTML = '<option value="" disabled selected>-- Select Specific Version --</option>';

            data.forEach(item => {
                const option = document.createElement('option');
                option.value = item.version_name; 
                option.textContent = item.version_name;
                versionSelect.appendChild(option);
            });
        })
        .catch(() => {
            versionSelect.innerHTML = '<option value="">Error loading data</option>';
        });
});
</script>


<?php require_once('layouts/footer.php'); ?>
