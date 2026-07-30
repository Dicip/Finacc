import os, re

with open('index.html', 'r', encoding='utf-8') as f:
    html = f.read()

with open('finacc-theme/header.php', 'r', encoding='utf-8') as f:
    header_php = f.read()

with open('finacc-theme/front-page.php', 'r', encoding='utf-8') as f:
    front_php = f.read()

with open('finacc-theme/footer.php', 'r', encoding='utf-8') as f:
    footer_php = f.read()

# Collect all src references from index.html
html_srcs = re.findall(r'src=["\']([^"\']+)["\']', html)
print("=== HTML Sources ===")
for s in html_srcs:
    print("  ", s)

print("\n=== Checking PHP Replacements ===")
# Check header_video.mp4
print("header_video in front-page.php:", "assets/video/header_video.mp4" in front_php)
# Check Puerto-1.mp4
print("Puerto-1 in footer.php:", "assets/video/Puerto-1.mp4" in footer_php)

# Check all images in front-page.php
imgs_in_html = re.findall(r'images/([A-Za-z0-9_-]+\.(?:png|jpg|jpeg|svg|webp))', html)
for img in set(imgs_in_html):
    in_front = img in front_php
    in_header = img in header_php
    in_footer = img in footer_php
    exists = os.path.exists(os.path.join('finacc-theme', 'assets', 'images', img))
    print(f"Image '{img}': exists_in_assets={exists}, found_in_php={in_front or in_header or in_footer}")

print("\n=== Verification Completed ===")
