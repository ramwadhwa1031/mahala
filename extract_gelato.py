import fitz
import os
import json

pdf_path = "GELATO VINTO - Company Profile.pdf"
img_dir = "assets/images/brands/gelato"

os.makedirs(img_dir, exist_ok=True)

try:
    doc = fitz.open(pdf_path)
    text_content = ""
    image_list = []

    for page_num in range(len(doc)):
        page = doc[page_num]
        text_content += page.get_text() + "\n\n"
        
        for img_index, img in enumerate(page.get_images(full=True)):
            xref = img[0]
            base_image = doc.extract_image(xref)
            image_bytes = base_image["image"]
            ext = base_image["ext"]
            img_filename = f"gelato_{page_num}_{img_index}.{ext}"
            img_path = os.path.join(img_dir, img_filename)
            
            with open(img_path, "wb") as f:
                f.write(image_bytes)
            image_list.append(img_filename)
            
    with open("gelato_data.json", "w", encoding="utf-8") as out:
        json.dump({"text": text_content, "images": image_list}, out, indent=4)
except Exception as e:
    with open("gelato_data.json", "w", encoding="utf-8") as out:
        json.dump({"error": str(e)}, out, indent=4)
