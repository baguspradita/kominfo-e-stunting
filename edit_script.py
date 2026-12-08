import os

# --- Edit landing.css ---
css_path = r"C:\xampp\htdocs\magang3\basefw-stunting\public\css\landing.css"
with open(css_path, "r", encoding="utf-8") as f:
    css = f.read()

# 1. Spacing tokens
css = css.replace(
    "--sleman-btn-transition: transform 0.15s ease, background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, color 0.2s ease;\n}",
    "--sleman-btn-transition: transform 0.15s ease, background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, color 0.2s ease;\n  --space-card-padding: 1.5rem;\n  --space-card-padding-sm: 1.25rem;\n}"
)

# 2. Fix fw-extrabold
css = css.replace(
    ".fw-extrabold {\n  font-weight: 700 !important;\n}",
    ".fw-extrabold {\n  font-weight: 800 !important;\n}"
)

# 3. Fix sleman-section-title
css = css.replace(
    ".sleman-section-title {\n  color: var(--sleman-navy);\n  font-weight: 800;\n  font-size: 2rem;\n  letter-spacing: -0.01em;\n  margin-bottom: 0.35rem;\n  text-transform: uppercase;\n}",
    ".sleman-section-title {\n  color: var(--sleman-navy);\n  font-weight: 800;\n  font-size: 2rem;\n  letter-spacing: 0.06em;\n  margin-bottom: 0.35rem;\n  text-transform: uppercase;\n  text-wrap: balance;\n}"
)

# 4. Add text-wrap: balance to headings
css = css.replace(
    ".hpk-main-title {\n  color: var(--sleman-navy);\n  font-weight: 700;\n  font-size: 1.75rem;\n}",
    ".hpk-main-title {\n  color: var(--sleman-navy);\n  font-weight: 700;\n  font-size: 1.875rem;\n  text-wrap: balance;\n}"
)
css = css.replace(
    ".inovasi-flagship-title {\n  color: var(--sleman-navy);\n  font-weight: 700;\n  font-size: 1.95rem;\n  letter-spacing: -0.01em;\n}",
    ".inovasi-flagship-title {\n  color: var(--sleman-navy);\n  font-weight: 700;\n  font-size: 1.875rem;\n  letter-spacing: -0.01em;\n  text-wrap: balance;\n}"
)
css = css.replace(
    ".cta-banner-title {\n  font-size: 2rem;\n  font-weight: 800;\n  line-height: 1.25;\n  letter-spacing: -0.02em;\n}",
    ".cta-banner-title {\n  font-size: 2rem;\n  font-weight: 800;\n  line-height: 1.25;\n  letter-spacing: -0.02em;\n  text-wrap: balance;\n}"
)
css = css.replace(
    ".hero-title {\n  font-size: 2.75rem;\n  font-weight: 800;\n  line-height: 1.22;\n  letter-spacing: -0.02em;\n  margin-bottom: 1.1rem;\n}",
    ".hero-title {\n  font-size: 2.75rem;\n  font-weight: 800;\n  line-height: 1.22;\n  letter-spacing: -0.02em;\n  margin-bottom: 1.1rem;\n  text-wrap: balance;\n}"
)

# 5. Fix hero height
css = css.replace(
    "#heroCarousel .carousel-item {\n  height: 520px;\n  min-height: 480px;\n  background-size: cover;\n  background-position: center center;\n  position: relative;\n}",
    "#heroCarousel .carousel-item {\n  height: clamp(420px, 55vh, 600px);\n  background-size: cover;\n  background-position: center center;\n  position: relative;\n}"
)

# 6. Fix ornament .dot
css = css.replace(
    ".sleman-title-ornament .dot {\n  display: inline-block;\n  width: 7px;\n  height: 7px;\n  background: var(--sleman-orange);\n  border-radius: 1.5px;\n  transform: rotate(45deg);\n}",
    ".sleman-title-ornament .dot {\n  display: inline-flex;\n  align-items: center;\n  justify-content: center;\n  width: auto;\n  height: auto;\n  background: none;\n  border-radius: 0;\n  transform: none;\n  font-size: 1rem;\n  color: var(--sleman-orange);\n  line-height: 1;\n}"
)

