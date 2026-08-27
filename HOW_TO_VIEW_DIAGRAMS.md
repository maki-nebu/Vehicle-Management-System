# How to View & Run the Diagrams

## 📊 Diagrams Created

You have **3 diagram files**:

1. **persistence_diagram.svg** - SVG format (direct view)
2. **subsystem_decomposition_diagram.md** - Mermaid format
3. **persistence_actors_subsystem_diagram.md** - Mermaid format

---

## ✅ Option 1: View SVG Directly (Easiest)

### File: `persistence_diagram.svg`

**Steps:**
1. Open file explorer
2. Find `persistence_diagram.svg`
3. Double-click to open in browser
4. View the diagram directly

**Supported Browsers:**
- Chrome ✓
- Firefox ✓
- Safari ✓
- Edge ✓

**Advantages:**
- No installation needed
- Works offline
- Instant viewing

---

## ✅ Option 2: Mermaid Live Editor (Online)

### Files: `subsystem_decomposition_diagram.md` or `persistence_actors_subsystem_diagram.md`

**Steps:**

1. Go to: **https://mermaid.live**

2. Copy the mermaid code from the markdown file:
   ```
   ```mermaid
   graph TB
   ... (all the code)
   ```
   ```

3. Paste into Mermaid Live Editor

4. View the diagram instantly

5. Export as PNG/SVG:
   - Click "Download" button
   - Choose format (PNG, SVG, PDF)

**Advantages:**
- No installation
- Real-time rendering
- Easy export
- Share diagrams

---

## ✅ Option 3: VS Code Extensions (Local)

### For Mermaid Diagrams

**Step 1: Install Extension**
```
1. Open VS Code
2. Go to Extensions (Ctrl+Shift+X)
3. Search: "Mermaid Preview"
4. Install "Mermaid Preview" by Mermaid
```

**Step 2: View Diagram**
```
1. Open subsystem_decomposition_diagram.md
2. Right-click on file
3. Select "Open Preview"
4. View diagram in side panel
```

**Step 3: Export**
```
1. In preview panel
2. Right-click
3. Select "Export as PNG/SVG"
```

**Advantages:**
- Works offline
- No browser needed
- Integrated in IDE

---

## ✅ Option 4: GitHub (If Using Git)

### For Mermaid Diagrams

**Steps:**

1. Commit files to GitHub:
   ```bash
   git add subsystem_decomposition_diagram.md
   git commit -m "Add subsystem decomposition diagram"
   git push
   ```

2. View on GitHub:
   - Go to your repository
   - Click on `subsystem_decomposition_diagram.md`
   - Mermaid renders automatically

**Advantages:**
- Automatic rendering
- Share with team
- Version control

---

## ✅ Option 5: PlantUML Online (For .puml files)

### File: `persistence_subsystem_diagram.puml`

**Steps:**

1. Go to: **https://www.plantuml.com/plantuml/uml/**

2. Copy the PlantUML code from `.puml` file

3. Paste into the editor

4. View diagram

5. Export as PNG/SVG

**Advantages:**
- Professional diagrams
- Detailed rendering
- Multiple export formats

---

## ✅ Option 6: Docker (Advanced)

### Run PlantUML Server Locally

**Steps:**

1. Install Docker

2. Run PlantUML server:
   ```bash
   docker run -d -p 8080:8080 plantuml/plantuml-server:latest
   ```

3. Open browser: `http://localhost:8080`

4. Upload `.puml` file or paste code

5. View and export

---

## ✅ Option 7: Command Line Tools

### For Mermaid Diagrams

**Install Mermaid CLI:**
```bash
npm install -g @mermaid-js/mermaid-cli
```

**Generate PNG:**
```bash
mmdc -i subsystem_decomposition_diagram.md -o subsystem_diagram.png
```

**Generate SVG:**
```bash
mmdc -i subsystem_decomposition_diagram.md -o subsystem_diagram.svg
```

**Advantages:**
- Batch processing
- Automation
- CI/CD integration

---

## ✅ Option 8: Draw.io (Free Online)

### For SVG/Diagram Import

**Steps:**

1. Go to: **https://draw.io**

2. Click "File" → "Open"

3. Upload `persistence_diagram.svg`

4. Edit and customize

5. Export in any format

**Advantages:**
- Full editing capability
- Multiple export formats
- Collaboration features

---

## 🎯 Quick Start Guide

