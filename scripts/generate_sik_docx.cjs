/**
 * SIK Docx Generator (Node.js version using docxtemplater & pizzip)
 * Fills Format_Surat_Izin_Kegiatan.docx preserving header, logos, connector lines, and footers.
 */

const fs = require('fs');
const path = require('path');
const PizZip = require('pizzip');
const Docxtemplater = require('docxtemplater');

const INDONESIAN_DAYS = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
const INDONESIAN_MONTHS = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
];

function formatDateId(dateStr, mode = 'dmy') {
    if (!dateStr) return '';
    try {
        const d = new Date(dateStr);
        if (isNaN(d.getTime())) return dateStr;
        const day = String(d.getDate()).padStart(2, '0');
        const monthNum = String(d.getMonth() + 1).padStart(2, '0');
        const monthName = INDONESIAN_MONTHS[d.getMonth()];
        if (mode === 'month_year') {
            return `${monthName} ${d.getFullYear()}`;
        } else if (mode === 'dmy' || mode === 'dmy_slash' || mode === 'slash') {
            return `${day}/${monthNum}/${d.getFullYear()}`;
        }
        return `${d.getDate()} ${monthName} ${d.getFullYear()}`;
    } catch (e) {
        return dateStr;
    }
}

function formatScheduleDayDate(startDateStr, endDateStr) {
    if (!startDateStr) return '-';
    try {
        const d1 = new Date(startDateStr);
        if (isNaN(d1.getTime())) return startDateStr;
        const day1 = INDONESIAN_DAYS[d1.getDay()];
        const formatted1 = `${day1}, ${d1.getDate()} ${INDONESIAN_MONTHS[d1.getMonth()]} ${d1.getFullYear()}`;

        if (!endDateStr || endDateStr.slice(0, 10) === startDateStr.slice(0, 10)) {
            return formatted1;
        }

        const d2 = new Date(endDateStr);
        if (isNaN(d2.getTime())) return formatted1;
        const day2 = INDONESIAN_DAYS[d2.getDay()];

        if (d1.getMonth() === d2.getMonth() && d1.getFullYear() === d2.getFullYear()) {
            return `${day1} s.d ${day2}, ${d1.getDate()} s.d ${d2.getDate()} ${INDONESIAN_MONTHS[d1.getMonth()]} ${d1.getFullYear()}`;
        } else {
            return `${day1}, ${d1.getDate()} ${INDONESIAN_MONTHS[d1.getMonth()]} ${d1.getFullYear()} s.d ${day2}, ${d2.getDate()} ${INDONESIAN_MONTHS[d2.getMonth()]} ${d2.getFullYear()}`;
        }
    } catch (e) {
        return startDateStr;
    }
}

function main() {
    const args = process.argv.slice(2);
    let inputArg = null;
    let templateArg = null;
    let outputArg = null;

    for (let i = 0; i < args.length; i++) {
        if (args[i] === '--input' && args[i + 1]) inputArg = args[++i];
        else if (args[i] === '--template' && args[i + 1]) templateArg = args[++i];
        else if (args[i] === '--output' && args[i + 1]) outputArg = args[++i];
    }

    if (!inputArg || !templateArg || !outputArg) {
        console.error('Usage: node generate_sik_docx.js --input <data.json> --template <template.docx> --output <output.docx>');
        process.exit(1);
    }

    let data = {};
    if (fs.existsSync(inputArg)) {
        data = JSON.parse(fs.readFileSync(inputArg, 'utf8'));
    } else {
        data = JSON.parse(inputArg);
    }

    const templateContent = fs.readFileSync(templateArg, 'binary');
    const zip = new PizZip(templateContent);
    const doc = new Docxtemplater(zip, { paragraphLoop: true, linebreaks: true });

    const nomorUrut = (data.nomor_urut || '').trim();
    const tahun = data.tahun || new Date().getFullYear();
    const nomorDisplay = nomorUrut ? nomorUrut.padStart(4, '0') : '          ';

    const dateMode = data.date_mode || 'dmy';
    const tanggalSurat = data.tanggal_surat_formatted || formatDateId(data.tanggal_surat, dateMode);

    const hariTanggal = data.hari_tanggal || formatScheduleDayDate(data.tanggal_mulai, data.tanggal_selesai);
    const penerimaClean = (data.penerima || 'Ketua Umum Ormawa').replace(/\s*di Universitas Siliwangi\s*$/i, '').trim();

    doc.render({
        nomor_display: nomorDisplay,
        tahun: tahun,
        tanggal_surat: tanggalSurat,
        lampiran: data.lampiran || '-',
        perihal: data.perihal || 'Izin Kegiatan',
        penerima: penerimaClean,
        instansi_penerima: data.instansi_penerima || 'di Universitas Siliwangi',
        no_surat_pemohon: data.no_surat_pemohon || '019/B/SPM/RK-UNSIL/IX/' + tahun,
        nama_kegiatan: data.nama_kegiatan || 'Kegiatan Mahasiswa',
        hari_tanggal: hariTanggal,
        waktu: data.waktu || '18.00 WIB s.d Selesai',
        tempat: data.tempat || 'Universitas Siliwangi',
        jabatan_pejabat: data.jabatan_pejabat || 'Wakil Rektor Bidang Kemahasiswaan dan Alumni',
        jabatan_pejabat_line1: 'Wakil Rektor Bidang Kemahasiswaan',
        jabatan_pejabat_line2: 'dan Alumni,',
        nama_pejabat: data.nama_pejabat || 'Nurul Hiron',
        nip_pejabat: data.nip_pejabat || '197508192021211003'
    });

    const buf = doc.getZip().generate({ type: 'nodebuffer', compression: 'DEFLATE' });
    fs.mkdirSync(path.dirname(path.resolve(outputArg)), { recursive: true });
    fs.writeFileSync(outputArg, buf);
    console.log(JSON.stringify({ success: true, output_path: outputArg }));
}

main();
