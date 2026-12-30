from pathlib import Path
from docx import Document
from docx.shared import Pt, Cm, RGBColor, Mm
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_BREAK
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
import re

ROOT = Path(__file__).parent
OUT = ROOT / "output" / "Humanity-Foundation_Authorization-Helpwind-Welfare-Foundation.docx"
LOGO = ROOT / "assets" / "logo.png"

GREEN = RGBColor(0x06, 0x2B, 0x24)
GREEN2 = RGBColor(0x10, 0x50, 0x44)
GOLD = RGBColor(0x8F, 0x64, 0x10)
INK = RGBColor(0x1B, 0x23, 0x33)
MUTED = RGBColor(0x5B, 0x64, 0x72)
WHITE = RGBColor(0xFF, 0xFF, 0xFF)


NAME_RE = re.compile(r"(Humanity Foundation|Helpwind Welfare Foundation)")


def add_marked_text(p, text, size=9, color=INK, bold=False, italic=False, font="Calibri"):
    """Add runs, making foundation names bold + yellow highlight."""
    for part in NAME_RE.split(text):
        if not part:
            continue
        r = p.add_run(part)
        is_name = bool(NAME_RE.fullmatch(part))
        r.bold = True if is_name else bold
        r.italic = italic
        r.font.size = Pt(size)
        r.font.color.rgb = color
        r.font.name = font
    return p


def shade(cell, hexcolor):
    tcPr = cell._tc.get_or_add_tcPr()
    shd = OxmlElement("w:shd")
    shd.set(qn("w:val"), "clear")
    shd.set(qn("w:color"), "auto")
    shd.set(qn("w:fill"), hexcolor)
    tcPr.append(shd)


def cell_margins(cell, top=80, start=120, bottom=80, end=120):
    tcPr = cell._tc.get_or_add_tcPr()
    mar = OxmlElement("w:tcMar")
    for tag, val in (("top", top), ("start", start), ("bottom", bottom), ("end", end)):
        el = OxmlElement(f"w:{tag}")
        el.set(qn("w:w"), str(val))
        el.set(qn("w:type"), "dxa")
        mar.append(el)
    tcPr.append(mar)


def set_cell_text(cell, text="", bold=False, color=INK, size=9, italic=False, align=None):
    cell.text = ""
    p = cell.paragraphs[0]
    p.paragraph_format.space_before = Pt(0)
    p.paragraph_format.space_after = Pt(0)
    p.paragraph_format.line_spacing = 1.05
    if align is not None:
        p.alignment = align
    add_marked_text(p, text, size=size, color=color, bold=bold, italic=italic, font="Calibri")
    return p


def para(doc="", text="", size=9, bold=False, italic=False, color=INK, space_before=0, space_after=3, line=1.12, align=None):
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(space_before)
    p.paragraph_format.space_after = Pt(space_after)
    p.paragraph_format.line_spacing = line
    if align is not None:
        p.alignment = align
    if text:
        add_marked_text(p, text, size=size, color=color, bold=bold, italic=italic, font="Calibri")
    return p


def rich(p, parts, size=9, color=INK):
    """parts: list of (text, bold, italic)"""
    for text, bold, italic in parts:
        add_marked_text(p, text, size=size, color=color, bold=bold, italic=italic, font="Calibri")
    return p


def bottom_border(p, color="B47E14", size=12):
    pPr = p._p.get_or_add_pPr()
    pbdr = OxmlElement("w:pBdr")
    bottom = OxmlElement("w:bottom")
    bottom.set(qn("w:val"), "single")
    bottom.set(qn("w:sz"), str(size))
    bottom.set(qn("w:space"), "1")
    bottom.set(qn("w:color"), color)
    pbdr.append(bottom)
    pPr.append(pbdr)


def add_page_field(paragraph):
    run = paragraph.add_run()
    fld1 = OxmlElement("w:fldChar"); fld1.set(qn("w:fldCharType"), "begin")
    instr = OxmlElement("w:instrText"); instr.set(qn("xml:space"), "preserve"); instr.text = " PAGE "
    fld2 = OxmlElement("w:fldChar"); fld2.set(qn("w:fldCharType"), "separate")
    t = OxmlElement("w:t"); t.text = "1"
    fld3 = OxmlElement("w:fldChar"); fld3.set(qn("w:fldCharType"), "end")
    run._r.append(fld1); run._r.append(instr); run._r.append(fld2); run._r.append(t); run._r.append(fld3)


