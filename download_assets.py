import urllib.request
import os

images = [
    "port_containers.png",
    "finance_laptop.png",
    "advisors_office.png",
    "service_contabilidad.png",
    "service_finanzas.png",
    "service_auditorias.png",
    "service_laboral.png",
    "logo.png"
]

base_url = "https://finacc.cl/wp/wp-content/themes/finacc-advisory-theme/assets/images/"

os.makedirs("public/images", exist_ok=True)

for img in images:
    url = base_url + img
    dest = os.path.join("public/images", img)
    print(f"Downloading {url} to {dest}...")
    try:
        urllib.request.urlretrieve(url, dest)
        print("Success")
    except Exception as e:
        print(f"Failed to download {img}: {e}")
