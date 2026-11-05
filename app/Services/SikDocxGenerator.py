"""
SIK Docx Generator Service
Fills the official Universitas Siliwangi SIK Word template (Format_Surat_Izin_Kegiatan.docx)
preserving the exact header, logos, connector lines, footers, page margins, and fonts.
"""

import sys
import os
import json
import re
import copy
from datetime import datetime
import docx
from docx.shared import Pt, RGBColor

INDONESIAN_DAYS = {
    0: 'Senin',
    1: 'Selasa',
    2: 'Rabu',
    3: 'Kamis',
    4: 'Jumat',
    5: 'Sabtu',
    6: 'Minggu'
}

INDONESIAN_MONTHS = {
    1: 'Januari',
    2: 'Februari',
    3: 'Maret',
    4: 'April',
    5: 'Mei',
    6: 'Juni',
    7: 'Juli',
    8: 'Agustus',
    9: 'September',
    10: 'Oktober',
    11: 'November',
    12: 'Desember'
}

def format_date_id(date_str, mode='full'):
    """Format YYYY-MM-DD to Indonesian date format."""
    if not date_str:
        return ''
    try:
        dt = datetime.strptime(date_str[:10], '%Y-%m-%d')
        month_name = INDONESIAN_MONTHS[dt.month]
        if mode == 'month_year':
            return f"{month_name} {dt.year}"
        elif mode in ('dmy_slash', 'slash'):
            return f"{dt.day:02d}/{dt.month:02d}/{dt.year}"
        return f"{dt.day} {month_name} {dt.year}"
    except Exception:
        return date_str

def format_schedule_day_date(start_date_str, end_date_str=None):
    """Compute automated day and date in Indonesian locale."""
    if not start_date_str:
        return '-'
    try:
        start_dt = datetime.strptime(start_date_str[:10], '%Y-%m-%d')
        start_day = INDONESIAN_DAYS[start_dt.weekday()]
        start_formatted = f"{start_day}, {start_dt.day} {INDONESIAN_MONTHS[start_dt.month]} {start_dt.year}"

        if not end_date_str or end_date_str[:10] == start_date_str[:10]:
            return start_formatted

        end_dt = datetime.strptime(end_date_str[:10], '%Y-%m-%d')
        end_day = INDONESIAN_DAYS[end_dt.weekday()]

        if start_dt.month == end_dt.month and start_dt.year == end_dt.year:
            return f"{start_day} s.d {end_day}, {start_dt.day} s.d {end_dt.day} {INDONESIAN_MONTHS[start_dt.month]} {start_dt.year}"
        else:
            return f"{start_day}, {start_dt.day} {INDONESIAN_MONTHS[start_dt.month]} {start_dt.year} s.d {end_day}, {end_dt.day} {INDONESIAN_MONTHS[end_dt.month]} {end_dt.year}"
    except Exception:
        return start_date_str

def apply_run_font(run, font_name="Times New Roman", size_pt=12, bold=False):
    """Apply uniform font formatting to a docx run."""
    run.font.name = font_name
    run.font.size = Pt(size_pt)
    run.bold = bold

def add_markdown_runs(paragraph, text, default_font="Times New Roman", default_size=12):
    """Append runs without bolding as requested (clean regular font throughout body)."""
    clean_text = re.sub(r'\*\*(.*?)\*\*', r'\1', text)
    run = paragraph.add_run(clean_text)
    apply_run_font(run, font_name=default_font, size_pt=default_size, bold=False)

