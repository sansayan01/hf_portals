from pathlib import Path
from playwright.sync_api import sync_playwright

ROOT = Path(__file__).parent
OUT = ROOT / "output"
OUT.mkdir(exist_ok=True)
URL = (ROOT / "print.html").as_uri()
CHROME = r"C:\Program Files\Google\Chrome\Application\chrome.exe"

with sync_playwright() as p:
    browser = p.chromium.launch(executable_path=CHROME, headless=True, args=["--disable-gpu"])
    page = browser.new_page(viewport={"width": 1240, "height": 1754})
    page.goto(URL, wait_until="load")
    page.evaluate("document.fonts.ready")
    page.wait_for_timeout(1200)

    pages = page.locator(".page")
    print("pages:", pages.count())
    for i in range(pages.count()):
        info = pages.nth(i).evaluate(
            """el => ({sh: el.scrollHeight, ch: el.clientHeight, sw: el.scrollWidth, cw: el.clientWidth})"""
        )
        flag = "  <-- OVERFLOW" if info["sh"] > info["ch"] + 2 or info["sw"] > info["cw"] + 2 else ""
        print(f"page {i+1}: {info}{flag}")

    pdf_path = OUT / "Humanity-Foundation-Magazine-Print.pdf"
    page.pdf(
        path=str(pdf_path),
        width="210mm",
        height="297mm",
        margin={"top": "0", "bottom": "0", "left": "0", "right": "0"},
        print_background=True,
        prefer_css_page_size=False,
    )
    print("pdf:", pdf_path, pdf_path.stat().st_size)

    for i in range(min(pages.count(), 14)):
        pages.nth(i).screenshot(path=str(OUT / f"preview-{i+1:02d}.png"))

    browser.close()
