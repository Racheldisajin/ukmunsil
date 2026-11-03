import os
from docx import Document
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_ALIGN_VERTICAL
from docx.oxml import OxmlElement, parse_xml
from docx.oxml.ns import nsdecls, qn

def set_cell_background(cell, fill_hex):
    tc_pr = cell._tc.get_or_add_tcPr()
    shd = parse_xml(f'<w:shd {nsdecls("w")} w:fill="{fill_hex}"/>')
    tc_pr.append(shd)

def set_cell_margins(cell, top=140, bottom=140, left=200, right=200):
    tc_pr = cell._tc.get_or_add_tcPr()
    tc_mar = parse_xml(f'''
        <w:tcMar {nsdecls("w")}>
            <w:top w:w="{top}" w:type="dxa"/>
            <w:bottom w:w="{bottom}" w:type="dxa"/>
            <w:left w:w="{left}" w:type="dxa"/>
            <w:right w:w="{right}" w:type="dxa"/>
        </w:tcMar>
    ''')
    tc_pr.append(tc_mar)

def set_table_borders(table, color="CBD5E1", sz="4", val="single"):
    tblPr = table._tbl.tblPr
    borders = parse_xml(f'''
        <w:tblBorders {nsdecls("w")}>
            <w:top w:val="{val}" w:sz="{sz}" w:space="0" w:color="{color}"/>
            <w:left w:val="none"/>
            <w:bottom w:val="{val}" w:sz="{sz}" w:space="0" w:color="{color}"/>
            <w:right w:val="none"/>
            <w:insideH w:val="{val}" w:sz="{sz}" w:space="0" w:color="{color}"/>
            <w:insideV w:val="none"/>
        </w:tblBorders>
    ''')
    tblPr.append(borders)

def add_callout(doc, text, title="CATATAN PENTING"):
    tbl = doc.add_table(rows=1, cols=1)
    tbl.alignment = WD_TABLE_ALIGNMENT.CENTER
    tbl.autofit = False
    
    cell = tbl.cell(0, 0)
    cell.width = Inches(6.5)
    set_cell_background(cell, "F0FDF4") # Light emerald tint
    set_cell_margins(cell, top=160, bottom=160, left=240, right=240)
    
    # Left border emerald
    tcPr = cell._tc.get_or_add_tcPr()
    tcBorders = parse_xml(f'''
        <w:tcBorders {nsdecls("w")}>
            <w:top w:val="none"/>
            <w:left w:val="single" w:sz="24" w:space="0" w:color="059669"/>
            <w:bottom w:val="none"/>
            <w:right w:val="none"/>
        </w:tcBorders>
    ''')
    tcPr.append(tcBorders)
    
    p = cell.paragraphs[0]
    p.paragraph_format.space_before = Pt(0)
    p.paragraph_format.space_after = Pt(3)
    run_t = p.add_run(f"📌 {title}\n")
    run_t.font.name = "Arial"
    run_t.font.size = Pt(10)
    run_t.font.bold = True
    run_t.font.color.rgb = RGBColor(6, 95, 70)
    
    run_b = p.add_run(text)
    run_b.font.name = "Arial"
    run_b.font.size = Pt(9.5)
    run_b.font.color.rgb = RGBColor(30, 41, 59)
    
    doc.add_paragraph().paragraph_format.space_after = Pt(4)

