# HF Office Wall Design — HTML/SVG (7'6" × 9'4")

Nayi reference image (oval blue-gold design) jaisa hi wall design, Photoshop ke bina HTML me banaya gaya hai.
Design ka andar ka size bilkul exact hai: **90 inch (chaudai) × 112 inch (unchai)**
= 7'6" × 9'4". Saare shapes/text SVG vector hain, isliye bada print karne pe design phat-ta nahi.
HF ka **official golden logo** (`hf_home/public/images/logo-gold.png`) design me embed hai.

## Files

| File | Kaam |
|---|---|
| `index.html` | Asli design. Browser me kholo, bas. Logo base64 me embedded hai (single file). |
| `hf-wall-design-print.pdf` | Fabricator ko dene wali file. Ek page, size 90in × 112in (MediaBox 6480×8064 verified). |
| `hf-wall-design-100dpi.png` | Flat print image, 9000 × 11200 px (100 DPI at full size). |
| `preview-with-dimensions.png` | Size arrows ke saath browser preview (client ko dikhane ke liye). |
| `preview-flat.png` | Flat design ka chhota preview. |
| `index-old-wall.html.bak` | Purana (pehli reference wala) design backup — sirf record ke liye. |

## Design me kya hai (nayi reference image ke hisaab se)

- **White oval panel** — golden trim band ke saath, chaaron corners me royal blue (top-left, top-right, bottom bada blue field).
- **Official golden HF logo** — `hf_home/public/images/logo-gold.png` se embed, uske neeche blue haathon me
  golden heart with `+` sign, aur side me golden crescent arcs.
- **Center text** — navy serif me **HUMANITY**, golden serif me **FOUNDATION** (side me golden lines),
  neeche navy-gold pill me `Govt. Reg. No.- IV-190100489`,
  phir italic tagline "Together for a Healthier & Happier Society" + golden swoosh.
- **Teen service cards (ek row me)** — navy-gold icon circles ke saath:
  Health Services | Community Support | Better Health Brighter Future (beech me golden dividers).
- **Our Mission pill** — side golden lines ke saath, neeche italic me
  "Healthy People, Healthy Society" + golden swoosh.
- Background me halki grey wave lines (top-right, left side, bottom-left layered waves).

## Kaise kholein / use karein

1. `index.html` ko Chrome/Edge me kholo (fonts ke liye internet on rakho).
2. Upar buttons:
   - **Dimensions** — 7'6" / 9'4" size arrows on/off.
   - **Download SVG** — editable vector file (logo embedded base64, Illustrator/CorelDRAW me khulti hai).
   - **Print / Save PDF** — page size automatic 90in × 112in set hota hai.
3. Text/color change karna ho to `index.html` me SVG ke `<text>` elements ya `<defs>` ke gradients edit karo,
   phir `Print / Save PDF` se nayi PDF bana lo.

## Dhyaan dene wali baatein

- Logo official PNG (812 × 439 px) hai — design me ~32 inch wide lagta hai, isliye full-size print me
  thoda soft ho sakta hai. Fabricator ke paas official logo ka bada/vector file ho to wahi use karwao.
- Fonts Google Fonts se load hote hain: **Playfair Display** (heading, reg. pill, tagline, mission),
  **Barlow Condensed** (service cards), **Manrope** (UI).
- PDF/PNG exports me fonts render ho chuke hain — fabricator ko bhejne me internet ki zarurat nahi.
- Ye flat wall panel design hai (room/floor mockup nahi). Fabricator iski PDF/PNG se
  panel, backlight aur 3D letters ka kaam karega.
