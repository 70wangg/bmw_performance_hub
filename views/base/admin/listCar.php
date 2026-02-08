<?php require_once('layouts/header.php'); ?>

<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-dark">
                <i class="bi bi-speedometer2 text-primary me-2"></i>BMW Fleet Manager
            </h3>
            <a href="/admin/cars/create" class="btn btn-primary shadow-sm fw-bold">
                <i class="bi bi-plus-lg me-1"></i> Add New Car
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover bg-white align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col" class="py-3 ps-3">ID</th>
                            <th scope="col" class="py-3">Thumbnail</th>
                            <th scope="col" class="py-3" style="width: 25%">Vehicle Info</th>
                            <th scope="col" class="py-3">Owner</th>
                            <th scope="col" class="py-3">License Plate</th>
                            <th scope="col" class="py-3">Color</th>
                            <th scope="col" class="py-3">Generation</th>
                            <th scope="col" class="py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($allCar) && is_array($allCar)): ?>
                            <?php foreach ($allCar as $car): ?>
                                <tr>
                                    <th scope="row" class="ps-3 text-secondary">#<?= $car['id'] ?></th>

                                    <td>
                                        <?php if (!empty($car['image']) && file_exists($car['image'])): ?>
                                            <img src="/<?= $car['image'] ?>" alt="Car Image"
                                                class="rounded-3 border shadow-sm object-fit-cover"
                                                style="width: 80px; height: 50px;">
                                        <?php else: ?>
                                            <div class="bg-light rounded-3 d-flex align-items-center justify-content-center border"
                                                style="width: 80px; height: 50px;">
                                                <i class="bi bi-camera-fill text-secondary fs-4"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <div class="fw-bold text-dark fs-6">
                                            <?= $car['version_name'] ?: '<span class="text-muted fst-italic">Unnamed Version</span>' ?>
                                        </div>
                                        <span
                                            class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 mt-1">
                                            <?= $car['ten_dong_xe'] ?>
                                        </span>
                                    </td>

                                    <td class="fw-medium text-secondary"><?= $car['owner_name'] ?></td>

                                    <td>
                                        <span class="badge bg-dark font-monospace px-2 py-1" style="letter-spacing: 1px;">
                                            <?= $car['license_plate'] ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="d-inline-block rounded-circle border me-2"
                                                style="width: 12px; height: 12px; background-color: #ccc;"></span>
                                            <?= $car['color'] ?>
                                        </div>
                                    </td>

                                    <td>
                                        <small class="text-muted">
                                            <span class="fw-bold text-dark"><?= $car['the_he'] ?></span><br>
                                            <span class="smaller">(<?= $car['from_year'] ?> -
                                                <?= $car['to_year'] ?: 'Present' ?>)</span>
                                        </small>
                                    </td>

                                    <td class="text-center">
                                        <div class="btn-group shadow-sm" role="group">
                                            <a href="/admin/cars/show/<?= $car['id'] ?>" class="btn btn-sm btn-light border"
                                                title="View Details">
                                                <i class="bi bi-eye text-info"></i>
                                            </a>
                                            <a href="/admin/cars/edit/<?= $car['id'] ?>" class="btn btn-sm btn-light border"
                                                title="Edit Configuration">
                                                <i class="bi bi-pencil-square text-primary"></i>
                                            </a>
                                            <a href="/admin/cars/delete/<?= $car['id'] ?>"
                                                class="btn btn-sm btn-light border hover-danger"
                                                onclick="return confirm('Are you sure you want to remove <?= $car['version_name'] ?> (<?= $car['license_plate'] ?>)? This action cannot be undone!')">
                                                <i class="bi bi-trash text-danger"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="text-muted opacity-50">
                                        <i class="bi bi-cone-striped display-4"></i>
                                        <p class="mt-3 fw-bold">Garage is currently empty!</p>
                                        <a href="/admin/cars/create" class="btn btn-outline-primary btn-sm mt-2">
                                            Add the first car
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="card-footer bg-white border-0 py-3">
                <div class="d-flex justify-content-end">
                    <small class="text-muted">Showing <?= count($allCar ?? []) ?> results</small>
                </div>
            </div>
        </div>
    </div>
</body>

<?php require_once('layouts/footer.php'); ?>