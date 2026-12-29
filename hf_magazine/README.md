# Humanity Foundation — Healthy Society, Edition 01

A 14-page A4 print magazine and a responsive digital edition, built from the content on **hforg.in**.

## Files

| Path | What it is |
|---|---|
| `print.html` | 14-page A4 print source. Open in a browser → Print → Save as PDF (A4, no margins, background graphics on). |
| `show-a5-booklet.html` | 6-panel A5 show booklet: three A4 landscape sheets, fold each in the middle. |
| `web.html` | Responsive digital edition (desktop / tablet / phone). No build step needed; open it directly or serve the folder. |
| `build.py` | Builds the PDF with Playwright/Chrome and writes page previews to `output/`. |
| `build_booklet.py` | Builds the folded A5 booklet PDF and sheet previews to `output/`. |
| `qa_overflow.py` | Checks each print page for content overflow / footer overlap. |
| `output/Humanity-Foundation-Magazine-Print.pdf` | 14-page A4 PDF (595.9 × 841.9 pt). |
| `output/Show-Edition-A5-Booklet.pdf` | 3-page A4 landscape PDF (sheet 1 outside, sheet 2 inside, sheet 3 middle), carrying 6 A5 panels for the folded booklet. |
| `output/preview-01.png` … `preview-14.png` | Page previews. |
| `assets/images/` | Photography and logos used in both editions. |

## Show booklet (folded A5)

`show-a5-booklet.html` is a 6-panel A5 booklet on three A4 landscape sheets. The PDF is imposed for print: sheet 1 is the outside (black back | front cover), sheet 2 is the inside (data | board members), sheet 3 is the middle (team/modules | membership).

Page 2 carries a dashboard snapshot dated 23 Nov 2026: 59,918 surveys, 9,389 appointments, 2,149 team members and 37 blocks across 4 districts. These are aggregate counts only — no personal data.

Page 3 is the volunteer module: a five-node tree (Board Members → Head of State → District Manager → Block Manager → Relationship Officer) plus Office In-Charge, Camp Organizer and Staff / Pharmacist support roles, and the on-camp roles.

Page 5 is the board members page: seven rounded cards with portrait photos, names and roles (4 in the first row, 3 centred in the second), plus a short foundation quotation. Sayan Mondal has the updated photo from the WhatsApp folder.

The front cover uses the gold header logo from hforg.in, the Humanity Foundation name lockup with the tagline “Bringing Smile To Mankind” beneath it, a health-camp image from the gallery, and a QR code that opens https://hforg.in when scanned.

Pages 2–5 carry the gold logo watermark at 16% opacity (18% on navy); page 1 has no watermark and page 6 is a black gradient with a 10% watermark, the golden logo, and a donor thank-you block with the QR on the left and text on the right (no box, no “Donate” text). Page 2 has only the contact strip, without the thank-you or donation block.

Print three A4 landscape sheets, duplex, flip on short edge, then fold each on the centre line. Rebuild with `python3 build_booklet.py`.

## Build / QA

```bash
cd hf_magazine
python3 build.py          # regenerates output/*.pdf and output/preview-*.png
python3 qa_overflow.py    # checks page overflow before/after editing print.html
python3 build_booklet.py  # rebuilds the A4 landscape / A5 folded booklet PDF + previews
```

`build.py` expects Chrome at `C:\Program Files\Google\Chrome\Application\chrome.exe` (adjust `CHROME` if yours differs). It writes a 14-page PDF and 14 previews.

## Page map

1. Cover — “A healthy society is built together.”
2. Our mission — mission, vision, “only together we can build a healthy society.”
3. Who we are — registration, certificates, head office, reach.
4. The gap + approach — barriers and how the foundation works.
5. Medical Services
6. Patient Care Unit
7. Healthy Society
8. Financial Services
9. Government Projects
10. Legal Services
11. How we work + where we work (8 districts / 52+ blocks)
12. Our people + partners
13. Get involved + donation desk
14. Transparency + colophon

## Content source and facts

All org facts are taken from `hf_home/src/data/site.ts`, `programs.ts`, `team.ts`, `partners.ts`, and the hforg.in pages.

- Registered: **IV-190100489**; NGO Darpan **WB/2024/0469545**; registered **24 September 2024** at Kendriyanagar, Keshabganj Chati, Purba Bardhaman 713104.
- Head office: A2, 1st Floor, Shima Apartment, 1 K.N. Sen Road, Nagerbazar, Dumdum, Kolkata 700028.
- Contact: +91 97355 63157 · 033 4640 6586 · info@hforg.in.
- Six programmes: Medical Services, Patient Care Unit, Healthy Society, Financial Services, Government Projects, Legal Services.
- Board/team: Umakanta Jana (President), Suman Adhikary (VP), Sk Alamgir (Secretary), Anita Kayal (General Secretary), Suban Kujur (Member Secretary), Sayan Mondal (Joint Secretary), Samrat Adhikary (Treasurer).
- Partners: Suvida (Eskag), Kotak Mahindra Bank, Dr Lal PathLabs.
- Donation tiers: ₹500 / ₹1,000 / ₹2,500 / ₹5,000. The site describes payments as processed securely by Razorpay (UPI, cards, netbanking).
- Site-published reach: **8 districts / 52+ blocks**. The dashboard/public districts API currently lists 37 blocks across 4 districts — confirm the official number before print.

## Images

- Foundation photography from `hf_home/public/images/` (gallery, about, team, partners) plus the org badge/favicon. Images are chosen to match each page’s content: health camps, community events, team portraits, partner logos, about/office imagery.
- Print uses stills only (PDF/video not supported in print). The digital edition is also static-image based; no video was added because no owned/licensed footage was provided.
- `Sayan Mondal` has no photo in the source data, so his team card and the booklet board page use the “SM” monogram placeholder. Add a portrait if available.
- Stock imagery/footage was not used. If they want it later, add only commercial-safe/licensed assets that match the page’s message.

## Before print — confirm these

1. **Reach number:** 8 districts / 52+ blocks (site) vs 37 blocks / 4 districts (dashboard API).
2. **Online donation:** the site says Razorpay/UPI/cards/netbanking is live and points to the dashboard API. Test the real donation flow, or change the magazine to “contact the donation desk” before publishing.
3. **Certificates:** 80G / 12A / LEI / PAN are shown as registered/eligible. Verify the exact status and document details with the registrar before print.
4. **Board photo:** replace the “SM” monogram with Sayan Mondal’s portrait if he approves.
5. **Beneficiary/child photos:** confirm consent/approval for every image, especially close-ups of children and vulnerable families.
6. **Mission wording:** the edition uses the hforg.in mission line. If the board has an approved longer statement, swap it in.

## Notes

- No registration number, tax status, trustee name, address, phone, bank detail, impact stat, or beneficiary story was invented. Anything not confirmed is labelled “to be confirmed” / “prepared for review” in the source content.
- The print edition is fixed A4; do not shrink it on a phone. Use `web.html` for mobile.
- The digital edition links to the PDF in `output/`. If you move files, update that relative link.
