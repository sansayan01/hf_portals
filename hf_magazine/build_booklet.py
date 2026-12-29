from pathlib import Path
from playwright.sync_api import sync_playwright

ROOT = Path(__file__).parent
SRC = ROOT / "show-a5-booklet.html"
OUT = ROOT / "output"
OUT.mkdir(exist_ok=True)
PDF = OUT / "Show-Edition-A5-Booklet.pdf"
CHROME = r"C:\Program Files\Google\Chrome\Application\chrome.exe"

with sync_playwright() as p:
    browser = p.chromium.launch(executable_path=CHROME, headless=True, args=["--disable-gpu"])
    page = browser.new_page(viewport={"width": 1400, "height": 1000})
    page.goto(SRC.as_uri(), wait_until="load")
    page.emulate_media(media="print")
    page.evaluate("document.fonts.ready")
    page.wait_for_timeout(1000)

    sheets = page.locator(".sheet")
    print("sheets:", sheets.count())
    ok = True
    for s in range(sheets.count()):
        panels = sheets.nth(s).locator(".panel")
        print(f" sheet {s+1}: panels={panels.count()}")
        for i in range(panels.count()):
            info = panels.nth(i).evaluate("""el => {
              const body = el.querySelector('.p-body') || el.querySelector('.black-center') || el;
              const foot = el.querySelector('.p-foot');
              const br = body.getBoundingClientRect();
              const fr = foot ? foot.getBoundingClientRect() : null;
              return {
                bodySH: body.scrollHeight, bodyCH: body.clientHeight,
                bodyBottom: Math.round(br.bottom - el.getBoundingClientRect().top),
                footTop: fr ? Math.round(fr.top - el.getBoundingClientRect().top) : null,
                panelH: Math.round(el.getBoundingClientRect().height)
              };
            }""")
            bad = info["bodySH"] > info["bodyCH"] + 2 or (info["footTop"] is not None and info["bodyBottom"] > info["footTop"])
            ok = ok and not bad
            print(f"  panel {i+1}: {info} {'OVERFLOW' if bad else 'ok'}")

    if not ok:
        print("Fix layout before exporting.")
        browser.close()
        raise SystemExit(1)

    page.pdf(path=str(PDF), width="297mm", height="210mm", margin={"top": "0", "bottom": "0", "left": "0", "right": "0"}, print_background=True, prefer_css_page_size=False)
    print("pdf:", PDF, PDF.stat().st_size)
    for s in range(sheets.count()):
        sheets.nth(s).screenshot(path=str(OUT / f"show-booklet-sheet-{s+1}.png"))
    browser.close()
