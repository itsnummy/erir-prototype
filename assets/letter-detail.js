(() => {
    'use strict';
    const config = JSON.parse(document.getElementById('letterConfig').textContent);
    const pasal = document.getElementById('pasal'),
        ayat = document.getElementById('ayat'),
        date = document.getElementById('terbit'),
        search = document.getElementById('pasalCari');
    const status = document.getElementById('articleStatus'),
        retry = document.getElementById('retryArticles'),
        selected = new Map(config.selected);
    let controller,
        version = 0,
        retryTask,
        pending = false,
        failed = false;
    const notice = (text) => {
        status.textContent = text;
    };
    function reset(text) {
        ayat.replaceChildren(new Option(text, ''));
        ayat.disabled = true;
    }
    function renderAyat() {
        const list = document.getElementById('selectedAyat'),
            hidden = document.getElementById('hiddenAyat');
        list.replaceChildren();
        hidden.replaceChildren();
        selected.forEach((entry, id) => {
            const li = document.createElement('li');
            li.textContent =
                entry.text + (entry.valid ? '' : ' (Tidak berlaku pada tanggal terbit)');
            if (!entry.valid) li.className = 'field-error';
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'btn small';
            button.textContent = 'Hapus';
            button.disabled = config.readOnly;
            button.setAttribute('aria-label', 'Hapus dasar ' + entry.text);
            button.onclick = () => {
                selected.delete(id);
                renderAyat();
                document.getElementById('tambahAyat').focus();
                notice('Dasar pasal dihapus.');
            };
            li.append(' ', button);
            list.append(li);
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'ayat[]';
            input.value = id;
            hidden.append(input);
        });
        if (!selected.size) {
            const li = document.createElement('li');
            li.textContent = 'Belum ada dasar pasal terpilih.';
            list.append(li);
        }
    }
    async function request(url) {
        controller?.abort();
        controller = new AbortController();
        const token = ++version;
        const res = await fetch(url, { signal: controller.signal });
        if (!res.ok) throw new Error('Pemuatan gagal');
        const data = await res.json();
        return token === version ? data : null;
    }
    async function loadAyat() {
        retry.hidden = true;
        retryTask = loadAyat;
        reset('Memuat ayat...');
        if (!pasal.value) {
            controller?.abort();
            version++;
            reset('Pilih pasal dahulu');
            return;
        }
        notice('Memuat ayat...');
        const token = version + 1;
        try {
            const data = await request(
                '?page=api_ayat&id_pasal=' +
                    encodeURIComponent(pasal.value) +
                    '&tanggal=' +
                    encodeURIComponent(date.value),
            );
            if (!data) return;
            if (!data.length) {
                reset('Tidak ada ayat aktif');
                notice('Pasal ini tidak memiliki ayat aktif pada tanggal terbit.');
                return;
            }
            ayat.replaceChildren(new Option('Pilih ayat', ''));
            data.forEach((a) => {
                const option = new Option('Ayat ' + a.poin_ayat + ': ' + a.isi_ayat, a.id_ayat);
                option.dataset.point = a.poin_ayat;
                option.dataset.content = a.isi_ayat;
                ayat.add(option);
            });
            ayat.disabled = false;
            notice(data.length + ' ayat tersedia.');
        } catch (e) {
            if (e.name === 'AbortError' || token !== version) return;
            reset('Gagal memuat ayat');
            notice('Gagal memuat ayat. Periksa koneksi lalu coba lagi.');
            retry.hidden = false;
        }
    }
    async function loadPasals() {
        pending = true;
        failed = false;
        retryTask = loadPasals;
        retry.hidden = true;
        pasal.disabled = true;
        search.disabled = true;
        reset('Memuat daftar pasal...');
        notice('Memperbarui pasal sesuai tanggal terbit...');
        const token = version + 1;
        try {
            const data = await request(
                '?page=api_ayat&mode=pasals&tanggal=' + encodeURIComponent(date.value),
            );
            if (!data) return;
            pasal.replaceChildren(new Option('Pilih pasal dahulu', ''));
            search.value = '';
            const list = document.getElementById('listPasal');
            list.replaceChildren();
            data.pasals.forEach((p) => {
                const text = p.nomor_pasal + ': ' + p.tentang_pasal;
                const choice = new Option(text, p.id_pasal);
                choice.dataset.number = p.nomor_pasal;
                pasal.add(choice);
                const option = document.createElement('option');
                option.value = text;
                list.append(option);
            });
            const valid = new Set(data.valid_ayat.map(Number));
            selected.forEach((entry, id) => (entry.valid = valid.has(id)));
            renderAyat();
            reset('Pilih pasal dahulu');
            notice(
                [...selected.values()].some((e) => !e.valid)
                    ? 'Ada dasar yang tidak berlaku. Hapus atau ganti pilihan yang ditandai.'
                    : data.pasals.length
                      ? 'Daftar pasal diperbarui. Isian lain tetap tersedia.'
                      : 'Tidak ada pasal aktif pada tanggal ini.',
            );
        } catch (e) {
            if (e.name === 'AbortError' || token !== version) return;
            failed = true;
            notice('Gagal memperbarui pasal. Isian tetap tersedia; coba lagi sebelum menyimpan.');
            retry.hidden = false;
        } finally {
            if (token === version) {
                pending = false;
                pasal.disabled = failed;
                search.disabled = failed;
            }
        }
    }
    function validateArticles() {
        if (pending || failed) {
            notice('Tunggu pemuatan pasal selesai atau coba lagi sebelum menyimpan.');
            if (!retry.hidden) retry.focus();
            return false;
        }
        if ([...selected.values()].some((e) => !e.valid)) {
            notice('Hapus atau ganti dasar yang tidak berlaku sebelum menyimpan.');
            document.getElementById('selectedList').scrollIntoView({ block: 'center' });
            return false;
        }
        const max = [1, 2].includes(Number(document.getElementById('jenis').value)) ? 1 : 3;
        if (selected.size > max) {
            notice('Jenis surat ini mendukung maksimal ' + max + ' ayat. Hapus pilihan tambahan.');
            return false;
        }
        return true;
    }
    renderAyat();
    if (config.readOnly) return;

    document.getElementById('letterForm').addEventListener('submit', (event) => {
        if (!validateArticles()) {
            event.preventDefault();
            return;
        }
        const action = event.submitter?.value;
        const isRevision = config.isRevision;
        let message = '';
        if (isRevision && action === 'save_letter')
            message =
                'KONFIRMASI SIMPAN REVISI\n\nPastikan seluruh perubahan isi surat dan alasan ' +
                'revisi telah diperiksa, benar, dan sesuai dengan hasil verifikasi.\n\nDengan ' +
                'memilih OK, perubahan akan menggantikan isi surat yang tersimpan. Surat ' +
                'berstatus Revisi dan belum tersedia untuk dicetak oleh cabang sampai Anda ' +
                'melakukan Simpan & Kirim Revisi.\n\nPilih Batal apabila perubahan atau alasan ' +
                'revisi masih perlu diperbaiki.\n\nApakah Anda yakin akan menyimpan revisi ' +
                'surat ini?';
        if (action === 'send_letter')
            message = isRevision
                ? 'KONFIRMASI SIMPAN DAN KIRIM REVISI\n\nPastikan identitas karyawan, poin ' +
                  'pelanggaran, dasar pasal dan ayat, tanggal, masa berlaku, tembusan, serta ' +
                  'alasan revisi telah diperiksa dan dinyatakan benar. Nomor surat tetap ' +
                  'menggunakan nomor yang telah dikunci pada pengiriman pertama.\n\nDengan ' +
                  'memilih OK, isi revisi akan disimpan dan tersedia bagi cabang untuk dicetak ' +
                  'kembali. Status penerimaan dan pencatatan cetak sebelumnya akan direset; ' +
                  'cabang harus mencetak serta mengonfirmasi hasil cetak revisi, dan hardcopy ' +
                  'revisi harus diterima kembali oleh ER/IR.\n\nPilih Batal apabila isi revisi ' +
                  'belum sesuai atau belum diyakini kebenarannya.\n\nApakah Anda yakin akan ' +
                  'menyimpan dan mengirim revisi surat ini?\n\nCatatan: notifikasi email masih ' +
                  'dalam mode simulasi.'
                : 'KONFIRMASI SIMPAN DAN KIRIM SURAT\n\nPastikan identitas karyawan, jenis surat, ' +
                  'poin pelanggaran, dasar pasal dan ayat, tanggal terbit, masa berlaku, bulan ' +
                  'nomor surat, serta tembusan telah diperiksa dan dinyatakan benar. Pastikan ' +
                  'isi surat telah sesuai dengan hasil verifikasi permohonan dan bukti ' +
                  'pendukung.\n\nDengan memilih OK, Anda menyatakan surat telah valid dan siap ' +
                  'dikirim kepada cabang untuk dicetak. Pada pengiriman pertama, nomor surat ' +
                  'akan dikunci sesuai bulan yang dipilih.\n\nJika masih terdapat isi yang belum ' +
                  'sesuai atau belum diyakini kebenarannya, pilih Batal dan lakukan perbaikan ' +
                  'terlebih dahulu.\n\nApakah Anda yakin akan menyimpan dan mengirim surat ' +
                  'ini?\n\nCatatan: notifikasi email masih dalam mode simulasi.';
        if (message && !window.confirm(message)) event.preventDefault();
    });

    pasal.addEventListener('change', loadAyat);
    date.addEventListener('change', loadPasals);
    retry.onclick = () => retryTask?.();
    search.addEventListener('input', () => {
        const term = search.value.toLowerCase(),
            match = [...pasal.options].find((o) => o.value && o.text.toLowerCase() === term);
        [...pasal.options].forEach(
            (o) =>
                (o.hidden =
                    Boolean(term) && o.value !== '' && !o.text.toLowerCase().includes(term)),
        );
        if (match) {
            pasal.value = match.value;
            loadAyat();
        }
    });
    document.getElementById('tambahAyat').onclick = () => {
        if (!ayat.value) {
            notice('Pilih pasal dan ayat terlebih dahulu.');
            return;
        }
        const id = Number(ayat.value),
            max = [1, 2].includes(Number(document.getElementById('jenis').value)) ? 1 : 3;
        if (selected.size >= max && !selected.has(id)) {
            notice('Maksimal ' + max + ' ayat untuk jenis surat ini.');
            return;
        }
        const number = pasal.selectedOptions[0].dataset.number.replace(/^pasal\s+/i, '').trim();
        const entry = ayat.selectedOptions[0].dataset;
        selected.set(id, {
            text: 'Pasal ' + number + ' ayat ' + entry.point + ': ' + entry.content,
            valid: true,
        });
        renderAyat();
        notice('Dasar pasal ditambahkan.');
    };
    function updateValidityEnd() {
        const el = document.getElementById('jenis'),
            start = document.getElementById('mulai').value;
        if (start) {
            const [year, month, day] = start.split('-').map(Number),
                months = Number(el.selectedOptions[0].dataset.months),
                target = new Date(Date.UTC(year, month - 1 + months, 1));
            const last = new Date(
                Date.UTC(target.getUTCFullYear(), target.getUTCMonth() + 1, 0),
            ).getUTCDate();
            target.setUTCDate(Math.min(day, last));
            document.getElementById('selesai').value = target.toISOString().slice(0, 10);
        }
    }
    document.getElementById('mulai').addEventListener('change', updateValidityEnd);
    document.getElementById('jenis').onchange = () => {
        updateValidityEnd();
        validateArticles();
    };
    const host = document.getElementById('poinFields'),
        add = document.getElementById('addPoin'),
        pointStatus = document.getElementById('pointStatus');
    function labelPoints() {
        [...host.children].forEach((row, i) => {
            const input = row.querySelector('textarea'),
                label = row.querySelector('label');
            input.id = 'poin-' + i;
            label.htmlFor = input.id;
            label.firstChild.textContent = 'Poin pelanggaran ' + (i + 1);
            row.querySelector('button').setAttribute(
                'aria-label',
                'Hapus poin pelanggaran ' + (i + 1),
            );
        });
        add.disabled = host.children.length >= 3;
    }
    add.onclick = () => {
        if (host.children.length >= 3) return;
        const row = document.createElement('div');
        row.className = 'poinrow';
        const label = document.createElement('label');
        label.append(document.createTextNode('Poin pelanggaran'));
        const input = document.createElement('textarea');
        input.name = 'poin[]';
        input.rows = 2;
        label.append(input);
        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'btn removePoin';
        remove.textContent = 'Hapus';
        row.append(label, remove);
        host.append(row);
        labelPoints();
        input.focus();
        pointStatus.textContent = 'Poin pelanggaran ditambahkan.';
    };
    host.onclick = (event) => {
        if (!event.target.classList.contains('removePoin')) return;
        const row = event.target.closest('.poinrow'),
            index = [...host.children].indexOf(row);
        row.remove();
        labelPoints();
        (
            host.children[Math.min(index, host.children.length - 1)]?.querySelector('textarea') ||
            add
        ).focus();
        pointStatus.textContent = 'Poin pelanggaran dihapus.';
    };
    labelPoints();
})();
