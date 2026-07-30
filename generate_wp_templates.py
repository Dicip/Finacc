import re

with open('index.html', 'r', encoding='utf-8') as f:
    html = f.read()

# Extract <main>...</main>
main_match = re.search(r'(<main.*?</main>)', html, re.DOTALL)
main_content = main_match.group(1) if main_match else ''

# Extract <footer...>...</footer>
footer_match = re.search(r'(<footer.*?</footer>)', html, re.DOTALL)
footer_content = footer_match.group(1) if footer_match else ''

# Extract scroll-to-top button
scroll_match = re.search(r'(<button id="scroll-to-top".*?</button>)', html, re.DOTALL)
scroll_content = scroll_match.group(1) if scroll_match else ''

# PHP template directory URI
TPL = "<?php echo esc_url(get_template_directory_uri()); ?>"

# Replace asset paths in main content
main_wp = main_content
main_wp = main_wp.replace('src="/header_video.mp4"', f'src="{TPL}/assets/video/header_video.mp4"')
main_wp = main_wp.replace('src="/images/', f'src="{TPL}/assets/images/')

# Replace asset paths in footer
footer_wp = footer_content
footer_wp = footer_wp.replace('src="/Puerto-1.mp4"', f'src="{TPL}/assets/video/Puerto-1.mp4"')
footer_wp = footer_wp.replace('src="/images/', f'src="{TPL}/assets/images/')
footer_wp = footer_wp.replace('&copy; 2026 FinAcc Consulting', '&copy; <?php echo date("Y"); ?> <?php bloginfo("name"); ?>')

# Write front-page.php
front_page = '<?php\n'
front_page += '/**\n'
front_page += ' * Template Name: Front Page Landing\n'
front_page += ' * @package FinAcc_Theme\n'
front_page += ' */\n'
front_page += 'get_header();\n'
front_page += '?>\n\n'
front_page += main_wp + '\n\n'
front_page += '<?php get_footer(); ?>\n'

with open('finacc-theme/front-page.php', 'w', encoding='utf-8') as f:
    f.write(front_page)

# Write footer.php
footer_php = footer_wp + '\n\n'
footer_php += '    <!-- Floating Scroll to Top -->\n'
footer_php += '    ' + scroll_content + '\n\n'
footer_php += '    <?php wp_footer(); ?>\n'
footer_php += '</body>\n'
footer_php += '</html>\n'

with open('finacc-theme/footer.php', 'w', encoding='utf-8') as f:
    f.write(footer_php)

print(f'front-page.php: {front_page.count(chr(10))} lines')
print(f'footer.php: {footer_php.count(chr(10))} lines')
print('Done!')
