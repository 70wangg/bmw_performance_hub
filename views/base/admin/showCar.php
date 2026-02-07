<?php require_once('layouts/header.php'); ?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-0">
                <?= $xe['car_name'] ?: '<span class="text-muted fst-italic">Unnamed Version</span>' ?>
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mt-1">
                    <li class="breadcrumb-item text-primary fw-bold"><?= $xe['ten_dong_xe'] ?></li>
                    <li class="breadcrumb-item active text-muted"><?= $xe['license_plate'] ?></li>
                </ol>
            </nav>
        </div>
        <div class="btn-group shadow-sm">
            <a href="/admin/cars" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
            <a href="/admin/cars/edit/<?= $xe['id'] ?>" class="btn btn-warning text-dark fw-bold">
                <i class="bi bi-pencil-square"></i> Edit Config
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm overflow-hidden rounded-4">
                <?php if (!empty($xe['image']) && file_exists($xe['image'])): ?>
                    <img src="/<?= $xe['image'] ?>" class="img-fluid w-100" style="object-fit: cover; height: 350px;" alt="BMW Photo">
                <?php else: ?>
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 350px;">
                        <i class="bi bi-camera-fill text-secondary opacity-25" style="font-size: 4rem;"></i>
                    </div>
                <?php endif; ?>
                
                <div class="card-body bg-dark text-white text-center py-3">
                    <h4 class="mb-0 fw-bold font-monospace letter-spacing-1"><?= $xe['license_plate'] ?></h4>
                    <small class="text-secondary opacity-75">System ID: #<?= $xe['id'] ?></small>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold border-bottom pb-2 mb-3 text-uppercase text-secondary" style="font-size: 0.9rem; letter-spacing: 0.5px;">
                        <i class="bi bi-cpu-fill me-2"></i>Technical Specifications
                    </h5>
                    
                    <div class="row mb-3 align-items-center">
                        <div class="col-sm-4 text-muted">Specific Version</div>
                        <div class="col-sm-8 fw-bold text-dark fs-5"><?= $xe['car_name'] ?></div>
                    </div>
                    
                    <div class="row mb-3 align-items-center">
                        <div class="col-sm-4 text-muted">Base Model</div>
                        <div class="col-sm-8">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill">
                                <?= $xe['ten_dong_xe'] ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Generation</div>
                        <div class="col-sm-8 fw-medium">
                            <?= $xe['the_he'] ?> 
                            <span class="text-muted small ms-1">(<?= $xe['nam_bat_dau'] ?> - <?= $xe['nam_ket_thuc'] ?: 'Present' ?>)</span>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Owner</div>
                        <div class="col-sm-8 fw-medium"><?= $xe['owner_name'] ?></div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Exterior Color</div>
                        <div class="col-sm-8">
                            <div class="d-flex align-items-center">
                                <span class="d-inline-block rounded-circle border me-2" style="width: 15px; height: 15px; background-color: #eee;"></span>
                                <?= $xe['color'] ?>
                            </div>
                        </div>
                    </div>
                    
                    <h5 class="fw-bold border-bottom pb-2 mt-4 mb-3 text-uppercase text-secondary" style="font-size: 0.9rem; letter-spacing: 0.5px;">
                        <i class="bi bi-tools me-2"></i>Modifications / Tuning Specs
                    </h5>
                    <div class="p-3 bg-light rounded-3 border border-light-subtle">
                        <p class="text-secondary mb-0" style="white-space: pre-line;">
                            <?= !empty($xe['description']) ? $xe['description'] : '<em class="text-muted opacity-75">No tuning details available for this vehicle.</em>' ?>
                        </p>
                    </div>

                    <h5 class="fw-bold border-bottom pb-2 mt-4 mb-3 text-uppercase text-secondary" style="font-size: 0.9rem; letter-spacing: 0.5px;">
                        <i class="bi bi-clock-history me-2"></i>Garage History
                    </h5>
                    <div class="d-flex justify-content-between text-muted small">
                        <div>
                            <span class="me-2">Date Added:</span>
                            <span class="fw-bold text-dark"><?= !empty($xe['created_at']) ? date('M d, Y', strtotime($xe['created_at'])) : 'Unknown' ?></span>
                        </div>
                        <div>
                            <span class="me-2">Last Updated:</span>
                            <span class="fw-bold text-dark"><?= !empty($xe['updated_at']) ? date('M d, Y H:i', strtotime($xe['updated_at'])) : 'Never' ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once('layouts/footer.php'); ?>