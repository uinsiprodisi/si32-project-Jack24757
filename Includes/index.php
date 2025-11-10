<?php include 'includes/meta.php'; ?>
<?php include 'includes/header.php'; ?>
<section>
    <?php
    $json = file_get_contents("https://api.kawalcorona.com/indonesia/");
    $data = json_decode($json, true);
    ?>
</section>

<table>
    <tr>
        <th>NO</th>
        <th>NIM</th>
        <th>NAMA</th>
    </tr>
    <?php foreach ($data as $key => $value): ?>
    <tr>
        <td><?php echo $key['no']; ?></td>
        <td><?php echo $value['nim']; ?></td>
        <td><?php echo $value['nama']; ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<br>
    </br>
<?php include 'includes/footer.php'; ?>