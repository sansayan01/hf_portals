import os
import subprocess
from pathlib import Path

ROOT = Path(__file__).parent
HTML = ROOT / "authorization-helpwind.html"
OUT = ROOT / "output" / "Humanity-Foundation_Authorization-Helpwind-Welfare-Foundation.pdf"
TMP = OUT.with_suffix(".tmp.pdf")
CHROME = r"C:\Program Files\Google\Chrome\Application\chrome.exe"

OUT.parent.mkdir(exist_ok=True)
if TMP.exists():
    TMP.unlink()

cmd = [
    CHROME, "--headless=new", "--disable-gpu", "--no-sandbox",
    "--no-pdf-header-footer", "--virtual-time-budget=12000",
    f"--print-to-pdf={TMP.as_posix()}",
    HTML.as_uri(),
]
subprocess.run(cmd, check=True, timeout=120)
os.replace(TMP, OUT)
print("pdf:", OUT, OUT.stat().st_size, "bytes")
