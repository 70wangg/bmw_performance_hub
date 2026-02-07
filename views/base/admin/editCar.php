<?php require_once('layouts/header.php'); ?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-warning"> 
                        <i class="bi bi-pencil-square me-2"></i>Edit Configuration: <?= $xe['car_name'] ?: 'Unnamed Vehicle' ?>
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
                                <select name="model_id" id="model_id" class="form-select" required>
                                    <option value="" disabled>-- Select Series --</option>
                                    <?php if(!empty($danhSachModel)): ?>
                                        <?php foreach($danhSachModel as $dongXe): ?>
                                            <option value="<?= $dongXe['id'] ?>" <?= $xe['model_id'] == $dongXe['id'] ? 'selected' : '' ?>>
                                                <?= $dongXe['ten_dong_xe'] ?> (<?= $dongXe['the_he'] ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold text-primary">Specific Version (Trim/Engine)</label>
                                <select name="car_name" id="car_version_select" class="form-select" required>
                                    <option value="<?= $xe['car_name'] ?>" selected><?= $xe['car_name'] ?></option>
                                    </select>
                                <small class="text-muted">Select base model above to load available versions.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Owner Name</label>
                                <input type="text" name="owner_name" class="form-control" value="<?= $xe['owner_name'] ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">License Plate</label>
                                <input type="text" name="license_plate" class="form-control" value="<?= $xe['license_plate'] ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Exterior Color</label>
                                <input type="text" name="color" class="form-control" value="<?= $xe['color'] ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Update Photo (Optional)</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                                <?php if (!empty($xe['image'])): ?>
                                    <div class="mt-2 d-flex align-items-center">
                                        <img src="/<?= $xe['image'] ?>" class="rounded shadow-sm border" style="width: 80px; height: 50px; object-fit: cover;">
                                        <span class="ms-2 small text-muted">Current Photo</span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-bold">Tuning / Modification Specs</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="e.g. Stage 2 Remap, Akrapovic Exhaust..."><?= $xe['description'] ?></textarea>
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

<script>
document.getElementById('model_id').addEventListener('change', function() {
    const modelId = this.value;
    const versionSelect = document.getElementById('car_version_select');

    versionSelect.innerHTML = '<option value="">Loading versions...</option>';

    fetch(`/admin/cars/get-versions/${modelId}`)
        .then(response => response.json())
        .then(data => {
            versionSelect.innerHTML = '<option value="" selected disabled>-- Select Specific Version --</option>';
            data.forEach(item => {
                const option = document.createElement('option');
                option.value = item.version_name;
                option.textContent = item.version_name;
                versionSelect.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Error fetching versions:', error);
            versionSelect.innerHTML = '<option value="">Error loading data</option>';
        });
});
</script>

<?php require_once('layouts/footer.php'); ?>