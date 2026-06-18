<?php
require_once('vendor/autoload.php');
include 'config/koneksi.php';

$pdf = new TCPDF();

$pdf->SetCreator('CineTrack');
$pdf->SetTitle('Laporan Film');

$pdf->AddPage();

$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'Laporan Data Film', 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('helvetica', '', 11);

$query = mysqli_query($conn, "SELECT * FROM tb_film");

$html = '
<table border="1" cellpadding="5">
    <tr>
        <th width="30"><b>No</b></th>
        <th width="70"><b>Poster</b></th>
        <th width="150"><b>Judul</b></th>
        <th width="100"><b>Genre</b></th>
        <th width="50"><b>Tahun</b></th>
        <th width="40"><b>Rating</b></th>
    </tr>
';

$no = 1;
while ($data = mysqli_fetch_assoc($query)) {
    $poster = 'uploads/' . $data['poster'];
    $html .= '
    <tr>
        <td>' . $no++ . '</td>
        <td><img src="' . $poster . '" width="50"></td>
        <td>' . $data['judul_film'] . '</td>
        <td>' . $data['genre'] . '</td>
        <td>' . $data['tahun_rilis'] . '</td>
        <td>' . $data['rating'] . '</td>
    </tr>
    ';
}

$html .= '</table>';

$pdf->writeHTML($html);
$pdf->Output('laporan_film.pdf', 'I');
?>