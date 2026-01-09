<?php hakAkses(['admin','user']); ?>
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Beranda</h1>
    </div>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h4 class="float-left">Semua Barang Masuk</h4>
            <form action="<?=base_url();?>process/cetak_barang_masuk.php" method="get" target="_blank" class="form-inline float-right">
                <label for="tanggal_mulai" class="mr-2">Dari Tanggal: </label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control mr-2" required>
                
                <label for="tanggal_selesai" class="mr-2">Sampai Tanggal: </label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control mr-2" required>
                
                <button type="submit" class="btn btn-info btn-icon-split btn-sm">
                    <span class="icon text-white-50">
                        <i class="fas fa-print"></i>
                    </span>
                    <span class="text">Cetak</span>
                </button>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="20">NO</th>
                            <th>TANGGAL</th>
                            <th>NAMA BARANG</th>
                            <th>KATEGORI</th>
                            <th>KETERANGAN</th>
                            <th>JUMLAH</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $n=1;
                        $query = mysqli_query($con,"SELECT x.*, x1.nama_barang, x3.nama_kategori FROM barang_masuk x 
                                                    JOIN barang x1 ON x1.idbarang=x.barang_id 
                                                    JOIN kategori x3 ON x3.idkategori=x1.kategori_id 
                                                    ORDER BY x.idbarang_masuk DESC") or die(mysqli_error($con));
                        while($row = mysqli_fetch_array($query)):
                        ?>
                        <tr>
                            <td><?= $n++; ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                            <td><?= $row['nama_barang']; ?></td>
                            <td><?= $row['nama_kategori']; ?></td>
                            <td><?= $row['keterangan']; ?></td>
                            <td><?= $row['jumlah']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h4 class="float-left">Semua Barang Keluar</h4>
            <form action="<?=base_url();?>process/cetak_barang_keluar.php" method="get" target="_blank" class="form-inline float-right">
                <label for="tanggal_mulai_keluar" class="mr-2">Dari Tanggal: </label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai_keluar" class="form-control mr-2" required>
                
                <label for="tanggal_selesai_keluar" class="mr-2">Sampai Tanggal: </label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai_keluar" class="form-control mr-2" required>
                
                <button type="submit" class="btn btn-info btn-icon-split btn-sm">
                    <span class="icon text-white-50">
                        <i class="fas fa-print"></i>
                    </span>
                    <span class="text">Cetak</span>
                </button>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="20">NO</th>
                            <th>TANGGAL</th>
                            <th>NAMA BARANG</th>
                            <th>KATEGORI</th>
                            <th>KETERANGAN</th>
                            <th>JUMLAH</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $n=1;
                        $query = mysqli_query($con,"SELECT x.*, x1.nama_barang, x3.nama_kategori FROM barang_keluar x 
                                                    JOIN barang x1 ON x1.idbarang=x.barang_id 
                                                    JOIN kategori x3 ON x3.idkategori=x1.kategori_id 
                                                    ORDER BY x.idbarang_keluar DESC") or die(mysqli_error($con));
                        while($row = mysqli_fetch_array($query)):
                        ?>
                        <tr>
                            <td><?= $n++; ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                            <td><?= $row['nama_barang']; ?></td>
                            <td><?= $row['nama_kategori']; ?></td>
                            <td><?= $row['keterangan']; ?></td>
                            <td><?= $row['jumlah']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->
