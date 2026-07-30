import zipfile
import os

theme_dir = 'finacc-theme'
zip_name = r'e:\Users\diego\Desktop\finacc-theme.zip'

if os.path.exists(zip_name):
    os.remove(zip_name)

with zipfile.ZipFile(zip_name, 'w', zipfile.ZIP_DEFLATED) as zipf:
    for root, dirs, files in os.walk(theme_dir):
        for file in files:
            file_path = os.path.join(root, file)
            # Ensure the archive path is relative to the parent of theme_dir (so the folder finacc-theme/ is in the root of the zip)
            archive_name = os.path.relpath(file_path, os.path.dirname(theme_dir))
            archive_name = archive_name.replace(os.path.sep, '/')
            print(f"Adding {file_path} as {archive_name}")
            zipf.write(file_path, archive_name)

print("ZIP successfully created at:", zip_name)