def setup_section(doc):
    sec = doc.sections[0]
    sec.page_width = Mm(210)
    sec.page_height = Mm(297)
    sec.top_margin = Mm(16)
    sec.bottom_margin = Mm(16)
    sec.left_margin = Mm(16)
    sec.right_margin = Mm(16)
    sec.header_distance = Mm(8)
    sec.footer_distance = Mm(8)

    def cell_border_top(cell, color="B47E14", sz=12):
        tcPr = cell._tc.get_or_add_tcPr()
        borders = OxmlElement("w:tcBorders")
        top = OxmlElement("w:top")
        top.set(qn("w:val"), "single")
        top.set(qn("w:sz"), str(sz))
        top.set(qn("w:space"), "0")
        top.set(qn("w:color"), color)
        borders.append(top)
        tcPr.append(borders)

    # Header: logo + identity + legal strip
    header = sec.header
    header.is_linked_to_previous = False
    hp = header.paragraphs[0]
    hp.text = ""
    hp.paragraph_format.space_after = Pt(0)

    t = header.add_table(rows=1, cols=3, width=Mm(178))
    t.autofit = False
    t.alignment = WD_TABLE_ALIGNMENT.CENTER
    left, center, right = t.rows[0].cells
    left.width = Cm(3.4); center.width = Cm(9.2); right.width = Cm(5.2)
    for c in (left, center, right):
        cell_margins(c, 0, 0, 0, 0)

    p = left.paragraphs[0]
    p.paragraph_format.space_after = Pt(0)
    p.add_run().add_picture(str(LOGO), width=Mm(14))

    p = center.paragraphs[0]
    p.paragraph_format.space_after = Pt(0)
    r = p.add_run("REGISTERED NON-GOVERNMENT ORGANIZATION")
    r.font.size = Pt(6.5); r.bold = True; r.font.color.rgb = GOLD; r.font.name = "Manrope"
    p = center.add_paragraph(); p.paragraph_format.space_before = Pt(1); p.paragraph_format.space_after = Pt(0)
    r = p.add_run("Humanity Foundation")
    r.bold = True; r.font.size = Pt(19); r.font.color.rgb = GREEN; r.font.name = "Playfair Display"
    p = center.add_paragraph(); p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(0)
    r = p.add_run("Bringing Smile To Mankind")
    r.italic = True; r.font.size = Pt(9); r.font.color.rgb = GREEN2; r.font.name = "Playfair Display"

    p = right.paragraphs[0]
    p.paragraph_format.space_after = Pt(0)
    r = p.add_run("GET IN TOUCH")
    r.font.size = Pt(6.5); r.bold = True; r.font.color.rgb = GOLD; r.font.name = "Manrope"
    for label, value in [("Call", "+91 97355 63157"), ("E-mail", "info@hforg.in"), ("Website", "www.hforg.in")]:
        p = right.add_paragraph(); p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(0); p.paragraph_format.line_spacing = 1.0
        r = p.add_run(label + ": "); r.font.size = Pt(7); r.font.color.rgb = MUTED; r.font.name = "Manrope"
        r = p.add_run(value); r.font.size = Pt(7.5); r.bold = True; r.font.color.rgb = GREEN; r.font.name = "Manrope"

    legal = header.add_paragraph()
    legal.paragraph_format.space_before = Pt(2)
    legal.paragraph_format.space_after = Pt(0)
    r = legal.add_run("Reg. No. IV-190100489  |  NGO Darpan WB/2024/0469545  |  Registered 24 Sep 2024")
    r.font.size = Pt(6.5); r.font.color.rgb = MUTED; r.font.name = "Manrope"
    r = legal.add_run("     Head Office: A2, 1st Floor, Shima Apartment, 1 K.N. Sen Road, Nagerbazar, Dumdum, Kolkata — 700028, West Bengal")
    r.font.size = Pt(6.5); r.font.color.rgb = MUTED; r.font.name = "Manrope"
    bottom_border(legal, "B47E14", 12)

    # Footer: dark band + page number
    footer = sec.footer
    footer.is_linked_to_previous = False
    fp = footer.paragraphs[0]
    fp.text = ""
    fp.alignment = WD_ALIGN_PARAGRAPH.CENTER

    ft = footer.add_table(rows=1, cols=3, width=Mm(178))
    ft.autofit = False
    ft.alignment = WD_TABLE_ALIGNMENT.CENTER
    fl, fc, fr = ft.rows[0].cells
    fl.width = Cm(5.2); fc.width = Cm(7.0); fr.width = Cm(5.6)
    for c in (fl, fc, fr):
        shade(c, "062B24")
        cell_margins(c, 80, 100, 80, 100)
        cell_border_top(c)

    p = fl.paragraphs[0]; p.paragraph_format.space_after = Pt(0)
    r = p.add_run(); r.add_picture(str(LOGO), width=Mm(10))
    p = fl.add_paragraph(); p.paragraph_format.space_before = Pt(1); p.paragraph_format.space_after = Pt(0)
    r = p.add_run("HUMANITY FOUNDATION"); r.bold = True; r.font.size = Pt(8); r.font.color.rgb = WHITE; r.font.name = "Playfair Display"
    p = fl.add_paragraph(); p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(0)
    r = p.add_run("Bringing Smile To Mankind"); r.italic = True; r.font.size = Pt(7); r.font.color.rgb = RGBColor(0xF2,0xC4,0x63); r.font.name = "Playfair Display"

    p = fc.paragraphs[0]; p.alignment = WD_ALIGN_PARAGRAPH.CENTER; p.paragraph_format.space_after = Pt(0)
    r = p.add_run("Reg. No. IV-190100489\nNGO Darpan WB/2024/0469545")
    r.font.size = Pt(6.5); r.font.color.rgb = RGBColor(0xD9,0xD9,0xD9); r.font.name = "Manrope"

    p = fr.paragraphs[0]; p.alignment = WD_ALIGN_PARAGRAPH.RIGHT; p.paragraph_format.space_after = Pt(0)
    r = p.add_run("+91 97355 63157  |  033 4640 6586\ninfo@hforg.in  |  www.hforg.in")
    r.font.size = Pt(6.5); r.font.color.rgb = RGBColor(0xD9,0xD9,0xD9); r.font.name = "Manrope"
    p = fr.add_paragraph(); p.alignment = WD_ALIGN_PARAGRAPH.RIGHT; p.paragraph_format.space_before = Pt(1); p.paragraph_format.space_after = Pt(0)
    p.add_run().add_picture(str(ROOT / "assets" / "qr-web.png"), width=Mm(9))

    pagep = footer.add_paragraph()
    pagep.alignment = WD_ALIGN_PARAGRAPH.CENTER
    pagep.paragraph_format.space_before = Pt(1)
    r = pagep.add_run("Humanity Foundation  |  Ref. HF/AUTH/2026-27/001  |  Page ")
    r.font.size = Pt(7); r.font.color.rgb = MUTED; r.font.name = "Manrope"
    add_page_field(pagep)
    for rr in pagep.runs:
        rr.font.size = Pt(7); rr.font.color.rgb = MUTED; rr.font.name = "Manrope"