# 7. Fix font-size magic numbers
css = css.replace(
    ".definisi-quote {\n  font-size: 1.025rem;",
    ".definisi-quote {\n  font-size: 1rem;"
)
css = css.replace(
    ".section-subtitle {\n  color: var(--sleman-text-muted);\n  font-size: 1.025rem;",
    ".section-subtitle {\n  color: var(--sleman-text-muted);\n  font-size: 1rem;"
)
css = css.replace(
    ".berita-card-title {\n  color: var(--sleman-navy);\n  font-weight: 700;\n  font-size: 1.05rem;",
    ".berita-card-title {\n  color: var(--sleman-navy);\n  font-weight: 700;\n  font-size: 1rem;"
)
css = css.replace(
    ".hpk-list {\n  padding-left: 1.15rem;\n  font-size: 0.885rem;",
    ".hpk-list {\n  padding-left: 1.15rem;\n  font-size: 0.875rem;"
)

# 8. Padding card body
css = css.replace(
    ".hpk-card-body {\n  padding: 1.4rem;\n}",
    ".hpk-card-body {\n  padding: var(--space-card-padding);\n}"
)
css = css.replace(
    ".inovasi-card-modern {\n  background: #ffffff;\n  border: 1px solid var(--sleman-border);\n  border-radius: var(--sleman-radius-card);\n  padding: 1.45rem;\n  display: flex;\n  flex-direction: column;\n  box-shadow: var(--sleman-shadow-sm);\n  transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;\n}",
    ".inovasi-card-modern {\n  background: #ffffff;\n  border: 1px solid var(--sleman-border);\n  border-radius: var(--sleman-radius-card);\n  padding: var(--space-card-padding);\n  display: flex;\n  flex-direction: column;\n  box-shadow: var(--sleman-shadow-sm);\n  transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;\n}"
)
css = css.replace(
    ".berita-card-body {\n  padding: 1.35rem;\n  display: flex;\n  flex-direction: column;\n  flex-grow: 1;\n}",
    ".berita-card-body {\n  padding: var(--space-card-padding-sm);\n  display: flex;\n  flex-direction: column;\n  flex-grow: 1;\n}"
)
css = css.replace(
    ".regulasi-card-sleman {\n  background: #ffffff;\n  border: 1px solid var(--sleman-border) !important;\n  border-radius: var(--sleman-radius-card);\n  padding: 1.35rem;\n  display: flex;\n  flex-direction: column;\n  box-shadow: var(--sleman-shadow-sm);\n  transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;\n}",
    ".regulasi-card-sleman {\n  background: #ffffff;\n  border: 1px solid var(--sleman-border) !important;\n  border-radius: var(--sleman-radius-card);\n  padding: var(--space-card-padding-sm);\n  display: flex;\n  flex-direction: column;\n  box-shadow: var(--sleman-shadow-sm);\n  transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;\n}"
)

# 9. Fix hover card
css = css.replace(
    ".hpk-card:hover {\n  transform: translateY(-2px);\n  border-color: var(--sleman-border-strong);\n  box-shadow: var(--sleman-shadow-md);\n}",
    ".hpk-card:hover {\n  transform: none;\n  border-color: var(--sleman-navy);\n  box-shadow: var(--sleman-shadow-md);\n}"
)
css = css.replace(
    ".info-metric-card:hover {\n  transform: translateY(-2px);\n  border-color: var(--sleman-border-strong) !important;\n  box-shadow: var(--sleman-shadow-md);\n}",
    ".info-metric-card:hover {\n  transform: none;\n  border-color: var(--sleman-navy) !important;\n  box-shadow: var(--sleman-shadow-md);\n}"
)
css = css.replace(
    ".regulasi-card-sleman:hover {\n  transform: translateY(-2px);\n  border-color: var(--sleman-border-strong) !important;\n  box-shadow: var(--sleman-shadow-md);\n}",
    ".regulasi-card-sleman:hover {\n  transform: none;\n  border-color: var(--sleman-navy) !important;\n  box-shadow: var(--sleman-shadow-md);\n}"
)
css = css.replace(
    ".inovasi-card-modern:hover {\n  transform: translateY(-2px);\n  border-color: var(--sleman-border-strong);\n  box-shadow: var(--sleman-shadow-md);\n}",
    ".inovasi-card-modern:hover {\n  transform: none;\n  border-color: var(--sleman-navy);\n  box-shadow: var(--sleman-shadow-md);\n}"
)
css = css.replace(
    ".berita-card-sleman:hover {\n  transform: translateY(-2px);\n  border-color: var(--sleman-border-strong);\n  box-shadow: var(--sleman-shadow-md) !important;\n}",
    ".berita-card-sleman:hover {\n  transform: translateY(-1px);\n  border-color: var(--sleman-border-strong);\n  box-shadow: var(--sleman-shadow-md) !important;\n}"
)

