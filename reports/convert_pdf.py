import subprocess
import os

edge_path = r"C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe"
html_path = os.path.abspath(r"reports\laporan_konten_publik.html")
pdf_path = os.path.abspath(r"Laporan_Grup_Menu_Konten_Publik_Sleman.pdf")

url = "file:///" + html_path.replace("\\", "/")

cmd = [
    edge_path,
    "--headless",
    "--disable-gpu",
    "--no-pdf-header-footer",
    f"--print-to-pdf={pdf_path}",
    url
]

print("Running command:", cmd)
res = subprocess.run(cmd, capture_output=True, text=True)
print("Return code:", res.returncode)
print("Stdout:", res.stdout)
print("Stderr:", res.stderr)

if os.path.exists(pdf_path):
    print(f"PDF successfully created! Size: {os.path.getsize(pdf_path)} bytes")
else:
    print("PDF not found!")
