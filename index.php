<?php
include "header.php";
include "koneksi.php";
?>

<section class="package">
    <div class="container mb-5">
        <div class="row d-flex justify-content-center">
            <div class="col-12 col-lg-10">
                <h2 class="text-primary-cstm text-center">Penawaran bagus di Villa</h2>
                <span class="text-primary-cstm">Menginaplah bersama orang yang Anda cintai di vila mewah dan apartemen nyaman dengan harga terbaik!</span>
            </div>
        </div>

        <div class="row">

            <?php  
            $sql = "SELECT * FROM villa ORDER BY id_villa LIMIT 3";
            $result = mysqli_query($koneksi, $sql);

            while ($villa = mysqli_fetch_assoc($result)) { 
            ?>

            <div class="col-12 col-md-6 col-lg-4 mt-5">
                <div class="card border-0">
                    <img src="admin/<?= $villa['images'] ?>" 
                        class="card-img-top rounded-4" alt="villa">
                    <h5 class="card-title text-primary-cstm mt-3"><?= $villa['nama_villa'] ?></h5>
                    <p class="card-text primary-color fw-semibold">
                        IDR <?= number_format($villa['harga_villa'], 0, ',', '.') ?>
                        <span class="text-secondary">/ Malam</span>
                    </p>
                    <div class="row">
                        <div class="col-4 d-flex align-items-center">
                            <img src="images/ic_bag.png" class="img-fluid me-2" width="20">
                            <span class="text-primary-cstm cstm-font-size"><?= $villa['kapasitas_villa'] ?> Orang</span>
                        </div>
                        <div class="col-4 d-flex align-items-center">
                            <img src="images/ic_bed.png" class="img-fluid me-2" width="20">
                            <span class="text-primary-cstm cstm-font-size"><?= $villa['kamar_villa'] ?> Kamar</span>
                        </div>
                        <div class="col-4 d-flex align-items-center">
                            <img src="images/ic_swim.png" class="img-fluid me-2" width="20">
                            <span class="text-primary-cstm cstm-font-size"><?= $villa['kolam_renang_villa'] ?></span>
                        </div>
                    </div>
                    <a href="booking.php?id=<?= $villa['id_villa'] ?>" class="btn btn-primary mt-3">Pesan Sekarang</a>

                </div>
            </div>

            <?php } ?>

        </div>
    </div>
</section>
<?php include "footer.php"; ?>
