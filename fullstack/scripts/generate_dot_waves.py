import math
import os

width = 1440
height = 460

def generate_svg(is_dark=False):
    rows = 48
    cols = 96
    
    dots = []
    
    # Mathematical height calculation resembling the reference hills
    def get_elevation(u, v):
        # u is [0, 1] across width, v is [0, 1] from back to front
        # 1. Left hill (peaking at u=0.14)
        h_left = 68.0 * math.exp(-((u - 0.14)**2 / 0.010 + (v - 0.35)**2 / 0.09))
        
        # 2. Left valley (dip at u=0.24)
        h_dip1 = -25.0 * math.exp(-((u - 0.24)**2 / 0.008))
        
        # 3. Center-left prominent crest (peaking at u=0.36)
        h_mid = 92.0 * math.exp(-((u - 0.36)**2 / 0.016 + (v - 0.38)**2 / 0.08))
        
        # 4. Center valley (dip at u=0.50)
        h_dip2 = -32.0 * math.exp(-((u - 0.50)**2 / 0.012))
        
        # 5. Right wide crest (peaking at u=0.69)
        h_right = 84.0 * math.exp(-((u - 0.69)**2 / 0.020 + (v - 0.42)**2 / 0.09))
        
        # 6. Far right crest (peaking at u=0.91)
        h_far = 52.0 * math.exp(-((u - 0.91)**2 / 0.014 + (v - 0.55)**2 / 0.10))
        
        # Gentle underlying carrier wave for organic flow
        wave1 = math.sin(u * math.pi * 3.4 - 0.4) * 38.0
        wave2 = math.cos(u * math.pi * 5.2 + 0.8) * 18.0
        wave3 = math.sin((u * 4.2 + v * 3.0) * math.pi) * 14.0
        
        # Combine
        total = (h_left + h_dip1 + h_mid + h_dip2 + h_right + h_far + wave1 + wave2 + wave3)
        
        # Horizontal edge attenuation
        edge_envelope = math.sin(u * math.pi) ** 0.55
        return total * edge_envelope

    for r in range(rows):
        # v is 0 (back) to 1 (front)
        v = r / (rows - 1)
        persp = 0.40 + 0.60 * v
        y_base = 140 + v * 260
        
        for c in range(cols):
            u = c / (cols - 1)
            h = get_elevation(u, v)
            
            # Perspective projection with gentle curve
            x_proj = (width / 2) + (u - 0.5) * (width * 1.16) * persp
            y_proj = y_base - h * persp
            
            # Dot radius: back 0.75px to front 2.7px
            base_r = 0.75 + 1.95 * (v ** 1.35)
            # Peaks get slightly accented dots
            r_val = round(base_r * (1.0 + max(0.0, h) / 160.0), 2)
            
            # Opacity fades
            edge_fade = math.sin(u * math.pi) ** 0.85
            # Bottom fade (dots close to viewer fade away gently)
            bottom_fade = 1.0 - max(0.0, (v - 0.65) / 0.35) * 0.82
            # Top horizon fade
            top_fade = min(1.0, 0.2 + v * 2.2)
            alpha = round(edge_fade * bottom_fade * top_fade, 3)
            
            if alpha < 0.035 or x_proj < -30 or x_proj > width + 30 or y_proj > height:
                continue
                
            dots.append((v, y_proj, x_proj, r_val, alpha, h))
            
    # Sort from back to front
    dots.sort(key=lambda d: (d[0], d[1]))
    
    # SVG construction
    svg_lines = [
        f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {width} {height}" fill="none" class="w-full h-auto select-none pointer-events-none">'
    ]
    
    # Color palette
    if is_dark:
        # High contrast electric blue on navy
        primary_color = "#3B82F6"
        accent_color = "#60A5FA"
        light_color = "#93C5FD"
    else:
        # Reference royal blue on crisp white
        primary_color = "#1D4ED8"
        accent_color = "#2563EB"
        light_color = "#60A5FA"
        
    for v, y, x, r_val, alpha, h in dots:
        # Choose color tone based on depth and elevation
        if h > 40:
            color = accent_color if not is_dark else "#60A5FA"
            cur_alpha = min(0.95, alpha * 1.1)
        elif v > 0.6:
            color = primary_color if not is_dark else "#3B82F6"
            cur_alpha = alpha
        else:
            color = light_color if not is_dark else "#93C5FD"
            cur_alpha = round(alpha * 0.85, 3)
            
        svg_lines.append(f'  <circle cx="{x:.1f}" cy="{y:.1f}" r="{r_val}" fill="{color}" fill-opacity="{cur_alpha}"/>')
        
    svg_lines.append('</svg>')
    return '\n'.join(svg_lines)

out_dir = os.path.join(os.path.dirname(__file__), '../public/images/landing')
os.makedirs(out_dir, exist_ok=True)

with open(os.path.join(out_dir, 'hero-dot-waves.svg'), 'w', encoding='utf-8') as f:
    f.write(generate_svg(is_dark=False))
print("Created hero-dot-waves.svg")

with open(os.path.join(out_dir, 'hero-dot-waves-dark.svg'), 'w', encoding='utf-8') as f:
    f.write(generate_svg(is_dark=True))
print("Created hero-dot-waves-dark.svg")
