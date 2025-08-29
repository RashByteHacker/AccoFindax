<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hair Product Labels</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
        
        body {
            margin: 0;
            padding: 20px;
            font-family: 'Inter', Arial, sans-serif;
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        
        .design-container {
            width: 96mm;
            height: 58mm;
            background: white;
            display: flex;
            justify-content: space-between;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border-radius: 4px;
            overflow: hidden;
        }
        
        .label {
            width: calc(50% - 11mm);
            height: 100%;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            padding: 8mm 6mm;
            box-sizing: border-box;
        }
        
        .label-jono {
            background: linear-gradient(135deg, #c8ff00 0%, #b8f000 50%, #a8e000 100%);
            color: #333;
        }
        
        .label-mod {
            background: linear-gradient(135deg, #1a1a1a 0%, #000000 50%, #0a0a0a 100%);
            color: white;
        }
        
        .brand-name {
            font-size: 7mm;
            font-weight: 900;
            letter-spacing: -0.5mm;
            margin-bottom: 1mm;
            text-align: center;
            line-height: 0.9;
        }
        
        .brand-tagline {
            font-size: 2.2mm;
            font-weight: 400;
            letter-spacing: 1.5px;
            margin-bottom: 3mm;
            text-transform: uppercase;
        }
        
        .product-name {
            font-size: 6.5mm;
            font-weight: 800;
            text-align: center;
            line-height: 0.85;
            margin-bottom: 4mm;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
            letter-spacing: -0.3mm;
        }
        
        .product-name-jono {
            background: linear-gradient(45deg, #ff1493, #ff69b4, #ff1493);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(2px 2px 4px rgba(255,20,147,0.3));
        }
        
        .product-name-mod {
            color: white;
            text-shadow: 2px 2px 8px rgba(255,255,255,0.1);
        }
        
        .product-size {
            font-size: 4mm;
            font-weight: 700;
            margin-top: auto;
        }
        
        .product-size-jono {
            color: #ff1493;
        }
        
        .product-size-mod {
            color: #ccc;
        }
        
        .gap {
            width: 22mm;
            background: transparent;
        }
        
        .download-controls {
            position: fixed;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
            z-index: 1000;
        }
        
        .btn {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #0056b3;
        }
        
        .preview-note {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0,0,0,0.8);
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 12px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="download-controls">
        <button class="btn" onclick="downloadSVG()">Download SVG</button>
        <button class="btn" onclick="downloadPDF()">Download PDF</button>
        <button class="btn" onclick="printDesign()">Print</button>
    </div>
    
    <div class="design-container" id="design">
        <!-- Jono Essentials Label -->
        <div class="label label-jono">
            <div class="brand-section">
                <div class="brand-name">jono.</div>
                <div class="brand-tagline">Essentials</div>
            </div>
            
            <div class="product-name product-name-jono">
                HAIR<br>
                SLEEK<br>
                STICK
            </div>
            
            <div class="product-size product-size-jono">15G</div>
        </div>
        
        <!-- Gap between labels -->
        <div class="gap"></div>
        
        <!-- Mod Extensions Label -->
        <div class="label label-mod">
            <div class="brand-section">
                <div class="brand-name">MÖD EXTENSIONS</div>
            </div>
            
            <div style="border: 2px solid white; padding: 3mm 2mm; margin: 3mm 0;">
                <div class="product-name product-name-mod" style="font-size: 5mm; margin: 0;">
                    SLEEK<br>
                    STICK
                </div>
            </div>
            
            <div style="text-align: center; margin-top: auto;">
                <div style="font-size: 2.5mm; margin-bottom: 2mm; font-weight: 600;">POMADE STICK</div>
                <div class="product-size product-size-mod">15G</div>
            </div>
        </div>
    </div>
    
    <div class="preview-note">
        Design Preview: 96mm × 58mm with 22mm gap between labels<br>
        Actual size will be maintained in downloaded files
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
        function downloadSVG() {
            const designElement = document.getElementById('design');
            const svgData = `
                <svg width="96mm" height="58mm" viewBox="0 0 362.83 219.21" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="jonoGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#c8ff00"/>
                            <stop offset="50%" style="stop-color:#b8f000"/>
                            <stop offset="100%" style="stop-color:#a8e000"/>
                        </linearGradient>
                        <linearGradient id="modGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#1a1a1a"/>
                            <stop offset="50%" style="stop-color:#000000"/>
                            <stop offset="100%" style="stop-color:#0a0a0a"/>
                        </linearGradient>
                        <linearGradient id="pinkGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#ff1493"/>
                            <stop offset="50%" style="stop-color:#ff69b4"/>
                            <stop offset="100%" style="stop-color:#ff1493"/>
                        </linearGradient>
                    </defs>
                    
                    <!-- Jono Label -->
                    <rect x="0" y="0" width="137.83" height="219.21" fill="url(#jonoGrad)" rx="3"/>
                    <text x="68.9" y="40" text-anchor="middle" font-family="Arial, sans-serif" font-size="26" font-weight="900" fill="#333">jono.</text>
                    <text x="68.9" y="55" text-anchor="middle" font-family="Arial, sans-serif" font-size="8" font-weight="400" fill="#333" letter-spacing="1.5px">ESSENTIALS</text>
                    <text x="68.9" y="90" text-anchor="middle" font-family="Arial, sans-serif" font-size="24" font-weight="800" fill="url(#pinkGrad)">HAIR</text>
                    <text x="68.9" y="115" text-anchor="middle" font-family="Arial, sans-serif" font-size="24" font-weight="800" fill="url(#pinkGrad)">SLEEK</text>
                    <text x="68.9" y="140" text-anchor="middle" font-family="Arial, sans-serif" font-size="24" font-weight="800" fill="url(#pinkGrad)">STICK</text>
                    <text x="68.9" y="190" text-anchor="middle" font-family="Arial, sans-serif" font-size="15" font-weight="700" fill="#ff1493">15G</text>
                    
                    <!-- Mod Label -->
                    <rect x="220.47" y="0" width="142.36" height="219.21" fill="url(#modGrad)" rx="3"/>
                    <text x="291.65" y="30" text-anchor="middle" font-family="Arial, sans-serif" font-size="12" font-weight="900" fill="white">MÖD EXTENSIONS</text>
                    <rect x="235" y="50" width="113" height="60" fill="none" stroke="white" stroke-width="2"/>
                    <text x="291.65" y="80" text-anchor="middle" font-family="Arial, sans-serif" font-size="20" font-weight="800" fill="white">SLEEK</text>
                    <text x="291.65" y="100" text-anchor="middle" font-family="Arial, sans-serif" font-size="20" font-weight="800" fill="white">STICK</text>
                    <text x="291.65" y="170" text-anchor="middle" font-family="Arial, sans-serif" font-size="9" font-weight="600" fill="#ccc">POMADE STICK</text>
                    <text x="291.65" y="190" text-anchor="middle" font-family="Arial, sans-serif" font-size="15" font-weight="700" fill="#ccc">15G</text>
                </svg>
            `;
            
            const blob = new Blob([svgData], { type: 'image/svg+xml' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'hair-product-labels.svg';
            a.click();
            URL.revokeObjectURL(url);
        }
        
        function downloadPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF({
                orientation: 'landscape',
                unit: 'mm',
                format: [96, 58]
            });
            
            // Jono Label Background
            doc.setFillColor(200, 255, 0);
            doc.rect(0, 0, 37, 58, 'F');
            
            // Jono Text
            doc.setTextColor(51, 51, 51);
            doc.setFontSize(18);
            doc.setFont(undefined, 'bold');
            doc.text('jono.', 18.5, 12, { align: 'center' });
            
            doc.setFontSize(6);
            doc.setFont(undefined, 'normal');
            doc.text('ESSENTIALS', 18.5, 16, { align: 'center' });
            
            doc.setTextColor(255, 20, 147);
            doc.setFontSize(16);
            doc.setFont(undefined, 'bold');
            doc.text('HAIR\nSLEEK\nSTICK', 18.5, 28, { align: 'center' });
            
            doc.setFontSize(10);
            doc.text('15G', 18.5, 50, { align: 'center' });
            
            // Mod Label Background
            doc.setFillColor(26, 26, 26);
            doc.rect(59, 0, 37, 58, 'F');
            
            // Mod Text
            doc.setTextColor(255, 255, 255);
            doc.setFontSize(8);
            doc.setFont(undefined, 'bold');
            doc.text('MÖD EXTENSIONS', 77.5, 8, { align: 'center' });
            
            doc.setDrawColor(255, 255, 255);
            doc.setLineWidth(0.5);
            doc.rect(64, 15, 27, 18);
            
            doc.setFontSize(12);
            doc.text('SLEEK\nSTICK', 77.5, 22, { align: 'center' });
            
            doc.setTextColor(204, 204, 204);
            doc.setFontSize(6);
            doc.text('POMADE STICK', 77.5, 42, { align: 'center' });
            
            doc.setFontSize(8);
            doc.text('15G', 77.5, 50, { align: 'center' });
            
            doc.save('hair-product-labels-96x58mm.pdf');
        }
        
        function printDesign() {
            window.print();
        }
    </script>
</body>
</html>