# 10. Fix icon colors
css = css.replace(
    ".inovasi-round-icon {\n  width: 44px;\n  height: 44px;\n  border-radius: var(--sleman-radius-tag);\n  background: var(--sleman-gray-subtle) !important;\n  color: var(--sleman-navy) !important;\n  display: flex;\n  align-items: center;\n  justify-content: center;\n  font-size: 1.15rem;\n  flex-shrink: 0;\n  border: 1px solid var(--sleman-border);\n  transition: all 0.2s ease;\n}",
    ".inovasi-round-icon {\n  width: 44px;\n  height: 44px;\n  border-radius: var(--sleman-radius-tag);\n  background: rgba(19, 56, 99, 0.08) !important;\n  color: var(--sleman-navy) !important;\n  display: flex;\n  align-items: center;\n  justify-content: center;\n  font-size: 1.15rem;\n  flex-shrink: 0;\n  border: 1px solid rgba(19, 56, 99, 0.12);\n  transition: all 0.2s ease;\n}"
)
css = css.replace(
    ".pilar-icon {\n  width: 36px;\n  height: 36px;\n  border-radius: var(--sleman-radius-tag);\n  background: var(--sleman-gray-subtle) !important;\n  color: var(--sleman-navy) !important;\n  display: flex;\n  align-items: center;\n  justify-content: center;\n  font-size: 0.95rem;\n  flex-shrink: 0;\n  border: 1px solid var(--sleman-border);\n}",
    ".pilar-icon {\n  width: 36px;\n  height: 36px;\n  border-radius: var(--sleman-radius-tag);\n  background: rgba(234, 88, 12, 0.08) !important;\n  color: var(--sleman-orange) !important;\n  display: flex;\n  align-items: center;\n  justify-content: center;\n  font-size: 0.95rem;\n  flex-shrink: 0;\n  border: 1px solid rgba(234, 88, 12, 0.12);\n}"
)
css = css.replace(
    ".pilar-icon i {\n  color: var(--sleman-navy) !important;\n}",
    ".pilar-icon i {\n  color: var(--sleman-orange) !important;\n}"
)
css = css.replace(
    ".info-icon {\n  width: 44px;\n  height: 44px;\n  border-radius: var(--sleman-radius-tag);\n  display: flex;\n  align-items: center;\n  justify-content: center;\n  font-size: 1.2rem;\n  background: var(--sleman-gray-subtle) !important;\n  color: var(--sleman-navy) !important;\n  border: 1px solid var(--sleman-border);\n}",
    ".info-icon {\n  width: 44px;\n  height: 44px;\n  border-radius: var(--sleman-radius-tag);\n  display: flex;\n  align-items: center;\n  justify-content: center;\n  font-size: 1.2rem;\n  background: rgba(19, 56, 99, 0.08) !important;\n  color: var(--sleman-navy) !important;\n  border: 1px solid rgba(19, 56, 99, 0.12);\n}"
)

# 11. Clean regulasi card button
css = css.replace(
    ".regulasi-card-sleman .btn {\n  border-radius: var(--sleman-radius-btn) !important;\n  font-size: 0.8rem;\n  font-weight: 600;\n  border-color: var(--sleman-border) !important;\n  color: var(--sleman-navy) !important;\n  background: var(--sleman-gray-bg);\n}\n\n.regulasi-card-sleman .btn:hover {\n  background: var(--sleman-navy) !important;\n  border-color: var(--sleman-navy) !important;\n  color: #ffffff !important;\n}",
    ".regulasi-card-sleman .btn {\n  border-radius: var(--sleman-radius-btn) !important;\n  font-size: 0.8rem;\n  font-weight: 600;\n}"
)

