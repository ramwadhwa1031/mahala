import xml.etree.ElementTree as ET
import sys
import re

def extract_text(filename):
    try:
        tree = ET.parse(filename)
        root = tree.getroot()
        text = ""
        # The word standard namespace
        ns = {'w': 'http://schemas.openxmlformats.org/wordprocessingml/2006/main'}
        for node in root.findall('.//w:p', ns):
            paragraph_text = ""
            for t in node.findall('.//w:t', ns):
                if t.text:
                    paragraph_text += t.text
            if paragraph_text.strip() != "":
                text += paragraph_text.strip() + "\n\n"
        with open("gelato.txt", "w", encoding="utf-8") as f:
            f.write(text)
    except Exception as e:
        print("Error:", e)

extract_text('gelato_docx_extracted/word/document.xml')