### **Fastest Way (2 minutes):**
```
1. Open persistence_diagram.svg in browser
   OR
2. Go to https://mermaid.live
3. Paste code from subsystem_decomposition_diagram.md
4. View instantly
```

### **Best for Development:**
```
1. Install VS Code extension "Mermaid Preview"
2. Open subsystem_decomposition_diagram.md
3. Right-click → "Open Preview"
4. View in side panel
```

### **Best for Sharing:**
```
1. Push to GitHub
2. Mermaid renders automatically
3. Share repository link
```

### **Best for Printing:**
```
1. Go to https://mermaid.live
2. Paste code
3. Click "Download"
4. Choose PNG/SVG
5. Print or save
```

---

## 📋 Comparison Table

| Method | Setup Time | Offline | Export | Share | Edit |
|--------|-----------|---------|--------|-------|------|
| SVG Browser | 0 min | ✓ | ✓ | ✓ | ✗ |
| Mermaid Live | 0 min | ✗ | ✓ | ✓ | ✓ |
| VS Code | 5 min | ✓ | ✓ | ✗ | ✓ |
| GitHub | 5 min | ✗ | ✓ | ✓ | ✓ |
| PlantUML | 0 min | ✗ | ✓ | ✓ | ✓ |
| Docker | 10 min | ✓ | ✓ | ✓ | ✓ |
| CLI | 5 min | ✓ | ✓ | ✗ | ✗ |
| Draw.io | 0 min | ✗ | ✓ | ✓ | ✓ |

---

## 🔧 Troubleshooting

### **SVG not opening in browser**
- Try right-click → "Open with" → Choose browser
- Or drag file into browser window

### **Mermaid code not rendering**
- Check syntax (proper indentation)
- Ensure code is inside ```mermaid``` blocks
- Try simpler diagram first

### **VS Code extension not working**
- Reload VS Code (Ctrl+Shift+P → "Reload Window")
- Check extension is enabled
- Try different extension: "Markdown Preview Mermaid Support"

### **Export quality too low**
- Use SVG format (scalable)
- Increase zoom before exporting
- Try different tool (PlantUML for better quality)

---

## 📥 Recommended Setup

### **For Individual Use:**
```
1. Use persistence_diagram.svg (instant view)
2. Use Mermaid Live for editing
3. Export PNG when needed
```

### **For Team Collaboration:**
```
1. Push to GitHub
2. Share repository link
3. Team views diagrams automatically
4. Use GitHub Issues for discussions
```

### **For Documentation:**
```
1. Export diagrams as PNG/SVG
2. Include in README.md
3. Add descriptions below each diagram
4. Commit to repository
```

### **For Presentations:**
```
1. Export as PNG (high resolution)
2. Insert into PowerPoint/Google Slides
3. Add speaker notes
4. Present to stakeholders
```

---

## 📝 File Locations

All diagram files are in the **project root**:

```
project-root/
├── persistence_diagram.svg                    ← SVG (view directly)
├── subsystem_decomposition_diagram.md         ← Mermaid (use Mermaid Live)
├── persistence_actors_subsystem_diagram.md    ← Mermaid (use Mermaid Live)
├── persistence_subsystem_diagram.puml         ← PlantUML (use PlantUML Online)
├── PERSISTENCE_GUIDE.md                       ← Documentation
├── ACTORS_ANALYSIS.md                         ← Actor details
└── HOW_TO_VIEW_DIAGRAMS.md                    ← This file
```

---

## 🚀 Next Steps

1. **View the SVG diagram:**
   - Open `persistence_diagram.svg` in browser

2. **View the Mermaid diagrams:**
   - Go to https://mermaid.live
   - Paste code from `.md` files

3. **Read the documentation:**
   - Open `PERSISTENCE_GUIDE.md`
   - Open `ACTORS_ANALYSIS.md`

4. **Share with team:**
   - Push to GitHub
   - Share links

5. **Export for presentations:**
   - Download PNG/SVG from Mermaid Live
   - Use in presentations

---

## 💡 Tips

- **Mermaid Live** is best for quick viewing and sharing
- **SVG** is best for offline viewing
- **GitHub** is best for team collaboration
- **VS Code** is best for development workflow
- **PlantUML** is best for professional diagrams

---

## Support

If you have issues:
1. Check the troubleshooting section above
2. Try a different viewing method
3. Verify file format is correct
4. Check internet connection (for online tools)

Enjoy your diagrams! 🎉