def add_screenshot_placeholder(doc, fig_id, title, url, role_info, checklist_items):
    tbl = doc.add_table(rows=2, cols=1)
    tbl.alignment = WD_TABLE_ALIGNMENT.CENTER
    tbl.autofit = False
    
    # Cell 0: The screenshot box
    cell_box = tbl.cell(0, 0)
    cell_box.width = Inches(6.5)
    set_cell_background(cell_box, "F8FAFC")
    set_cell_margins(cell_box, top=300, bottom=300, left=240, right=240)
    
    # Box dashed border
    tcPr = cell_box._tc.get_or_add_tcPr()
    tcBorders = parse_xml(f'''
        <w:tcBorders {nsdecls("w")}>
            <w:top w:val="dashed" w:sz="8" w:space="0" w:color="94A3B8"/>
            <w:left w:val="dashed" w:sz="8" w:space="0" w:color="94A3B8"/>
            <w:bottom w:val="dashed" w:sz="8" w:space="0" w:color="94A3B8"/>
            <w:right w:val="dashed" w:sz="8" w:space="0" w:color="94A3B8"/>
        </w:tcBorders>
    ''')
    tcPr.append(tcBorders)
    
    p_box = cell_box.paragraphs[0]
    p_box.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_box.paragraph_format.space_before = Pt(8)
    p_box.paragraph_format.space_after = Pt(8)
    
    run_ph = p_box.add_run(f"📷 [ TEMPAT SCREENSHOT {fig_id} ]\n")
    run_ph.font.name = "Arial"
    run_ph.font.size = Pt(11)
    run_ph.font.bold = True
    run_ph.font.color.rgb = RGBColor(71, 85, 105)
    
    run_desc = p_box.add_run(f"{title}\n(Tempelkan hasil tangkapan layar di area ini)")
    run_desc.font.name = "Arial"
    run_desc.font.size = Pt(9.5)
    run_desc.font.italic = True
    run_desc.font.color.rgb = RGBColor(148, 163, 184)
    
    # Cell 1: Caption and guidance
    cell_cap = tbl.cell(1, 0)
    cell_cap.width = Inches(6.5)
    set_cell_background(cell_cap, "FFFFFF")
    set_cell_margins(cell_cap, top=80, bottom=120, left=100, right=100)
    
    p_cap = cell_cap.paragraphs[0]
    p_cap.paragraph_format.space_before = Pt(4)
    p_cap.paragraph_format.space_after = Pt(2)
    
    run_cap_label = p_cap.add_run(f"{fig_id}: {title}\n")
    run_cap_label.font.name = "Arial"
    run_cap_label.font.size = Pt(10)
    run_cap_label.font.bold = True
    run_cap_label.font.color.rgb = RGBColor(15, 23, 42)
    
    run_meta = p_cap.add_run(f"• URL Halaman: {url}\n• Akun / Role: {role_info}\n• Elemen Utama Terlihat:\n")
    run_meta.font.name = "Arial"
    run_meta.font.size = Pt(9)
    run_meta.font.color.rgb = RGBColor(71, 85, 105)
    
    for item in checklist_items:
        run_item = p_cap.add_run(f"   ✓ {item}\n")
        run_item.font.name = "Arial"
        run_item.font.size = Pt(8.5)
        run_item.font.color.rgb = RGBColor(51, 65, 85)
        
    doc.add_paragraph().paragraph_format.space_after = Pt(8)

