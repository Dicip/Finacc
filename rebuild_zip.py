import zipfile, os

# 1. Regenerate style.css with WP header
with open('src/style.css', 'r', encoding='utf-8') as f:
    css = f.read()

header = '/*\nTheme Name: FinAcc Consulting\nTheme URI: https://finacc.cl\nAuthor: FinAcc Consulting\nAuthor URI: https://finacc.cl\nDescription: Tema WordPress oficial para FinAcc Consulting.\nVersion: 1.0.3\nLicense: GNU General Public License v2 or later\nText Domain: finacc\n*/\n\n'

with open('finacc-theme/style.css', 'w', encoding='utf-8') as f:
    f.write(header + css)

# 2. Rebuild ZIP
zip_path = r'e:\Users\diego\Desktop\finacc-theme.zip'
if os.path.exists(zip_path):
    os.remove(zip_path)

with zipfile.ZipFile(zip_path, 'w', zipfile.ZIP_DEFLATED) as z:
    for root, dirs, files in os.walk('finacc-theme'):
        for file in files:
            fp = os.path.join(root, file)
            arc = os.path.relpath(fp, os.path.dirname('finacc-theme')).replace(os.sep, '/')
            z.write(fp, arc)

print('ZIP rebuilt at:', zip_path)