def h1(doc, small, big):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.space_before = Pt(6)
    p.paragraph_format.space_after = Pt(0)
    r = p.add_run(small.upper())
    r.bold = True; r.font.size = Pt(7.5); r.font.color.rgb = GOLD; r.font.name = "Calibri"
    r.font.all_caps = True
    p2 = doc.add_paragraph()
    p2.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p2.paragraph_format.space_before = Pt(1)
    p2.paragraph_format.space_after = Pt(4)
    r2 = p2.add_run(big)
    r2.bold = True; r2.font.size = Pt(17); r2.font.color.rgb = GREEN; r2.font.name = "Cambria"
    bottom_border(p2, "B47E14", 10)


def point(doc, num, title, label, body, bullets):
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(8)
    p.paragraph_format.space_after = Pt(0)
    p.paragraph_format.line_spacing = 1.0
    r = p.add_run(f"{num}  ")
    r.bold = True; r.font.size = Pt(16); r.font.color.rgb = GOLD; r.font.name = "Cambria"
    r2 = p.add_run(title)
    r2.bold = True; r2.font.size = Pt(13.5); r2.font.color.rgb = GREEN; r2.font.name = "Cambria"
    p2 = doc.add_paragraph()
    p2.paragraph_format.space_before = Pt(0)
    p2.paragraph_format.space_after = Pt(3)
    r3 = p2.add_run(label.upper())
    r3.bold = True; r3.font.size = Pt(7.5); r3.font.color.rgb = GOLD; r3.font.name = "Calibri"
    r3.font.all_caps = True
    para(doc, body, size=9, space_after=2)
    for b in bullets:
        p = doc.add_paragraph(style="List Bullet")
        p.paragraph_format.space_before = Pt(0)
        p.paragraph_format.space_after = Pt(1)
        p.paragraph_format.line_spacing = 1.08
        # support simple bold lead before colon
        if ":" in b and len(b.split(":", 1)[0]) < 45:
            lead, rest = b.split(":", 1)
            add_marked_text(p, lead + ":", size=9, color=GREEN, bold=True, font="Calibri")
            add_marked_text(p, rest, size=9, color=INK, font="Calibri")
        else:
            add_marked_text(p, b, size=9, color=INK, font="Calibri")