# 12. Add Badge System Sleman
badge_css = """
/* ==========================================================================
   Badge System Sleman (Pengganti Bootstrap native colors yang bocor)
   ========================================================================== */
.badge-sleman-navy {
  background: var(--sleman-navy);
  color: #fff;
  font-weight: 700;
  font-size: 0.75rem;
  padding: 0.3rem 0.85rem;
  border-radius: var(--sleman-radius-pill);
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
}
.badge-sleman-orange {
  background: var(--sleman-orange);
  color: #fff;
  font-weight: 700;
  font-size: 0.75rem;
  padding: 0.3rem 0.85rem;
  border-radius: var(--sleman-radius-pill);
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
}
.badge-sleman-subtle {
  background: var(--sleman-gray-subtle);
  color: var(--sleman-navy);
  font-weight: 600;
  font-size: 0.75rem;
  padding: 0.3rem 0.85rem;
  border-radius: var(--sleman-radius-pill);
  border: 1px solid var(--sleman-border);
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
}
.badge-sleman-success {
  background: #dcfce7;
  color: #15803d;
  font-weight: 700;
  font-size: 0.75rem;
  padding: 0.3rem 0.85rem;
  border-radius: var(--sleman-radius-pill);
  border: 1px solid #bbf7d0;
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
}
.badge-sleman-warning {
  background: #fef3c7;
  color: #92400e;
  font-weight: 700;
  font-size: 0.75rem;
  padding: 0.3rem 0.85rem;
  border-radius: var(--sleman-radius-pill);
  border: 1px solid #fde68a;
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
}
"""

css = css.replace("/* ==========================================================================\n   Responsive Breakpoints\n   ========================================================================== */", badge_css + "\n/* ==========================================================================\n   Responsive Breakpoints\n   ========================================================================== */")

with open(css_path, "w", encoding="utf-8") as f:
    f.write(css)


# --- Edit landing.php ---
php_path = r"C:\xampp\htdocs\magang3\basefw-stunting\public\landing.php"
with open(php_path, "r", encoding="utf-8") as f:
    php = f.read()

# A. Ganti semua 4 ornament dot kosong ke berisi karakter bunga
php = php.replace('<span class="dot"></span>', '<span class="dot" aria-hidden="true">✿</span>')

# B. Ganti badge Bootstrap yang bocor (Section 2 - Profil Stunting)
php = php.replace('<span class="badge bg-primary mt-3 px-3 py-2 rounded-pill">Perpres No. 72 / 2021</span>', '<span class="badge-sleman-navy mt-2">Perpres No. 72 / 2021</span>')
php = php.replace('<span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill"><i class="fas fa-scale-balanced me-1"></i>', '<span class="badge-sleman-subtle"><i class="fas fa-scale-balanced me-1"></i>')

# C. Ganti badge Section TPPS (Section 4)
php = php.replace('<span class="badge bg-danger-subtle text-danger fw-bold px-3 py-2 rounded-pill">', '<span class="badge-sleman-navy">')
php = php.replace('<span class="badge bg-success fs-6 py-2 px-3 rounded-pill">', '<span class="badge-sleman-success">')
php = php.replace('<span class="badge bg-secondary-subtle text-secondary-emphasis">2024 / Tahunan</span>', '<span class="badge-sleman-subtle">2024 / Tahunan</span>')
php = php.replace('<span class="badge bg-secondary-subtle text-secondary-emphasis">2024 / Siklus 1 &amp; 2</span>', '<span class="badge-sleman-subtle">2024 / Siklus 1 &amp; 2</span>')
php = php.replace('<span class="badge bg-secondary-subtle text-secondary-emphasis">2024</span>', '<span class="badge-sleman-subtle">2024</span>')
php = php.replace('<span class="badge bg-primary-subtle text-primary">2025 / Semester I</span>', '<span class="badge-sleman-subtle">2025 / Semester I</span>')
php = php.replace('<span class="badge bg-success-subtle text-success">Panduan Baku</span>', '<span class="badge-sleman-success">Panduan Baku</span>')

with open(php_path, "w", encoding="utf-8") as f:
    f.write(php)

print("Done")
