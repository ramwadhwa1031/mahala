import shutil
import os

src = r'c:\xampp\htdocs\www\Food Court\image'
dst = r'c:\xampp\htdocs\www\Food Court\assets\images\brands'

mapping = {
    'gelatovinto_logo_250x@2x.avif': 'gelato-vinto-logo.avif',
    'moti-logo-resized.png': 'moti-mahal-logo.png',
    'old-delhi.png': 'old-delhi-logo.png',
    'saanwara.jpg': 'saanwara-logo.jpg',
    'chicago-pizza.png': 'chicago-pizza-logo.png',
    'fat-tiger.png': 'fat-tiger-logo.png',
    'dimsum-box.png': 'dimsum-box-logo.png',
    'adhira_appa.avif': 'adhira-appa-logo.avif',
    'tandori-hut.jpg': 'tandoori-hut-logo.jpg',
    'city_vada_pav.jpg': 'city-veda-logo.jpg',
    'sub91.png': 'sub-91-logo.png',
    'juice-guys.png': 'juice-guys-logo.png',
    'indokulfi.jpg': 'indo-kulfi-logo.jpg',
    'the belgian_Waffle.webp': 'belgian-waffle-logo.webp',
}

print("Files in source folder:")
for f in os.listdir(src):
    print(f"  {f}")

print("\nCopying logos...")
for old_name, new_name in mapping.items():
    s = os.path.join(src, old_name)
    d = os.path.join(dst, new_name)
    if os.path.exists(s):
        shutil.copy2(s, d)
        print(f"  OK: {old_name} -> {new_name}")
    else:
        print(f"  MISSING: {old_name}")

print("\nDone!")