def org_table(doc):
    rows = [
        ("Organization Name", "Helpwind Welfare Foundation"),
        ("Legal Status", "Section 8 Company, registered under the Companies Act, 2013 (Registration No. 255893, dated 25 July 2022)"),
        ("PAN", "AAGCH4180F"),
        ("NGO Darpan ID", "WB/2022/0323274 (registered on 24 August 2022)"),
        ("Office Bearers", "Mr. Gopal Chandra Bera — President  |  Mr. Deben Kumar Chakraborty — Secretary  |  Mr. Debasish Maji — Treasurer"),
        ("E-mail", "helpwindw26@gmail.com"),
    ]
    t = doc.add_table(rows=1 + len(rows), cols=2)
    t.style = "Table Grid"
    t.alignment = WD_TABLE_ALIGNMENT.CENTER
    t.autofit = False
    # header
    hdr = t.rows[0]
    merged = hdr.cells[0].merge(hdr.cells[1])
    set_cell_text(merged, "ORGANIZATION DETAILS", bold=True, color=WHITE, size=7.5)
    shade(merged, "0B3B32")
    cell_margins(merged)
    for i, (k, v) in enumerate(rows, start=1):
        row = t.rows[i]
        set_cell_text(row.cells[0], k, bold=True, color=GREEN, size=8.5)
        shade(row.cells[0], "F7F4EC")
        set_cell_text(row.cells[1], v, size=8.5)
        cell_margins(row.cells[0]); cell_margins(row.cells[1])
    for row in t.rows:
        row.cells[0].width = Cm(4.2)
        row.cells[1].width = Cm(13.0)
    return t


def sig_block(doc, heading, role):
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(4)
    p.paragraph_format.space_after = Pt(1)
    r = p.add_run(heading)
    r.italic = True; r.bold = True; r.font.size = Pt(11); r.font.color.rgb = GREEN; r.font.name = "Cambria"
    p2 = doc.add_paragraph()
    p2.paragraph_format.space_before = Pt(0)
    p2.paragraph_format.space_after = Pt(10)
    r2 = p2.add_run(role)
    r2.bold = True; r2.font.size = Pt(9); r2.font.name = "Calibri"; r2.font.color.rgb = INK
    for label in ["Name: _______________________________", "Designation: _________________________", "Signature and Seal: ____________________"]:
        pp = doc.add_paragraph()
        pp.paragraph_format.space_before = Pt(0)
        pp.paragraph_format.space_after = Pt(7)
        rr = pp.add_run(label)
        rr.font.size = Pt(9); rr.font.name = "Calibri"; rr.font.color.rgb = INK


