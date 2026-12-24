import json
import urllib.request
import urllib.error
import urllib.parse
import os
import re

brands = [
    {"name": "Moti Mahal", "slug": "moti-mahal", "q": "moti mahal restaurant india domain"},
    {"name": "Old Delhi", "slug": "old-delhi", "q": "old delhi foods restaurant domain"},
    {"name": "Saanwara", "slug": "saanwara", "q": "saanwara restaurant food domain"},
    {"name": "Chicago Pizza", "slug": "chicago-pizza", "q": "chicago pizza india domain"},
    {"name": "Fat Tiger", "slug": "fat-tiger", "q": "fat tiger india domain"},
    {"name": "Dimsum Box", "slug": "dimsum-box", "q": "dimsum box restaurant domain"},
    {"name": "Advik Kerala Express", "slug": "advik-kerala-express", "q": "advik kerala express domain"},
    {"name": "Adhira Appa", "slug": "adhira-appa", "q": "adhira appa domain"},
    {"name": "Tandoori Hut", "slug": "tandoori-hut", "q": "tandoori hut restaurant india domain"},
    {"name": "City Veda Pav & Chai", "slug": "city-veda", "q": "city veda pav chai domain"},
    {"name": "Sub 91 India", "slug": "sub-91-india", "q": "sub 91 india restaurant domain"},
    {"name": "Juice Guys", "slug": "juice-guys", "q": "juice guys domain"},
    {"name": "Indo Kulfi", "slug": "indo-kulfi", "q": "indo kulfi domain"},
    {"name": "The Belgian Xpress Waffle", "slug": "belgian-xpress-waffle", "q": "the belgian waffle co india domain"}
]

out_dir = os.path.join("assets", "images", "brands")
os.makedirs(out_dir, exist_ok=True)

def search_domain(query):
    url = "https://html.duckduckgo.com/html/?q=" + urllib.parse.quote(query)
    req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'})
    try:
        html = urllib.request.urlopen(req).read().decode('utf-8')
        links = re.findall(r'href="(https?://(?!duckduckgo|instagram|facebook|twitter|linkedin|zomato|swiggy|dineout|justdial)[^/"]+)', html)
        if links:
            domain = links[0].split('//')[1].replace('www.', '')
            return domain
    except:
        pass
    return None

def download_logo(domain, dest):
    url = f"https://logo.clearbit.com/{domain}"
    req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
    try:
        with urllib.request.urlopen(req) as resp, open(dest, 'wb') as f:
            f.write(resp.read())
            return True
    except urllib.error.URLError as e:
        return False

for b in brands:
    dest = os.path.join(out_dir, f"{b['slug']}-logo.png")
    if os.path.exists(dest):
        continue
    print(f"Searching domain for {b['name']}...")
    domain = search_domain(b['q'])
    if domain:
        print(f"Found domain: {domain}, downloading logo...")
        if download_logo(domain, dest):
            print(f"SUCCESS: {b['name']}")
        else:
            print(f"FAILED (Clearbit missed): {b['name']} ({domain})")
    else:
        print(f"FAILED (No domain found): {b['name']}")