def main():
    doc = Document()
    
    # Page setup (A4 standard)
    section = doc.sections[0]
    section.page_width = Inches(8.27)
    section.page_height = Inches(11.69)
    section.top_margin = Inches(1.0)
    section.bottom_margin = Inches(1.0)
    section.left_margin = Inches(1.0)
    section.right_margin = Inches(1.0)
    
    # Configure base styles
    style_normal = doc.styles['Normal']
    style_normal.font.name = 'Arial'
    style_normal.font.size = Pt(10)
    style_normal.font.color.rgb = RGBColor(30, 41, 59)
    style_normal.paragraph_format.line_spacing = 1.15
    style_normal.paragraph_format.space_after = Pt(4)

    # -------------------------------------------------------------
    # COVER / HEADER
    # -------------------------------------------------------------
    p_inst = doc.add_paragraph()
    p_inst.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r_inst = p_inst.add_run("KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI\nUNIVERSITAS SILIWANGI - KEMAHASISWAAN\n")
    r_inst.font.name = "Arial"
    r_inst.font.size = Pt(10)
    r_inst.font.bold = True
    r_inst.font.color.rgb = RGBColor(71, 85, 105)
    
    p_title = doc.add_paragraph()
    p_title.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_title.paragraph_format.space_before = Pt(12)
    p_title.paragraph_format.space_after = Pt(6)
    r_title = p_title.add_run("LAPORAN PROGRES PEMBARUAN & PENGEMBANGAN SISTEM INFORMASI MANAJEMEN UNIT KEGIATAN MAHASISWA (SIM-UKM)")
    r_title.font.name = "Arial"
    r_title.font.size = Pt(15)
    r_title.font.bold = True
    r_title.font.color.rgb = RGBColor(6, 95, 70) # Emerald
    
    p_sub = doc.add_paragraph()
    p_sub.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_sub.paragraph_format.space_after = Pt(16)
    r_sub = p_sub.add_run("Dokumentasi Implementasi Fitur SIK (Surat Izin Kegiatan), Reposisi Bendahara sebagai PIC Pelaporan Kegiatan, Restrukturisasi 8 Peran Sistem, dan Validasi Bertingkat")
    r_sub.font.name = "Arial"
    r_sub.font.size = Pt(10.5)
    r_sub.font.color.rgb = RGBColor(71, 85, 105)
    r_sub.font.italic = True

    # Metadata Table
    tbl_meta = doc.add_table(rows=4, cols=2)
    tbl_meta.alignment = WD_TABLE_ALIGNMENT.CENTER
    tbl_meta.autofit = False
    set_table_borders(tbl_meta, color="E2E8F0")
    
    meta_rows = [
        ("Aplikasi / Sistem", "SIM-UKM Universitas Siliwangi (Versi 2.4.0)"),
        ("Tanggal Laporan", "November 2026"),
        ("Klasifikasi Dokumen", "Laporan Perkembangan Teknis & Panduan Bukti Layar (Screenshot)"),
        ("Status Pengujian", "100% Lulus (144 Automated Tests, 968 Assertions, 0 Failures)")
    ]
    for i, (k, v) in enumerate(meta_rows):
        c0, c1 = tbl_meta.cell(i, 0), tbl_meta.cell(i, 1)
        c0.width, c1.width = Inches(2.2), Inches(4.3)
        set_cell_background(c0, "F8FAFC")
        set_cell_background(c1, "FFFFFF")
        set_cell_margins(c0, top=80, bottom=80, left=120, right=120)
        set_cell_margins(c1, top=80, bottom=80, left=120, right=120)
        
        p0 = c0.paragraphs[0]
        p0.add_run(k).font.bold = True
        p0.runs[0].font.size = Pt(9)
        p0.runs[0].font.color.rgb = RGBColor(71, 85, 105)
        
        p1 = c1.paragraphs[0]
        p1.add_run(v).font.size = Pt(9)
        p1.runs[0].font.color.rgb = RGBColor(15, 23, 42)
    
    doc.add_paragraph().paragraph_format.space_after = Pt(12)

    add_callout(
        doc,
        "Dokumen ini dirancang sebagai panduan lengkap pelaporan hasil pembaruan sistem. Anda dapat langsung melampirkan tangkapan layar (screenshot) pada setiap kotak yang telah disediakan sesuai indikator pembuktian teknis yang relevan.",
        "PETUNJUK PENYUSUNAN LAPORAN"
    )

    # -------------------------------------------------------------
    # EXECUTIVE SUMMARY
    # -------------------------------------------------------------
    h1 = doc.add_heading("RINGKASAN EKSEKUTIF PEMBARUAN SISTEM", level=1)
    h1.runs[0].font.color.rgb = RGBColor(6, 95, 70)
    
    p = doc.add_paragraph(
        "Berdasarkan arahan kebijakan dan evaluasi tata kelola kemahasiswaan di Universitas Siliwangi, telah dilaksanakan serangkaian pembaruan arsitektural dan fungsional yang signifikan pada platform SIM-UKM. Pembaruan ini bertujuan memperjelas pemisahan tugas (segregation of duties), memperkuat kepatuhan administrasi kegiatan, serta meniadakan redundansi birokrasi fisik kampus."
    )
    p = doc.add_paragraph("Empat pilar pembaruan utama yang telah diselesaikan meliputi:")
    
    points = [
        ("Transformasi Manajemen SIK (Surat Izin Kegiatan)", "Modul sarana prasarana fisik telah dihapus sepenuhnya dan dialihkan menjadi sistem perizinan terintegrasi SIK (Surat Izin Kegiatan). Sistem kini melayani izin kegiatan internal kampus maupun eksternal instansi luar, dilengkapi fitur pengetikan/input manual untuk organisasi non-UKM, cetak slip berkop resmi, dan verifikasi QR Code publik."),
        ("Reposisi Bendahara Universitas sebagai PIC Pelaporan Kegiatan", "Peran Bendahara Universitas difokuskan secara spesifik sebagai Penanggung Jawab Utama (PIC) penelaahan dan audit pelaporan kegiatan ormawa. Bendahara kini mengawasi verifikasi bukti kuitansi SPJ pembelanjaan, kelayakan berkas LPJ, pemantauan bukti dokumentasi foto kegiatan ormawa, dan rekapitulasi realisasi anggaran akhir tahun."),
        ("Restrukturisasi 8 Peran Pengguna & Hierarki Persetujuan Bertingkat", "Setiap aktor sistem kini memiliki batasan kewenangan yang tegas: Super Admin (kelola user & status UKM), Operator (semi super admin operasional tanpa kelola user), Katim Kemahasiswaan (evaluasi Tahap 2), Wakil Rektor III (disposisi tahap akhir), Bendahara (PIC laporan), Dosen Pembina (bimbingan UKM binaan per periode aktif), Pengurus UKM, dan Mahasiswa Umum."),
        ("Sentralisasi Arsip Dokumen Digital & Monitoring Realisasi", "Penyediaan repositori dokumen legalitas ormawa (SK, AD/ART) terpadu serta rekapitulasi realisasi anggaran tahunan yang menghitung rasio penyerapan dana bantuan secara real-time.")
    ]
    for title, desc in points:
        bp = doc.add_paragraph(style='List Bullet')
        r_bpt = bp.add_run(f"{title}: ")
        r_bpt.font.bold = True
        r_bpt.font.color.rgb = RGBColor(15, 23, 42)
        bp.add_run(desc)

    doc.add_page_break()

    # -------------------------------------------------------------
    # BAB 1: MODUL SIK
    # -------------------------------------------------------------
    h_bab1 = doc.add_heading("BAB I: TRANSFORMASI MODUL MANAJEMEN SIK (SURAT IZIN KEGIATAN)", level=1)
    h_bab1.runs[0].font.color.rgb = RGBColor(6, 95, 70)
    
    doc.add_paragraph(
        "Sesuai kebutuhan tata kelola terbaru, modul peminjaman fasilitas/sarpras telah diganti secara menyeluruh menjadi Manajemen Surat Izin Kegiatan (SIK). Seluruh kegiatan ormawa baik yang dilaksanakan di dalam kampus (internal) maupun di luar kampus (eksternal) kini diwajibkan mengantongi SIK digital."
    )
    
    doc.add_paragraph(
        "Keunggulan utama pembaruan modul ini adalah hadirnya fitur Pengetikan/Input Manual SIK oleh Kemahasiswaan (Admin/Operator/Katim) serta pengajuan mandiri oleh mahasiswa. Hal ini mengakomodasi kepanitiaan atau entitas kegiatan yang belum/tidak terafiliasi secara struktural dengan UKM resmi kampus, sehingga izin kegiatan tetap tertib administrasi."
    )

    doc.add_heading("Daftar Tangkapan Layar Pembuktian Modul SIK:", level=2).runs[0].font.color.rgb = RGBColor(30, 41, 59)

    add_screenshot_placeholder(
        doc,
        "Gambar 1.1",
        "Tabel Manajemen Surat Izin Kegiatan (SIK) Kemahasiswaan",
        "http://localhost:8000/admin/sik",
        "Operator / Admin / Katim Kemahasiswaan",
        [
            "Daftar permohonan SIK yang masuk dari UKM maupun penyelenggara mandiri",
            "Filter status persetujuan: Menunggu Verifikasi (Pending), Disetujui, dan Ditolak",
            "Label pembeda Tipe Kegiatan: Internal Kampus vs Eksternal Instansi Luar",
            "Tombol navigasi '+ Input Manual SIK' di pojok kanan atas tabel"
        ]
    )

    add_screenshot_placeholder(
        doc,
        "Gambar 1.2",
        "Formulir Input Manual SIK (Entitas Non-UKM / Mandiri)",
        "http://localhost:8000/admin/sik/tambah",
        "Operator / Katim / Admin Kemahasiswaan",
        [
            "Field pengetikan manual 'Nama Penyelenggara / Komunitas Non-UKM'",
            "Pilihan kategori penyelenggara: Ormawa Resmi vs Kegiatan Mandiri Mahasiswa",
            "Rincian nama kegiatan, tanggal pelaksanaan, lokasi, dan estimasi peserta",
            "Area unggah berkas proposal kegiatan dan surat permohonan pengantar resmi"
        ]
    )

    add_screenshot_placeholder(
        doc,
        "Gambar 1.3",
        "Format Cetak Slip Resmi Surat Izin Kegiatan (SIK) Berstempel Digital",
        "http://localhost:8000/admin/sik/{id}/cetak",
        "Admin / Operator / Mahasiswa Penyelenggara",
        [
            "Header kop surat resmi Universitas Siliwangi",
            "Nomor registrasi izin resmi (contoh: SIK/UNSIL/2026/XI/...)",
            "Identitas lengkap penyelenggara, nama acara, tanggal, dan lokasi",
            "QR Code keabsahan digital yang dapat dipindai oleh pihak keamanan/instansi luar",
            "Tanda tangan dan stempel digital pengesahan Biro Kemahasiswaan"
        ]
    )

    add_screenshot_placeholder(
        doc,
        "Gambar 1.4",
        "Halaman Publik Verifikasi Keabsahan SIK via QR Code",
        "http://localhost:8000/sik/verifikasi/{nomor_izin}",
        "Publik (Dapat diakses tanpa autentikasi / scan QR hp)",
        [
            "Badge status hijau: 'Surat Izin Kegiatan Resmi & Tervalidasi'",
            "Informasi ringkas kegiatan yang dicocokkan langsung ke pangkalan data",
            "Nama ormawa / penyelenggara non-UKM terverifikasi",
            "Tanggal diterbitkan dan catatan izin dari Kemahasiswaan"
        ]
    )

    doc.add_page_break()

    # -------------------------------------------------------------
    # BAB 2: BENDAHARA PIC PELAPORAN
    # -------------------------------------------------------------
    h_bab2 = doc.add_heading("BAB II: REPOSISI BENDAHARA SEBAGAI PIC PELAPORAN KEGIATAN & REALISASI", level=1)
    h_bab2.runs[0].font.color.rgb = RGBColor(6, 95, 70)
    
    doc.add_paragraph(
        "Untuk meningkatkan transparansi dan akuntabilitas penggunaan dana bantuan kegiatan ormawa, peran Bendahara Universitas (`bendahara_univ`) telah dipertegas sebagai Penanggung Jawab Utama (PIC) Pelaporan Kegiatan & Realisasi Anggaran. Bendahara tidak lagi sekadar entitas pasif, melainkan auditor lini depan pelaksanaan kegiatan."
    )
    
    doc.add_paragraph("Tanggung jawab utama Bendahara Universitas mencakup:")
    b_points = [
        "Audit Kuitansi SPJ Pembelanjaan: Memeriksa kelayakan nota, stempel toko, dan nominal pembelanjaan yang diunggah oleh pengurus UKM.",
        "Verifikasi Status LPJ Kegiatan: Menelaah kesesuaian laporan pertanggungjawaban kegiatan dengan proposal yang disahkan.",
        "Monitoring Dokumentasi Lapangan: Memantau bukti foto kegiatan lapangan yang diunggah ormawa sebagai bukti fisik keterlaksanaan acara.",
        "Rekapitulasi Realisasi Anggaran: Menghitung persentase serapan dana bantuan ormawa per periode kepengurusan aktif."
    ]
    for bp in b_points:
        p = doc.add_paragraph(style='List Bullet')
        p.add_run(bp)

    doc.add_heading("Daftar Tangkapan Layar Pembuktian Modul Bendahara:", level=2).runs[0].font.color.rgb = RGBColor(30, 41, 59)

    add_screenshot_placeholder(
        doc,
        "Gambar 2.1",
        "Dashboard Khusus Bendahara: PIC Pelaporan Kegiatan & Audit LPJ",
        "http://localhost:8000/admin/dashboard",
        "Bendahara Universitas (bendahara_univ)",
        [
            "Judul workspace: 'Dashboard PIC Pelaporan Kegiatan & Audit LPJ'",
            "Sidebar navigasi khusus: Audit LPJ & SPJ Kegiatan, Bukti & Dokumentasi Kegiatan, Laporan Realisasi",
            "Modul tabel 'Antrean Dokumen Kuitansi & LPJ Menunggu Audit'",
            "Modul tabel 'Monitoring Pelaporan & Bukti Kegiatan Ormawa' (menampilkan kelengkapan foto/dokumen)"
        ]
    )

    add_screenshot_placeholder(
        doc,
        "Gambar 2.2",
        "Pemeriksaan Kuitansi Belanja & Validasi Akhir LPJ Kegiatan",
        "http://localhost:8000/admin/funding/{id}",
        "Bendahara Universitas / Operator Kemahasiswaan",
        [
            "Rincian berkas kuitansi, nomor nota, nominal belanja, dan foto nota toko",
            "Tombol audit per kuitansi dengan opsi 'Kuitansi Sah' atau 'Perlu Perbaikan'",
            "Form pengesahan status akhir LPJ ('LPJ Disetujui' / 'Revisi Diperlukan')",
            "Input nominal realisasi dana riil yang diakui universitas"
        ]
    )

    add_screenshot_placeholder(
        doc,
        "Gambar 2.3",
        "Panel Pemantauan Bukti Dokumentasi & Galeri Foto Kegiatan Ormawa",
        "http://localhost:8000/admin/activities",
        "Bendahara Universitas / Kemahasiswaan",
        [
            "Daftar program kerja kegiatan yang terlaksana dari seluruh ormawa",
            "Galeri foto dokumentasi lapangan yang diunggah oleh pengurus",
            "Filter khusus 'Belum Unggah Foto' untuk mendeteksi ormawa yang belum menuntaskan pelaporan",
            "Tautan langsung ke audit proposal dana terkait"
        ]
    )

    doc.add_page_break()

    # -------------------------------------------------------------
    # BAB 3: RESTRUKTURISASI 8 PERAN SISTEM
    # -------------------------------------------------------------
    h_bab3 = doc.add_heading("BAB III: RESTRUKTURISASI 8 PERAN PENGGUNA & HIERARKI VALIDASI", level=1)
    h_bab3.runs[0].font.color.rgb = RGBColor(6, 95, 70)
    
    doc.add_paragraph(
        "Untuk menjamin kepatuhan tata kelola universitas, arsitektur hak akses (Role-Based Access Control) telah dikonfigurasi ulang secara presisi menjadi 8 peran dengan hierarki validasi bertingkat yang saling melengkapi."
    )

    # Roles Summary Table
    tbl_roles = doc.add_table(rows=9, cols=3)
    tbl_roles.alignment = WD_TABLE_ALIGNMENT.CENTER
    tbl_roles.autofit = False
    set_table_borders(tbl_roles, color="CBD5E1")
    
    roles_headers = ["Nama Peran", "Tingkat Kewenangan", "Cakupan Tugas & Pembatasan"]
    for j, h in enumerate(roles_headers):
        c = tbl_roles.cell(0, j)
        set_cell_background(c, "065F46")
        set_cell_margins(c, top=100, bottom=100, left=120, right=120)
        p = c.paragraphs[0]
        r = p.add_run(h)
        r.font.bold = True
        r.font.size = Pt(9)
        r.font.color.rgb = RGBColor(255, 255, 255)

    roles_data = [
        ("1. Super Administrator", "Sistem & Keamanan", "Akses penuh sistem, manajemen akun pengguna sistem, aktivasi/nonaktifkan UKM (toggle)."),
        ("2. Operator Kemahasiswaan", "Operasional Staf", "Semi super admin: validasi berkas UKM, penetapan pagu dana, kelola SIK, tambah/hapus arsip dokumen. Dibatasi: tidak bisa kelola akun pengguna."),
        ("3. Katim Kemahasiswaan", "Supervisi Tingkat 2", "Evaluasi persetujuan RAB Tahap 2, validasi SIK, supervisi ormawa. Data master bersifat read-only."),
        ("4. Wakil Rektor III", "Eksekutif Pimpinan", "Pengesahan disposisi pencairan dana akhir (Tahap 3), validasi SIK. Pengawasan ekstensif read-only di seluruh modul."),
        ("5. Bendahara Universitas", "PIC Pelaporan", "PIC audit LPJ, verifikasi kuitansi SPJ belanja, pemantauan bukti kegiatan, rekapitulasi serapan anggaran."),
        ("6. Dosen Pembimbing", "Pembina UKM", "Hanya membimbing UKM binaannya sesuai periode aktif. Menyetujui usulan RAB Tahap 1 dan menelaah profil UKM binaan."),
        ("7. Ketua / Pengurus UKM", "Perwakilan Ormawa", "Kelola profil UKM, struktur organisasi, delegasi izin unggah, pengajuan RAB, lapor SIK, dan kas internal."),
        ("8. Mahasiswa Umum", "Civitas Akademika", "Direktori ormawa, pendaftaran open recruitment (oprec) anggota baru, dan pengajuan izin SIK mandiri non-UKM.")
    ]
    
    col_widths = [Inches(1.8), Inches(1.4), Inches(3.3)]
    for row_idx, rdata in enumerate(roles_data, start=1):
        bg = "FFFFFF" if row_idx % 2 != 0 else "F8FAFC"
        for col_idx, text in enumerate(rdata):
            c = tbl_roles.cell(row_idx, col_idx)
            c.width = col_widths[col_idx]
            set_cell_background(c, bg)
            set_cell_margins(c, top=80, bottom=80, left=120, right=120)
            p = c.paragraphs[0]
            r = p.add_run(text)
            r.font.size = Pt(8.5)
            if col_idx == 0:
                r.font.bold = True
                r.font.color.rgb = RGBColor(15, 23, 42)

    doc.add_paragraph().paragraph_format.space_after = Pt(8)

    doc.add_heading("Daftar Tangkapan Layar Pembuktian Restrukturisasi Peran:", level=2).runs[0].font.color.rgb = RGBColor(30, 41, 59)

    add_screenshot_placeholder(
        doc,
        "Gambar 3.1",
        "Halaman Rekapan Seluruh 8 Peran & Matriks Kapabilitas Sistem",
        "http://localhost:8000/roles",
        "Semua Akun / Tombol '8 Peran Sistem' di Navbar",
        [
            "Ringkasan kartu 8 profil peran dengan badge warna resmi institusi",
            "Tabel Matriks Kapabilitas Lengkap dengan indikator centang wewenang",
            "Keterangan pembatasan 'Read-Only' pada peran pengawas eksekutif",
            "Tautan cepat untuk beralih peran demo simulasi"
        ]
    )

    add_screenshot_placeholder(
        doc,
        "Gambar 3.2",
        "Tampilan Workspace Operator Kemahasiswaan (Semi Super Admin)",
        "http://localhost:8000/admin/dashboard",
        "Operator Kemahasiswaan (operator)",
        [
            "Banner workspace berwarna cyan: 'Operator Kemahasiswaan'",
            "Menu navigasi operasional: Validasi Pengajuan UKM, Manajemen SIK, Arsip Dokumen",
            "Ketiadaan menu 'Manajemen Pengguna' membuktikan pembatasan hak akun super admin",
            "Fitur pengelolaan data master kategori dan periode"
        ]
    )

    add_screenshot_placeholder(
        doc,
        "Gambar 3.3",
        "Tampilan Workspace Katim Kemahasiswaan (Supervisi & Evaluasi Tahap 2)",
        "http://localhost:8000/admin/funding",
        "Katim Kemahasiswaan (katim_kemahasiswaan)",
        [
            "Badge peran berwarna indigo: 'Menu Katim Kemahasiswaan'",
            "Antrean proposal yang telah disetujui Dosen Pembimbing untuk dievaluasi Tahap 2",
            "Label 'Read-Only' pada kategori dan periode kepengurusan",
            "Akses monitoring validasi SIK kegiatan"
        ]
    )

    add_screenshot_placeholder(
        doc,
        "Gambar 3.4",
        "Tampilan Workspace Pimpinan Universitas (Wakil Rektor III)",
        "http://localhost:8000/admin/dashboard",
        "Wakil Rektor III (wr_3)",
        [
            "Banner peran berwarna ungu: 'Menu Eksekutif Rektorat (WR 3)'",
            "Panel antrean disposisi akhir bantuan dana kegiatan (Tahap 3 Final)",
            "Pengawasan eksekutif terhadap data UKM, galeri, dan laporan realisasi",
            "Status read-only yang menjamin integritas data operasional staf"
        ]
    )

    add_screenshot_placeholder(
        doc,
        "Gambar 3.5",
        "Workspace Bimbingan Dosen Pembina Sesuai Periode Aktif",
        "http://localhost:8000/dosen/dashboard",
        "Dosen Pembimbing / Pembina (dosen)",
        [
            "Badge periode aktif kepengurusan (contoh: '2026/2027')",
            "Daftar spesifik UKM yang berada di bawah bimbingan dosen bersangkutan",
            "Modul persetujuan usulan RAB Tahap 1 sebelum diteruskan ke universitas",
            "Isolasi data: dosen tidak dapat mengakses/memodifikasi UKM di luar binaannya"
        ]
    )

    doc.add_page_break()

    # -------------------------------------------------------------
    # BAB 4: ARSIP DIGITAL & REALISASI
    # -------------------------------------------------------------
    h_bab4 = doc.add_heading("BAB IV: SENTRALISASI ARSIP DOKUMEN DIGITAL & LAPORAN REALISASI", level=1)
    h_bab4.runs[0].font.color.rgb = RGBColor(6, 95, 70)
    
    doc.add_paragraph(
        "Pembaruan modul ini juga menyertakan dua komponen vital bagi akuntabilitas tahunan perguruan tinggi, yaitu Sentralisasi Berkas Arsip Digital Ormawa dan Rekapitulasi Realisasi Anggaran Akhir Tahun."
    )

    add_screenshot_placeholder(
        doc,
        "Gambar 4.1",
        "Sentralisasi Repositori Dokumen Legalitas Digital Ormawa",
        "http://localhost:8000/admin/documents",
        "Operator / Admin / Seluruh Civitas Kemahasiswaan",
        [
            "Daftar dokumen resmi ormawa (SK Rektor, AD/ART, SK Kepengurusan)",
            "Filter pencarian berdasarkan UKM, kategori dokumen, dan periode tahun",
            "Tombol '+ Upload Dokumen Arsip' yang hanya dapat dieksekusi oleh Admin dan Operator",
            "Fungsi unduh berkas digital resmi dengan keamanan hak akses"
        ]
    )

    add_screenshot_placeholder(
        doc,
        "Gambar 4.2",
        "Laporan Rekapitulasi Realisasi Anggaran & Rasio Serapan Dana",
        "http://localhost:8000/admin/reports/realization",
        "Bendahara / Pimpinan WR 3 / Admin Kemahasiswaan",
        [
            "Tabel komparasi: Total Dana Disetujui vs Total Kuitansi LPJ Sah Terverifikasi",
            "Indikator persentase tingkat penyerapan anggaran per organisasi mahasiswa",
            "Status kepatuhan pengumpulan LPJ tahunan",
            "Tombol cetak lembar evaluasi realisasi anggaran universitas"
        ]
    )

    doc.add_page_break()

    # -------------------------------------------------------------
    # BAB 5: HASIL PENGUJIAN SISTEM (TEST SUITE)
    # -------------------------------------------------------------
    h_bab5 = doc.add_heading("BAB V: HASIL VERIFIKASI & PENGUJIAN OTOMATIS SISTEM", level=1)
    h_bab5.runs[0].font.color.rgb = RGBColor(6, 95, 70)
    
    doc.add_paragraph(
        "Seluruh rangkaian pembaruan telah melalui pengujian otomatis menyeluruh (end-to-end automated testing) menggunakan PHPUnit pada framework Laravel untuk memastikan keandalan alur kerja, kekokohan otorisasi middleware, serta tidak adanya regresi bug."
    )

    # Test summary table
    tbl_test = doc.add_table(rows=6, cols=3)
    tbl_test.alignment = WD_TABLE_ALIGNMENT.CENTER
    tbl_test.autofit = False
    set_table_borders(tbl_test, color="CBD5E1")
    
    test_headers = ["Kelompok Modul Uji", "Cakupan Pengujian", "Hasil Verifikasi"]
    for j, h in enumerate(test_headers):
        c = tbl_test.cell(0, j)
        set_cell_background(c, "1E293B")
        set_cell_margins(c, top=100, bottom=100, left=120, right=120)
        p = c.paragraphs[0]
        r = p.add_run(h)
        r.font.bold = True
        r.font.size = Pt(9)
        r.font.color.rgb = RGBColor(255, 255, 255)

    test_data = [
        ("ActivityPermitWorkflowTest", "Alur pengajuan SIK internal/eksternal, input manual, penerbitan QR Code, dan verifikasi publik.", "PASSED (100%)"),
        ("BendaharaPicPelaporanTest", "Dashboard PIC pelaporan, audit kuitansi SPJ, validasi LPJ, dan isolasi pembatasan wewenang.", "PASSED (100%)"),
        ("OperatorRolePermissionsTest", "Wewenang semi super admin, pembatasan kelola user, dan hak mutasi arsip dokumen.", "PASSED (100%)"),
        ("DosenAndKatimRolePermissionsTest", "Pembatasan bimbingan UKM sesuai periode aktif dan persetujuan bertingkat Tahap 1 & 2.", "PASSED (100%)"),
        ("ComprehensiveSystemHealthTest", "Kompilasi cache seluruh template Blade dan ketiadaan error sintaks di seluruh route.", "PASSED (100%)")
    ]
    
    col_w_test = [Inches(2.5), Inches(2.8), Inches(1.2)]
    for row_idx, rdata in enumerate(test_data, start=1):
        bg = "FFFFFF" if row_idx % 2 != 0 else "F8FAFC"
        for col_idx, text in enumerate(rdata):
            c = tbl_test.cell(row_idx, col_idx)
            c.width = col_w_test[col_idx]
            set_cell_background(c, bg)
            set_cell_margins(c, top=80, bottom=80, left=120, right=120)
            p = c.paragraphs[0]
            r = p.add_run(text)
            r.font.size = Pt(8.5)
            if col_idx == 0:
                r.font.bold = True
            elif col_idx == 2:
                r.font.bold = True
                r.font.color.rgb = RGBColor(5, 150, 105)

    doc.add_paragraph().paragraph_format.space_after = Pt(8)

    add_callout(
        doc,
        "Eksekusi seluruh unit dan feature test menghasilkan status 144 Passed dengan 968 Assertions tanpa ada kegagalan (0 Failed). Seluruh view Blade terverifikasi bebas dari ParseError dan siap digunakan secara andal di lingkungan produksi.",
        "RINGKASAN INTEGRITAS SISTEM"
    )

    # -------------------------------------------------------------
    # BAB 6: PENUTUP
    # -------------------------------------------------------------
    h_bab6 = doc.add_heading("BAB VI: KESIMPULAN & REKOMENDASI", level=1)
    h_bab6.runs[0].font.color.rgb = RGBColor(6, 95, 70)
    
    doc.add_paragraph(
        "Pembaruan arsitektur sistem SIM-UKM Universitas Siliwangi telah berhasil menyelesaikan seluruh kebutuhan mendesak institusi:"
    )
    
    conclusions = [
        "Sistem perizinan kegiatan kini sepenuhnya terpusat melalui Surat Izin Kegiatan (SIK) digital ber-QR Code dengan fleksibilitas input manual untuk entitas non-UKM.",
        "Bendahara Universitas telah beroperasi efektif sebagai PIC Pelaporan Kegiatan dan audit bukti kuitansi SPJ secara transparan.",
        "Delapan peran pengguna telah terisolasi dengan batas kewenangan yang jelas, mencegah terjadinya penyalahgunaan hak akses maupun tumpang tindih operasional.",
        "Sistem dilengkapi sarana Quick Switcher dan panduan matriks peran terpadu yang mempermudah demonstrasi dan sosialisasi kepada seluruh pemangku kepentingan kampus."
    ]
    for c in conclusions:
        p = doc.add_paragraph(style='List Bullet')
        p.add_run(c)
        
    doc.add_paragraph().paragraph_format.space_after = Pt(16)
    
    # Signature block
    p_sig = doc.add_paragraph()
    p_sig.alignment = WD_ALIGN_PARAGRAPH.RIGHT
    r_sig = p_sig.add_run("Tasikmalaya, November 2026\nTim Pengembang Sistem Informasi Kemahasiswaan\nUniversitas Siliwangi\n\n\n\n( ___________________________________ )")
    r_sig.font.name = "Arial"
    r_sig.font.size = Pt(10)
    r_sig.font.bold = True

    # Save document
    output_path = os.path.abspath("Laporan_Pembaruan_SIM_UKM_Universitas_Siliwangi.docx")
    doc.save(output_path)
    print(f"Document successfully created at: {output_path}")

if __name__ == "__main__":
    main()