def generate_sik_docx(data, template_path, output_path):
    """Generate SIK docx from data dictionary and base template."""
    if not os.path.exists(template_path):
        raise FileNotFoundError(f"Template not found at: {template_path}")

    doc = docx.Document(template_path)

    # 1. Nomor Surat & Tanggal Surat (P0)
    # Target visual:
    # "Nomor\t: {nomor}/UN58/KM.01.00/{tahun}\t  {tanggal_surat}"
    nomor_urut = str(data.get('nomor_urut', '')).strip()
    tahun = str(data.get('tahun', datetime.now().year)).strip()
    if nomor_urut:
        nomor_display = nomor_urut.rjust(4, '0') if nomor_urut.isdigit() else nomor_urut
    else:
        nomor_display = "          "

    date_mode = data.get('date_mode', 'full') # 'full' (e.g. 5 November 2026), 'month_year', or 'slash'
    tanggal_surat = data.get('tanggal_surat_formatted') or format_date_id(data.get('tanggal_surat'), mode=date_mode)

    p0 = doc.paragraphs[0]
    p0.text = ""
    r = p0.add_run("Nomor")
    apply_run_font(r)
    r = p0.add_run("\t: ")
    apply_run_font(r)
    r = p0.add_run(f"{nomor_display}/UN58/KM.01.00/{tahun}")
    apply_run_font(r)
    r = p0.add_run(f"\t  {tanggal_surat}")
    apply_run_font(r)

    # 2. Lampiran (P1)
    lampiran = data.get('lampiran', '-') or '-'
    p1 = doc.paragraphs[1]
    p1.text = ""
    r = p1.add_run("Lampiran")
    apply_run_font(r)
    r = p1.add_run(f"\t: {lampiran}")
    apply_run_font(r)

    # 3. Hal (P2)
    perihal = data.get('perihal', 'Izin Kegiatan') or 'Izin Kegiatan'
    p2 = doc.paragraphs[2]
    p2.text = ""
    r = p2.add_run("Hal")
    apply_run_font(r)
    r = p2.add_run(f"\t \t: {perihal}")
    apply_run_font(r)

    # 4. Penerima Surat (P5) & Instansi (P6)
    penerima = data.get('penerima', 'Ketua Umum Ormawa')
    penerima_clean = re.sub(r'\s*di Universitas Siliwangi\s*$', '', penerima, flags=re.I).strip()
    p5 = doc.paragraphs[5]
    p5.text = ""
    r = p5.add_run(f"Yth. {penerima_clean}")
    apply_run_font(r)

    instansi = data.get('instansi_penerima', 'di Universitas Siliwangi') or 'di Universitas Siliwangi'
    p6 = doc.paragraphs[6]
    p6.text = ""
    r = p6.add_run(instansi)
    apply_run_font(r)

    # 5. Paragraf Pembuka (P8)
    no_surat_pemohon = data.get('no_surat_pemohon', '019/B/SPM/RK-UNSIL/IX/' + str(tahun))
    nama_kegiatan = data.get('nama_kegiatan', 'Kegiatan Mahasiswa')

    p8 = doc.paragraphs[8]
    p8.text = ""
    r = p8.add_run("Sehubungan dengan surat Saudara Nomor: ")
    apply_run_font(r, bold=False)
    r = p8.add_run(no_surat_pemohon)
    apply_run_font(r, bold=False)
    r = p8.add_run(" perihal permohonan izin kegiatan ")
    apply_run_font(r, bold=False)
    r = p8.add_run(nama_kegiatan)
    apply_run_font(r, bold=False)
    r = p8.add_run(" yang akan dilaksanakan sesuai jadwal pada,")
    apply_run_font(r, bold=False)

    # 6. Jadwal Kegiatan (P10, P11, P12)
    hari_tanggal = data.get('hari_tanggal') or format_schedule_day_date(data.get('tanggal_mulai'), data.get('tanggal_selesai'))
    waktu = data.get('waktu', '18.00 WIB s.d Selesai')
    tempat = data.get('tempat', 'Universitas Siliwangi')

    p10 = doc.paragraphs[10]
    p10.text = ""
    r = p10.add_run("Hari, Tanggal")
    apply_run_font(r)
    r = p10.add_run(f"\t: {hari_tanggal}")
    apply_run_font(r)

    p11 = doc.paragraphs[11]
    p11.text = ""
    r = p11.add_run("Waktu")
    apply_run_font(r)
    r = p11.add_run(f"\t: {waktu}")
    apply_run_font(r)

    p12 = doc.paragraphs[12]
    p12.text = ""
    r = p12.add_run("Tempat")
    apply_run_font(r)
    r = p12.add_run(f"\t: {tempat}")
    apply_run_font(r)

    # 7. Kalimat Prinsip (P14)
    jabatan_pejabat = data.get('jabatan_pejabat', 'Wakil Rektor Bidang Kemahasiswaan dan Alumni')
    p14 = doc.paragraphs[14]
    p14.text = ""
    r = p14.add_run(f"Pada prinsipnya {jabatan_pejabat} memberikan izin untuk mengikuti kegiatan tersebut, dengan ketentuan sebagai berikut:")
    apply_run_font(r)

    # 8. Ketentuan Bernomor (P15 to P22 in original)
    # Determine conditions array
    pendanaan = data.get('pendanaan', 'non_dipa') # 'non_dipa' or 'dipa'
    conditions = data.get('ketentuan', [])

    if not conditions:
        default_conditions = [
            "Berkoordinasi dengan pihak terkait sebelum dan selama pelaksanaan kegiatan;",
            "Mematuhi peraturan dan ketentuan yang berlaku di Universitas Siliwangi serta ketentuan yang ditetapkan oleh penyelenggara kegiatan;",
            "Menjaga kesehatan dan keselamatan seluruh peserta selama perjalanan dan pelaksanaan kegiatan;",
            "Menjaga nama baik Universitas Siliwangi selama mengikuti kegiatan;",
            "Menjaga keamanan, ketertiban, dan kedisiplinan selama kegiatan berlangsung;",
            "Ketua pelaksana/ketua kontingen bertanggung jawab atas pelaksanaan kegiatan dan seluruh peserta yang mengikuti kegiatan;"
        ]
        if pendanaan == 'dipa':
            default_conditions.append(
                "Kegiatan yang menggunakan dana DIPA Universitas Siliwangi wajib menyampaikan laporan pelaksanaan kegiatan dan pertanggungjawaban keuangan kepada Wakil Rektor Bidang Kemahasiswaan dan Alumni paling lambat 7 (tujuh) hari kerja setelah kegiatan selesai."
            )
        else:
            default_conditions.append("Pelaksanaan kegiatan tidak dibebankan kepada DIPA Universitas Siliwangi; dan")
            default_conditions.append(
                "Kegiatan yang menggunakan dana DIPA Universitas Siliwangi wajib menyampaikan laporan pelaksanaan kegiatan dan pertanggungjawaban keuangan kepada Wakil Rektor Bidang Kemahasiswaan dan Alumni paling lambat 7 (tujuh) hari kerja setelah kegiatan selesai."
            )
        conditions = default_conditions

    # Locate paragraph range for conditions (starts at index 15)
    # In original template: P15 through P22 (8 paragraphs)
    # P23 is "Demikian hal ini disampaikan..."
    sample_condition_p = doc.paragraphs[15]
    num_pr = copy.deepcopy(sample_condition_p._p.pPr.numPr)

    # Remove original condition paragraphs (index 15 to 22)
    # Collect elements to remove
    p_closing = None
    for p in doc.paragraphs:
        if "Demikian hal ini disampaikan" in p.text:
            p_closing = p
            break

    # Remove all paragraphs between P14 and p_closing
    curr = doc.paragraphs[14]._p.getnext()
    while curr is not None and curr != p_closing._p:
        nxt = curr.getnext()
        curr.getparent().remove(curr)
        curr = nxt

    # Now insert all condition paragraphs right before p_closing
    for cond_text in conditions:
        new_p = p_closing.insert_paragraph_before('')
        new_p._element.get_or_add_pPr().append(copy.deepcopy(num_pr))
        new_p.paragraph_format.left_indent = Pt(14.2)
        new_p.paragraph_format.first_line_indent = Pt(-14.2)
        new_p.paragraph_format.space_before = Pt(0)
        new_p.paragraph_format.space_after = Pt(0)
        new_p.paragraph_format.line_spacing = 1.0
        new_p.alignment = docx.enum.text.WD_ALIGN_PARAGRAPH.JUSTIFY

        add_markdown_runs(new_p, cond_text)

    # 9. Penutup
    p_closing.text = ""
    r = p_closing.add_run("Demikian hal ini disampaikan, atas perhatiannya kami ucapkan terima kasih.")
    apply_run_font(r)
    p_closing.alignment = docx.enum.text.WD_ALIGN_PARAGRAPH.JUSTIFY

    # 10. Blok Tanda Tangan
    # Find paragraphs for signature
    # P26: Wakil Rektor...
    # P27: dan Alumni,
    # P32: Nama
    # P33: NIP
    nama_pejabat = data.get('nama_pejabat', 'Nurul Hiron')
    nip_pejabat = data.get('nip_pejabat', '197508192021211003')

    sig_p1 = None
    sig_p2 = None
    sig_name = None
    sig_nip = None

    for p in doc.paragraphs:
        if "Wakil Rektor" in p.text:
            sig_p1 = p
        elif "dan Alumni" in p.text:
            sig_p2 = p
        elif "Nurul Hiron" in p.text or (sig_p2 is not None and sig_name is None and p.text.strip()):
            sig_name = p
        elif "NIP" in p.text:
            sig_nip = p

    if sig_p1:
        sig_p1.text = ""
        r = sig_p1.add_run("\t            Wakil Rektor Bidang Kemahasiswaan ")
        apply_run_font(r)
    if sig_p2:
        sig_p2.text = ""
        r = sig_p2.add_run("dan Alumni,")
        apply_run_font(r)
    if sig_name:
        sig_name.text = ""
        r = sig_name.add_run(f"\t{nama_pejabat}")
        apply_run_font(r)
    if sig_nip:
        sig_nip.text = ""
        r = sig_nip.add_run(f"   \tNIP {nip_pejabat}")
        apply_run_font(r)

    # Ensure parent directory exists and save
    os.makedirs(os.path.dirname(os.path.abspath(output_path)), exist_ok=True)
    doc.save(output_path)
    return output_path

if __name__ == '__main__':
    import argparse
    parser = argparse.ArgumentParser(description="Generate SIK DOCX from JSON payload.")
    parser.add_argument('--input', required=True, help="Path to JSON payload file or JSON string")
    parser.add_argument('--template', required=True, help="Path to base Word template (.docx)")
    parser.add_argument('--output', required=True, help="Path to save output Word document (.docx)")
    args = parser.parse_args()

    if os.path.exists(args.input):
        with open(args.input, 'r', encoding='utf-8') as f:
            data = json.load(f)
    else:
        data = json.loads(args.input)

    res = generate_sik_docx(data, args.template, args.output)
    print(json.dumps({"success": True, "output_path": res}))