def build():
    doc = Document()
    setup_section(doc)

    # base style
    style = doc.styles["Normal"]
    style.font.name = "Calibri"
    style.font.size = Pt(9)

    # ---------------- PAGE 1 ----------------
    para(doc, "Ref. No.: HF/AUTH/2026-27/001", size=8.5, color=MUTED, space_after=0)
    para(doc, "Date: 30 December 2026", size=8.5, color=MUTED, space_after=4, align=WD_ALIGN_PARAGRAPH.RIGHT)

    h1(doc, "Authorization Letter", "Working Arrangement Authorization")

    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(2)
    p.paragraph_format.space_after = Pt(4)
    rich(p, [("To, ", True, False), ("Helpwind Welfare Foundation", False, False)], size=9)
    p.add_run("\nVillage & P.O. Basudevpur, East Midnapore,\nWest Bengal — 721452\nAttn: Mr. Gopal Chandra Bera, President").font.size = Pt(9)

    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(2)
    p.paragraph_format.space_after = Pt(4)
    rich(p, [("Subject: ", True, False), ("Authorization for a working arrangement and joint welfare work with Humanity Foundation.", False, False)], size=9)

    para(doc, "We are pleased to inform you that Humanity Foundation, a Registered Non-Government Organization, hereby authorizes and recognizes Helpwind Welfare Foundation as a working organization for joint social welfare activities. Both organizations share a common commitment towards community welfare and wish to work together in the interest of society.", size=9, space_after=4)

    org_table(doc)

    para(doc, "Mr. Gopal Chandra Bera, President, is authorized to represent Helpwind Welfare Foundation in coordinating the working arrangement with us. Within this authorization, Helpwind Welfare Foundation may:", size=9, space_before=4, space_after=2)
    for b in [
        "Explore, plan and implement joint social welfare, education, health, relief and community development programs;",
        "Coordinate meetings, events and field-level activities with us, in mutual discussion and coordination;",
        "Interact with communities and stakeholders regarding the jointly undertaken activities; and",
        "Extend cooperation to our team during such joint programs and activities.",
    ]:
        p = doc.add_paragraph(style="List Bullet")
        p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(1); p.paragraph_format.line_spacing = 1.08
        r = p.add_run(b); r.font.size = Pt(9); r.font.name = "Calibri"; r.font.color.rgb = INK

    para(doc, "This authorization shall remain valid from the date of issue until it is withdrawn or revoked in writing by Humanity Foundation. We request all concerned authorities, organizations and individuals to kindly extend their cooperation to Helpwind Welfare Foundation in carrying out the above-mentioned work.", size=9, space_before=3, space_after=3)
    para(doc, "We welcome Helpwind Welfare Foundation as our collaborating organization and look forward to a long-term association.", size=9, space_before=2, space_after=0)

    doc.add_page_break()

    # ---------------- PAGE 2 ----------------
    para(doc, "Ref. No.: HF/AUTH/2026-27/001", size=8.5, color=MUTED, space_after=0)
    para(doc, "Page 2 of 3", size=8.5, color=MUTED, space_after=4, align=WD_ALIGN_PARAGRAPH.RIGHT)
    h1(doc, "Working Arrangement Framework", "Key Terms (1–2)")
    para(doc, "To: Helpwind Welfare Foundation\nVillage & P.O. Basudevpur, East Midnapore,\nWest Bengal — 721452\nAttn: Mr. Gopal Chandra Bera, President", size=9, space_after=2)
    para(doc, "Subject: Key terms of the working arrangement (1–2) with Humanity Foundation.", size=9, bold=True, space_after=3)
    para(doc, "The following key terms set out the conditions and understandings for the working arrangement. They form an integral part of this authorization and are to be read together with the letter on page 1.", size=9, space_after=2)

    point(doc, 1, "Mission Healthy Society", "Joint Support",
          "Humanity Foundation's Mission Healthy Society is the shared mission under which this working arrangement will operate. Helpwind Welfare Foundation will extend its support, coordination and field-level cooperation to help implement the mission's activities.",
          [
            "Joint planning and execution of health, awareness, relief and community welfare activities under Mission Healthy Society.",
            "Mutual consultation before launch; clear division of roles and responsibilities.",
            "Helpwind's support will be within the agreed scope and mutually approved plans.",
          ])
    point(doc, 2, "Teamwork, Deployment and Honorarium", "Operational Support",
          "The parties will work as a team. Helpwind will deploy the required candidates for DM, BM and RO. Humanity Foundation will provide honorarium from its own account only for BM and RO. For DM, Humanity Foundation will estimate the honorarium and credit it to Helpwind's account; Helpwind will then provide the DM honorarium from its own account. Deployment and honorarium are separate; Helpwind's deployment arrangement does not include honorarium.",
          [
            "Helpwind: deployment of candidates for DM, BM and RO.",
            "Humanity Foundation: honorarium for BM and RO from its own account.",
            "DM: Humanity Foundation estimates and credits the honorarium to Helpwind's account; Helpwind provides the DM honorarium from its account.",
            "All amounts to be documented and reconciled; no direct transfer of honorarium from Humanity Foundation to DM for the DM honorarium.",
          ])

    doc.add_page_break()

    # ---------------- PAGE 3 ----------------
    para(doc, "Ref. No.: HF/AUTH/2026-27/001", size=8.5, color=MUTED, space_after=0)
    para(doc, "Page 3 of 3", size=8.5, color=MUTED, space_after=4, align=WD_ALIGN_PARAGRAPH.RIGHT)
    h1(doc, "Working Arrangement Framework", "Key Terms (3–4) & Acceptance")
    para(doc, "Subject: Key terms of the working arrangement (3–4) and acceptance with Humanity Foundation.", size=9, bold=True, space_after=3)
    para(doc, "Points 1 and 2 are on page 2. The following key terms complete the working arrangement framework and are followed by acceptance.", size=9, space_after=2)

    point(doc, 3, "Offer Letters", "No Counter-Document",
          "Humanity Foundation will issue offer letters to DM, BM and RO for their respective roles directly from its official email ID. Each person will receive the offer letter directly from Humanity Foundation; DM will not issue or forward an offer letter to BM or RO. Candidates may be sourced through Helpwind or another NGO, but this does not change Humanity Foundation's role as the issuing authority. If DM/BM/RO come through Helpwind Welfare Foundation, they will carry out the work and follow Humanity Foundation's instructions within the agreed scope. Helpwind is not required to provide any offer letter or counter-document in return. The parties understand this; Humanity Foundation will not demand such a document from Helpwind as a condition of the working arrangement.",
          [
            "Humanity Foundation: issue offer letters to DM, BM and RO for their respective roles directly from its official email ID; each receives the offer directly, and DM does not forward offers to BM/RO.",
            "Helpwind: no offer letter or counter-document to be provided in return.",
            "All DM/BM/RO, whether sourced through Helpwind Welfare Foundation or another NGO, will carry out the work and follow Humanity Foundation's instructions within the agreed scope.",
            "Both sides to follow the agreed appointment/coordination process; no exchange of documents beyond this understanding.",
          ])
    point(doc, 4, "Geographic Scope", "Current Phase",
          "For the current phase, this working arrangement will be limited to Purba Medinipur and Paschim Medinipur districts. No activities, deployment, honorarium or commitments will be extended to other districts without prior written approval of Humanity Foundation.",
          [
            "In scope: Purba Medinipur and Paschim Medinipur.",
            "Other districts: not in scope; no exchange of any resources, documents or commitments.",
            "Any expansion requires prior written approval and a revised letter or agreement.",
          ])

    # General understanding note
    t = doc.add_table(rows=1, cols=1)
    t.style = "Table Grid"
    c = t.rows[0].cells[0]
    c.width = Cm(17.2)
    set_cell_text(c, "", size=9)
    p = c.paragraphs[0]
    p.paragraph_format.space_before = Pt(1); p.paragraph_format.space_after = Pt(1); p.paragraph_format.line_spacing = 1.08
    r = p.add_run("General understanding: "); r.bold = True; r.font.size = Pt(9); r.font.color.rgb = GREEN; r.font.name = "Calibri"
    r2 = p.add_run("This authorization does not confer authority to make financial commitments, enter into contracts, or make representations on behalf of Humanity Foundation beyond the scope mutually agreed in writing. Any such commitment requires prior written approval. This authorization remains valid until withdrawn or revoked in writing by Humanity Foundation.")
    r2.font.size = Pt(9); r2.font.name = "Calibri"; r2.font.color.rgb = INK
    shade(c, "F7F4EC"); cell_margins(c, 120, 180, 120, 180)

    para(doc, "", size=6, space_after=2)

    # Signature blocks side by side
    sig = doc.add_table(rows=1, cols=2)
    sig.autofit = False
    sig.alignment = WD_TABLE_ALIGNMENT.CENTER
    left, right = sig.rows[0].cells
    left.width = Cm(8.4); right.width = Cm(8.4)
    for cell, heading, role in [
        (left, "For Humanity Foundation", "(Authorized Signatory)"),
        (right, "Accepted for Helpwind Welfare Foundation", "(Authorized Representative)"),
    ]:
        cell.text = ""
        p = cell.paragraphs[0]
        p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(1)
        add_marked_text(p, heading, size=11, color=GREEN, bold=True, italic=True, font="Cambria")
        p2 = cell.add_paragraph(); p2.paragraph_format.space_before = Pt(0); p2.paragraph_format.space_after = Pt(10)
        r2 = p2.add_run(role); r2.bold = True; r2.font.size = Pt(9); r2.font.name = "Calibri"
        for label in ["Name: _______________________________", "Designation: _________________________", "Signature and Seal: ____________________"]:
            pp = cell.add_paragraph(); pp.paragraph_format.space_before = Pt(0); pp.paragraph_format.space_after = Pt(7)
            rr = pp.add_run(label); rr.font.size = Pt(9); rr.font.name = "Calibri"; rr.font.color.rgb = INK

    OUT.parent.mkdir(exist_ok=True)
    doc.save(OUT)
    print("saved", OUT, OUT.stat().st_size)


if __name__ == "__main__":
    build()
