from pathlib import Path
from playwright.sync_api import sync_playwright

ROOT = Path(__file__).parent
URL = (ROOT / "print.html").as_uri()
CHROME = r"C:\Program Files\Google\Chrome\Application\chrome.exe"

with sync_playwright() as p:
    browser = p.chromium.launch(executable_path=CHROME, headless=True)
    page = browser.new_page(viewport={"width": 1240, "height": 1754})
    page.goto(URL, wait_until="load")
    page.evaluate("document.fonts.ready")
    page.wait_for_timeout(600)
    pages = page.locator(".page")
    for i in range(pages.count()):
        info = pages.nth(i).evaluate(
            """root => {
              const pad = root.querySelector('.pad');
              if (!pad) return {padScroll: null, overlap: null, contentBottom: null, footTop: null};
              const pr = pad.getBoundingClientRect();
              const foot = root.querySelector('.page-foot');
              const fr = foot ? foot.getBoundingClientRect() : null;
              let maxBottom = 0;
              pad.querySelectorAll('*').forEach(el => {
                if (el.closest('.page-foot')) return;
                const r = el.getBoundingClientRect();
                if (r.height === 0) return;
                if (r.bottom > maxBottom) maxBottom = r.bottom;
              });
              return {
                padScroll: pad.scrollHeight - pad.clientHeight,
                contentBottom: Math.round(maxBottom - pr.top),
                padBottom: Math.round(pr.height),
                footTop: fr ? Math.round(fr.top - pr.top) : null,
                overlap: fr ? Math.round(maxBottom - fr.top) : null
              };
            }"""
        )
        print(f"page {i+1}: {info}")
    browser.close()
