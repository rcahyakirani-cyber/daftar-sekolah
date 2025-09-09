<?php

class ProductView extends ProductController
{
    public function show()
    {
        $products = $this->getProducts(); 

        foreach ($products as $product) { ?>
            <tr>
                <td><?php echo $product['id']; ?></td>
                <td><?php echo $product['nama_sekolah']; ?></td>
                <td><?php echo $product['lokasi']; ?></td>
                <td><?php echo $product['jenis_sekolah']; ?></td>
            </tr>
        <?php }
    }

    public function find()
    {
        $detailProduct = $this->getProductBy(); 

        if (empty($detailProduct)) 
            return;

        foreach ($detailProduct as $detail) { ?>
            <div>
                <h3><?php echo $detail['nama_sekolah']; ?></h3>
                <p>lokasi: Rp. <?php echo $detail['lokasi']; ?></p>
                <p>jenis sekolah: <?php echo $detail['jenis_sekolah']; ?></p>
            </div>
        <?php }
    }
}
?>
