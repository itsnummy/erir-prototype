<?php
$docs = all('SELECT * FROM dok_per ORDER BY berlaku_mulai DESC');
$pasals = all(
    ('SELECT p.*,d.nama_peraturan FROM pasal_peraturan p JOIN dok_per d ON '
        . 'd.id_peraturan=p.id_peraturan ORDER BY d.berlaku_mulai DESC,p.nomor_pasal'),
);
$ayatAll = all(
    ('SELECT a.*,p.nomor_pasal,d.nama_peraturan FROM ayat_pasal a JOIN '
        . 'pasal_peraturan p ON p.id_pasal=a.id_pasal JOIN dok_per d ON '
        . 'd.id_peraturan=p.id_peraturan ORDER BY d.berlaku_mulai '
        . 'DESC,p.nomor_pasal,a.poin_ayat'),
);
?>
<section class="panel">
    <h3>Tambah Dokumen Peraturan Perusahaan</h3>
    <form
        method="post"
        class="form-grid"
    ><input
            type="hidden"
            name="csrf"
            value="<?= csrf() ?>"
        ><input
            type="hidden"
            name="action"
            value="add_doc"
        ><label>ID Dokumen / Peraturan<input
                required
                name="id_peraturan"
                maxlength="20"
                placeholder="PP2027"
            ></label><label>Nama Peraturan<input
                required
                name="nama_peraturan"
                placeholder="Peraturan Perusahaan 2027"
            ></label><label>Berlaku Mulai<input
                required
                name="berlaku_mulai"
                type="date"
            ></label><label>Berlaku Selesai<input
                required
                name="berlaku_selesai"
                type="date"
            ></label>
        <div class="actions full"><button>Simpan Dokumen</button></div>
    </form>
</section>
<section class="panel">
    <h3>Tambah Pasal ke Dokumen</h3>
    <form
        method="post"
        class="form-grid"
    ><input
            type="hidden"
            name="csrf"
            value="<?= csrf() ?>"
        ><input
            type="hidden"
            name="action"
            value="add_pasal"
        ><label>Dokumen<select
                name="id_peraturan"
                required
            >
                <option value="">Pilih Dokumen</option><?php
                foreach ($docs as $d):
                ?>
                <option value="<?= h($d['id_peraturan']) ?>"><?= h($d['nama_peraturan']) ?></option><?php
                endforeach;
                ?>
            </select></label><label>Nomor Pasal<input
                required
                name="nomor_pasal"
                placeholder="Pasal 10"
            ></label><label class="full">Tentang Pasal<textarea
                name="tentang_pasal"
                required
            ></textarea></label>
        <div class="actions full"><button>Simpan Pasal</button></div>
    </form>
</section>
<section class="panel">
    <h3>Tambah Ayat ke Pasal</h3>
    <form
        method="post"
        class="form-grid"
    ><input
            type="hidden"
            name="csrf"
            value="<?= csrf() ?>"
        ><input
            type="hidden"
            name="action"
            value="add_ayat"
        ><label>Pasal<select
                name="id_pasal"
                required
            >
                <option value="">Pilih pasal</option><?php
                foreach ($pasals as $p):
                ?>
                <option value="<?= $p['id_pasal'] ?>">
                    <?= h($p['nama_peraturan'] . ' / ' . $p['nomor_pasal'] . ' — ' . $p['tentang_pasal']) ?>
                </option><?php
                endforeach;
                ?>
            </select></label><label>Poin Ayat<input
                name="poin_ayat"
                required
                placeholder="1 / a / (1)"
            ></label><label class="full">Isi Ayat<textarea
                name="isi_ayat"
                required
                rows="3"
            ></textarea></label>
        <div class="actions full"><button>Simpan Ayat</button></div>
    </form>
</section>
<section class="panel table-panel">
    <h3>Daftar Dokumen dan Periode Berlaku</h3>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Dokumen</th>
                    <th>Mulai</th>
                    <th>Selesai</th>
                </tr>
            </thead>
            <tbody><?php
            foreach ($docs as $d):
            ?>
                <tr>
                    <td><?= h($d['id_peraturan']) ?></td>
                    <td><?= h($d['nama_peraturan']) ?></td>
                    <td><?= h($d['berlaku_mulai']) ?></td>
                    <td><?= h($d['berlaku_selesai']) ?></td>
                </tr><?php
                endforeach;
                ?>
            </tbody>
        </table>
    </div>
</section>
<section class="panel table-panel">
    <h3>Daftar Pasal dan Ayat</h3>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Dokumen</th>
                    <th>Pasal</th>
                    <th>Ayat</th>
                    <th>Isi Ayat</th>
                </tr>
            </thead>
            <tbody><?php
            foreach ($ayatAll as $a):
            ?>
                <tr>
                    <td><?= h($a['nama_peraturan']) ?></td>
                    <td><?= h($a['nomor_pasal']) ?></td>
                    <td><?= h($a['poin_ayat']) ?></td>
                    <td><?= h($a['isi_ayat']) ?></td>
                </tr><?php
                endforeach;
                ?>
            </tbody>
        </table>
    </div>
</section>
