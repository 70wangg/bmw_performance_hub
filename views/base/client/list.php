

<body>
    <table class="table">
        <thead class="table-primary"> <tr>
                <th scope="col">ID</th>
                <th scope="col">Model Name</th>
                <th scope="col">Chassis</th>
                <th scope="col">Production Years</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($allCar as $value) { ?>
            <tr>
                <th scope="row"><?= $value['id']?></th>
                <td><?= $value['name']?></td>
                <td><?= $value['chassis_code']?></td>
                <td><?= $value['year_range']?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>