<label>Dari<input
        type="date"
        name="dari"
        aria-label="Tanggal pengajuan dari"
        value="<?= h($_GET['dari'] ?? '') ?>"
    ></label>
<label>Sampai<input
        type="date"
        name="sampai"
        aria-label="Tanggal pengajuan sampai"
        value="<?= h($_GET['sampai'] ?? '') ?>"
    ></label>
<label>Tahun<input
        type="number"
        name="tahun"
        aria-label="Tahun pengajuan"
        min="1900"
        max="9999"
        step="1"
        inputmode="numeric"
        placeholder="yyyy"
        value="<?= h($_GET['tahun'] ?? '') ?>"
    ></label>
