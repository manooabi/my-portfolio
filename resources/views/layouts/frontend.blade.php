<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title','Portfolio')</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <style>
    /* ===== CSS VARIABLES ===== */
    :root {
      --bg-primary: #ffffff;
      --bg-secondary: #f8fafc;
      --text-primary: #0f172a;
      --text-secondary: #64748b;
      --text-muted: #94a3b8;
      --border-color: #e2e8f0;
      --accent-primary: #3b82f6;
      --accent-secondary: #8b5cf6;
      --accent-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --card-bg: #ffffff;
      --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
      --card-shadow-hover: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
      --nav-bg: rgba(255, 255, 255, 0.8);
      --success: #10b981;
      --warning: #f59e0b;
    }

    [data-theme="dark"] {
      --bg-primary: #0f172a;
      --bg-secondary: #1e293b;
      --text-primary: #f1f5f9;
      --text-secondary: #cbd5e1;
      --text-muted: #94a3b8;
      --border-color: #334155;
      --accent-primary: #60a5fa;
      --accent-secondary: #a78bfa;
      --card-bg: #1e293b;
      --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -1px rgba(0, 0, 0, 0.2);
      --card-shadow-hover: 0 20px 25px -5px rgba(0, 0, 0, 0.4), 0 10px 10px -5px rgba(0, 0, 0, 0.3);
      --nav-bg: rgba(15, 23, 42, 0.8);
    }

    /* ===== GLOBAL STYLES ===== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: var(--bg-primary);
      color: var(--text-primary);
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      line-height: 1.6;
      scroll-behavior: smooth;
      overflow-x: hidden;
    }

    /* ===== NAVIGATION ===== */
    .navbar-modern {
      background: var(--nav-bg);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid var(--border-color);
      padding: 1rem 0;
      transition: all 0.3s ease;
    }

    .navbar-modern.scrolled {
      box-shadow: var(--card-shadow);
    }

    .navbar-brand-modern {
      font-size: 1.5rem;
      font-weight: 700;
      background: var(--accent-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .nav-link-modern {
      color: var(--text-secondary);
      font-weight: 500;
      padding: 0.5rem 1rem;
      margin: 0 0.25rem;
      border-radius: 0.5rem;
      transition: all 0.3s ease;
      position: relative;
    }

    .nav-link-modern:hover {
      color: var(--accent-primary);
      background: var(--bg-secondary);
    }

    .nav-link-modern::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      width: 0;
      height: 2px;
      background: var(--accent-primary);
      transition: all 0.3s ease;
      transform: translateX(-50%);
    }

    .nav-link-modern:hover::after {
      width: 60%;
    }

    /* ===== BUTTONS ===== */
    .btn-modern {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.75rem 1.5rem;
      border-radius: 0.75rem;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      border: none;
      cursor: pointer;
      position: relative;
      overflow: hidden;
    }

    .btn-modern::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(45deg, rgba(255,255,255,0.1), rgba(255,255,255,0));
      transform: translateX(-100%);
      transition: transform 0.6s ease;
    }

    .btn-modern:hover::before {
      transform: translateX(100%);
    }

    .btn-modern.btn-primary {
      background: var(--accent-gradient);
      color: white;
    }

    .btn-modern.btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px -5px rgba(102, 126, 234, 0.5);
    }

    .btn-modern.btn-secondary {
      background: var(--bg-secondary);
      color: var(--text-primary);
      border: 2px solid var(--border-color);
    }

    .btn-modern.btn-secondary:hover {
      border-color: var(--accent-primary);
      color: var(--accent-primary);
    }

    .btn-modern.btn-accent {
      background: var(--card-bg);
      color: var(--accent-primary);
      border: 2px solid var(--accent-primary);
    }

    .btn-modern.btn-accent:hover {
      background: var(--accent-primary);
      color: white;
    }

    .btn-modern.btn-large {
      padding: 1rem 2rem;
      font-size: 1.1rem;
    }

    .btn-modern.btn-block {
      width: 100%;
      justify-content: center;
    }

    /* ===== HERO SECTION ===== */
    .hero-modern {
      min-height: 90vh;
      display: flex;
      align-items: center;
      padding: 120px 0 80px;
      position: relative;
      overflow: hidden;
    }

    .hero-bg-animation {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: 
        radial-gradient(circle at 20% 50%, rgba(102, 126, 234, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(118, 75, 162, 0.1) 0%, transparent 50%);
      animation: float 20s ease-in-out infinite;
      z-index: 0;
    }

    @keyframes float {
      0%, 100% { transform: translate(0, 0) scale(1); }
      33% { transform: translate(30px, -30px) scale(1.1); }
      66% { transform: translate(-20px, 20px) scale(0.9); }
    }

    .hero-content {
      position: relative;
      z-index: 1;
    }

    .badge-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.5rem 1rem;
      background: var(--bg-secondary);
      border: 1px solid var(--border-color);
      border-radius: 2rem;
      font-size: 0.875rem;
      font-weight: 500;
      color: var(--text-secondary);
      margin-bottom: 1rem;
    }

    .status-dot {
      width: 8px;
      height: 8px;
      background: var(--success);
      border-radius: 50%;
      animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.7; transform: scale(1.2); }
    }

    .hero-title {
      font-size: clamp(2.5rem, 5vw, 4rem);
      font-weight: 800;
      line-height: 1.2;
      margin-bottom: 0.5rem;
      background: linear-gradient(135deg, var(--text-primary) 0%, var(--accent-primary) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .hero-subtitle {
      font-size: clamp(1.5rem, 3vw, 2rem);
      font-weight: 600;
      color: var(--accent-secondary);
      margin-bottom: 1.5rem;
    }

    .hero-description {
      font-size: 1.125rem;
      color: var(--text-secondary);
      max-width: 600px;
      margin-bottom: 2rem;
      line-height: 1.8;
    }

    .hero-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
    }

    /* ===== PROFILE IMAGE ===== */
    .hero-image-col {
      position: relative;
      z-index: 1;
    }

    .profile-image-wrapper {
      position: relative;
      width: 280px;
      height: 280px;
      margin: 0 auto 2rem;
    }

    .profile-image {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 50%;
      border: 4px solid var(--card-bg);
      box-shadow: var(--card-shadow-hover);
      position: relative;
      z-index: 2;
    }

    .profile-glow {
      position: absolute;
      top: 50%;
      left: 50%;
      width: 100%;
      height: 100%;
      background: var(--accent-gradient);
      border-radius: 50%;
      transform: translate(-50%, -50%);
      filter: blur(40px);
      opacity: 0.3;
      animation: glow 3s ease-in-out infinite;
      z-index: 1;
    }

    @keyframes glow {
      0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.3; }
      50% { transform: translate(-50%, -50%) scale(1.1); opacity: 0.5; }
    }

    .contact-pills {
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
    }

    .contact-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.75rem 1rem;
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: 1rem;
      font-size: 0.875rem;
      color: var(--text-secondary);
      box-shadow: var(--card-shadow);
    }

    /* ===== SECTIONS ===== */
    .section-modern {
      padding: 80px 0;
    }

    .section-header {
      margin-bottom: 3rem;
    }

    .section-label {
      display: inline-block;
      padding: 0.5rem 1rem;
      background: var(--bg-secondary);
      border-radius: 2rem;
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--accent-primary);
      margin-bottom: 1rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .section-title {
      font-size: clamp(2rem, 4vw, 3rem);
      font-weight: 800;
      margin-bottom: 1rem;
    }

    .section-subtitle {
      font-size: 1.125rem;
      color: var(--text-secondary);
      max-width: 600px;
      margin: 0 auto;
    }

    /* ===== TIMELINE ===== */
    .timeline-modern {
      position: relative;
      padding-left: 2rem;
    }

    .timeline-modern::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 2px;
      background: linear-gradient(180deg, var(--accent-primary), var(--accent-secondary));
      border-radius: 2px;
    }

    .timeline-item {
      position: relative;
      padding-bottom: 3rem;
    }

    .timeline-marker {
      position: absolute;
      left: -2.5rem;
      top: 0.5rem;
      width: 1rem;
      height: 1rem;
      background: var(--accent-primary);
      border: 3px solid var(--bg-primary);
      border-radius: 50%;
      box-shadow: 0 0 0 4px var(--bg-secondary);
    }

    .timeline-content {
      background: var(--card-bg);
      padding: 1.5rem;
      border-radius: 1rem;
      box-shadow: var(--card-shadow);
      transition: all 0.3s ease;
    }

    .timeline-content:hover {
      transform: translateX(5px);
      box-shadow: var(--card-shadow-hover);
    }

    .timeline-date {
      font-size: 0.875rem;
      color: var(--text-muted);
      margin-bottom: 0.5rem;
      font-weight: 500;
    }

    .timeline-title {
      font-size: 1.25rem;
      font-weight: 700;
      margin-bottom: 0.25rem;
      color: var(--text-primary);
    }

    .timeline-company {
      color: var(--accent-primary);
      font-weight: 600;
      margin-bottom: 0.75rem;
    }

    .timeline-description {
      color: var(--text-secondary);
      line-height: 1.7;
    }

    .timeline-badge {
      display: inline-block;
      padding: 0.25rem 0.75rem;
      background: var(--bg-secondary);
      border-radius: 0.5rem;
      font-size: 0.875rem;
      font-weight: 500;
      color: var(--accent-primary);
      margin-top: 0.5rem;
    }

    /* ===== GLASS CARD ===== */
    .glass-card {
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: 1.5rem;
      padding: 2rem;
      box-shadow: var(--card-shadow);
      backdrop-filter: blur(10px);
    }

    .card-icon {
      width: 3rem;
      height: 3rem;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--accent-gradient);
      border-radius: 1rem;
      margin-bottom: 1rem;
      color: white;
    }

    .glass-card-title {
      font-size: 1.25rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
    }

    .glass-card-text {
      color: var(--text-secondary);
      margin-bottom: 1.5rem;
    }

    .contact-info-list {
      margin-bottom: 1rem;
    }

    .contact-link {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.75rem;
      color: var(--text-secondary);
      text-decoration: none;
      border-radius: 0.5rem;
      transition: all 0.3s ease;
    }

    .contact-link:hover {
      background: var(--bg-secondary);
      color: var(--accent-primary);
    }

    .sticky-card {
      position: sticky;
      top: 100px;
    }

    /* ===== PROJECT TABS ===== */
    .nav-tabs-modern {
      display: flex;
      gap: 1rem;
      border-bottom: 2px solid var(--border-color);
      list-style: none;
      padding: 0;
    }

    .nav-tab-item {
      list-style: none;
    }

    .nav-tab-link {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      padding: 1rem 1.5rem;
      background: transparent;
      border: none;
      border-bottom: 3px solid transparent;
      color: var(--text-secondary);
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-bottom: -2px;
    }

    .nav-tab-link:hover {
      color: var(--accent-primary);
    }

    .nav-tab-link.active {
      color: var(--accent-primary);
      border-bottom-color: var(--accent-primary);
    }

    /* ===== PROJECT CARDS ===== */
    .project-card {
      background: var(--card-bg);
      border-radius: 1.5rem;
      overflow: hidden;
      box-shadow: var(--card-shadow);
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      cursor: pointer;
      height: 100%;
      display: flex;
      flex-direction: column;
    }

    .project-card:hover {
      transform: translateY(-8px);
      box-shadow: var(--card-shadow-hover);
    }

    .project-image-wrapper {
      position: relative;
      width: 100%;
      padding-top: 60%;
      overflow: hidden;
      background: var(--bg-secondary);
    }

    .project-image {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.6s ease;
    }

    .project-card:hover .project-image {
      transform: scale(1.1);
    }

    .project-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9));
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .project-card:hover .project-overlay {
      opacity: 1;
    }

    .project-icon {
      width: 3rem;
      height: 3rem;
      display: flex;
      align-items: center;
      justify-content: center;
      background: white;
      border-radius: 50%;
      color: var(--accent-primary);
      transform: scale(0);
      transition: transform 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }

    .project-card:hover .project-icon {
      transform: scale(1);
    }

    .project-content {
      padding: 1.5rem;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .project-meta {
      font-size: 0.875rem;
      color: var(--accent-primary);
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .project-title {
      font-size: 1.25rem;
      font-weight: 700;
      margin-bottom: 0.75rem;
      color: var(--text-primary);
    }

    .project-description {
      color: var(--text-secondary);
      line-height: 1.6;
      flex: 1;
      margin-bottom: 1rem;
    }

    .project-footer {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      color: var(--accent-primary);
      font-weight: 600;
      font-size: 0.9rem;
    }

    /* ===== MODAL ===== */
    .modal-modern .modal-content {
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: 1.5rem;
      box-shadow: var(--card-shadow-hover);
      overflow: hidden;
    }

    .modal-close {
      position: absolute;
      top: 1rem;
      right: 1rem;
      width: 2.5rem;
      height: 2.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--bg-secondary);
      border: none;
      border-radius: 50%;
      cursor: pointer;
      z-index: 10;
      transition: all 0.3s ease;
    }

    .modal-close:hover {
      background: var(--accent-primary);
      color: white;
      transform: rotate(90deg);
    }

    .modal-image {
      width: 100%;
      height: auto;
      max-height: 400px;
      object-fit: cover;
      border-radius: 1rem;
      margin-bottom: 1.5rem;
    }

    .modal-project-meta {
      font-size: 0.875rem;
      color: var(--accent-primary);
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .modal-title {
      font-size: 2rem;
      font-weight: 800;
      margin-bottom: 1rem;
    }

    .modal-description {
      color: var(--text-secondary);
      line-height: 1.8;
      font-size: 1.1rem;
    }

    /* ===== SKILLS ===== */
    .skills-card {
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: 1.5rem;
      padding: 2rem;
      box-shadow: var(--card-shadow);
      transition: all 0.3s ease;
      height: 100%;
    }

    .skills-card:hover {
      box-shadow: var(--card-shadow-hover);
      transform: translateY(-4px);
    }

    .skills-card-header {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 1.5rem;
      padding-bottom: 1rem;
      border-bottom: 2px solid var(--border-color);
    }

    .skills-icon {
      width: 2.5rem;
      height: 2.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--accent-gradient);
      border-radius: 0.75rem;
      color: white;
    }

    .skills-card-title {
      font-size: 1.25rem;
      font-weight: 700;
      margin: 0;
    }

    .skills-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 0.75rem;
    }

    .skill-tag {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.5rem 1rem;
      background: var(--bg-secondary);
      border: 1px solid var(--border-color);
      border-radius: 0.75rem;
      transition: all 0.3s ease;
    }

    .skill-tag:hover {
      transform: translateY(-2px);
      border-color: var(--accent-primary);
      background: var(--card-bg);
      box-shadow: var(--card-shadow);
    }

    .skill-icon {
      width: 24px;
      height: 24px;
      object-fit: contain;
    }

    .skill-name {
      font-weight: 600;
      color: var(--text-primary);
    }

    .skill-level {
      font-size: 0.75rem;
      color: var(--text-muted);
      padding-left: 0.5rem;
      border-left: 1px solid var(--border-color);
    }

    /* ===== CONTACT FORM ===== */
    .contact-form {
      background: var(--card-bg);
      padding: 2rem;
      border-radius: 1.5rem;
      box-shadow: var(--card-shadow);
    }

    .form-group-modern {
      margin-bottom: 1.5rem;
    }

    .form-label-modern {
      display: block;
      font-weight: 600;
      margin-bottom: 0.5rem;
      color: var(--text-primary);
    }

    .form-input-modern {
      width: 100%;
      padding: 0.875rem 1rem;
      background: var(--bg-secondary);
      border: 2px solid var(--border-color);
      border-radius: 0.75rem;
      color: var(--text-primary);
      font-size: 1rem;
      transition: all 0.3s ease;
    }

    .form-input-modern:focus {
      outline: none;
      border-color: var(--accent-primary);
      background: var(--card-bg);
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-input-modern::placeholder {
      color: var(--text-muted);
    }

    textarea.form-input-modern {
      resize: vertical;
      min-height: 150px;
    }

    /* ===== CONTACT INFO CARD ===== */
    .contact-info-card {
      background: var(--card-bg);
      padding: 2rem;
      border-radius: 1.5rem;
      box-shadow: var(--card-shadow);
      border: 1px solid var(--border-color);
    }

    .contact-info-title {
      font-size: 1.25rem;
      font-weight: 700;
      margin-bottom: 1.5rem;
    }

    .contact-methods {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .contact-method {
      display: flex;
      align-items: center;
      gap: 1rem;
      padding: 1rem;
      background: var(--bg-secondary);
      border-radius: 1rem;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .contact-method:hover {
      background: var(--accent-primary);
      transform: translateX(5px);
    }

    .contact-method:hover .contact-method-icon {
      background: white;
      color: var(--accent-primary);
    }

    .contact-method:hover .contact-method-label,
    .contact-method:hover .contact-method-value {
      color: white;
    }

    .contact-method-icon {
      width: 3rem;
      height: 3rem;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--card-bg);
      border-radius: 0.75rem;
      color: var(--accent-primary);
      transition: all 0.3s ease;
    }

    .contact-method-label {
      font-size: 0.875rem;
      color: var(--text-muted);
      font-weight: 500;
    }

    .contact-method-value {
      font-weight: 600;
      color: var(--text-primary);
    }

    /* ===== ALERTS ===== */
    .alert-modern {
      display: flex;
      align-items: center;
      gap: 1rem;
      padding: 1rem 1.5rem;
      border-radius: 1rem;
      margin-bottom: 2rem;
      border: 1px solid;
    }

    .alert-modern.alert-success {
      background: rgba(16, 185, 129, 0.1);
      border-color: var(--success);
      color: var(--success);
    }

    /* ===== EMPTY STATE ===== */
    .empty-state {
      text-align: center;
      padding: 4rem 2rem;
      color: var(--text-muted);
    }

    .empty-state svg {
      margin-bottom: 1rem;
      opacity: 0.5;
    }

    /* ===== THEME TOGGLE ===== */
    .theme-toggle {
      width: 2.5rem;
      height: 2.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--bg-secondary);
      border: 1px solid var(--border-color);
      border-radius: 50%;
      cursor: pointer;
      transition: all 0.3s ease;
      color: var(--text-primary);
    }

    .theme-toggle:hover {
      background: var(--accent-primary);
      color: white;
      transform: rotate(180deg);
    }

    /* ===== FOOTER ===== */
    footer {
      background: var(--bg-secondary);
      border-top: 1px solid var(--border-color);
      padding: 2rem 0;
      margin-top: 4rem;
      color: var(--text-muted);
    }

    /* ===== RESPONSIVE DESIGN ===== */
    @media (max-width: 991px) {
      .hero-modern {
        min-height: auto;
        padding: 100px 0 60px;
      }

      .hero-title {
        font-size: 2.5rem;
      }

      .hero-subtitle {
        font-size: 1.5rem;
      }

      .profile-image-wrapper {
        width: 220px;
        height: 220px;
      }

      .section-modern {
        padding: 60px 0;
      }

      .sticky-card {
        position: static;
      }

      .timeline-modern {
        padding-left: 1.5rem;
      }

      .timeline-marker {
        left: -2.25rem;
      }
    }

    @media (max-width: 767px) {
      .hero-actions {
        flex-direction: column;
        width: 100%;
      }

      .btn-modern {
        width: 100%;
        justify-content: center;
      }

      .nav-tabs-modern {
        flex-direction: column;
        gap: 0.5rem;
      }

      .nav-tab-link {
        width: 100%;
        justify-content: center;
        border-bottom: none;
        border-left: 3px solid transparent;
        margin-bottom: 0;
        margin-left: -2px;
      }

      .nav-tab-link.active {
        border-left-color: var(--accent-primary);
        border-bottom: none;
      }

      .profile-image-wrapper {
        width: 200px;
        height: 200px;
      }

      .section-title {
        font-size: 2rem;
      }

      .contact-pills {
        width: 100%;
      }
    }

    /* ===== SCROLL ANIMATIONS ===== */
    [data-aos] {
      pointer-events: auto;
    }

    /* ===== SMOOTH SCROLLING ===== */
    html {
      scroll-padding-top: 80px;
    }

    /* ===== SELECTION COLORS ===== */
    ::selection {
      background: var(--accent-primary);
      color: white;
    }

    ::-moz-selection {
      background: var(--accent-primary);
      color: white;
    }

    /* ===== SCROLLBAR ===== */
    ::-webkit-scrollbar {
      width: 10px;
    }

    ::-webkit-scrollbar-track {
      background: var(--bg-secondary);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--accent-primary);
      border-radius: 5px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--accent-secondary);
    }
  </style>

  @stack('styles')
</head>
<body>
  <nav class="navbar navbar-expand-lg fixed-top navbar-modern" id="mainNavbar">
    <div class="container">
      <a class="navbar-brand navbar-brand-modern" href="#about">{{ $personal->name ?? 'Portfolio' }}</a>
      <button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item"><a class="nav-link nav-link-modern" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link nav-link-modern" href="#experience">Experience</a></li>
          <li class="nav-item"><a class="nav-link nav-link-modern" href="#projects">Projects</a></li>
          <li class="nav-item"><a class="nav-link nav-link-modern" href="#education">Education</a></li>
          <li class="nav-item"><a class="nav-link nav-link-modern" href="#skills">Skills</a></li>
          <li class="nav-item"><a class="nav-link nav-link-modern" href="#contact">Contact</a></li>

          <li class="nav-item ms-lg-3">
            <!-- <a class="btn-modern btn-secondary btn-sm" href="{{ asset('storage/' . ($personal->cv ?? 'resume.pdf')) }}" download> -->
               <a class="btn-modern btn-secondary btn-sm"  href="{{ $personal->cv_url }}" download>
            
              <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
              Download CV
            </a>

          </li>

          <li class="nav-item ms-lg-2">
            <button id="themeToggle" class="theme-toggle" aria-label="Toggle theme">
              <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" id="sunIcon">
                <circle cx="12" cy="12" r="5"/>
                <line x1="12" y1="1" x2="12" y2="3"/>
                <line x1="12" y1="21" x2="12" y2="23"/>
                <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
                <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                <line x1="1" y1="12" x2="3" y2="12"/>
                <line x1="21" y1="12" x2="23" y2="12"/>
                <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
                <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
              </svg>
              <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" id="moonIcon" style="display: none;">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
              </svg>
            </button>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container-fluid p-0">
    <div class="container">
      @yield('content')
    </div>
  </main>

  <footer>
    <div class="container text-center">
      <p class="mb-2">© {{ date('Y') }} {{ $personal->name ?? 'Portfolio' }}. All rights reserved.</p>
      <p class="small mb-0">Built with ❤️ using Laravel & Bootstrap</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Navbar scroll effect
    const navbar = document.getElementById('mainNavbar');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // Theme toggle with smooth transition
    (function(){
      const toggle = document.getElementById('themeToggle');
      const root = document.documentElement;
      const sunIcon = document.getElementById('sunIcon');
      const moonIcon = document.getElementById('moonIcon');

      function applyTheme(theme){
        if(theme === 'dark'){
          root.setAttribute('data-theme','dark');
          sunIcon.style.display = 'none';
          moonIcon.style.display = 'block';
        } else {
          root.removeAttribute('data-theme');
          sunIcon.style.display = 'block';
          moonIcon.style.display = 'none';
        }
      }

      // Load saved theme
      const saved = localStorage.getItem('portfolio_theme') || 'light';
      applyTheme(saved);

      toggle.addEventListener('click', () => {
        const current = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        localStorage.setItem('portfolio_theme', current);
        applyTheme(current);
      });
    })();

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href !== '#') {
          e.preventDefault();
          const target = document.querySelector(href);
          if (target) {
            target.scrollIntoView({
              behavior: 'smooth',
              block: 'start'
            });
            // Close mobile menu if open
            const navCollapse = document.getElementById('mainNav');
            if (navCollapse.classList.contains('show')) {
              const bsCollapse = new bootstrap.Collapse(navCollapse);
              bsCollapse.hide();
            }
          }
        }
      });
    });

    // Add active class to nav links on scroll
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link-modern');

    window.addEventListener('scroll', () => {
      let current = '';
      sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;
        if (scrollY >= (sectionTop - 100)) {
          current = section.getAttribute('id');
        }
      });

      navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === `#${current}`) {
          link.classList.add('active');
        }
      });
    });

    // Form validation enhancement
    const contactForm = document.querySelector('.contact-form');
    if (contactForm) {
      contactForm.addEventListener('submit', function(e) {
        const inputs = this.querySelectorAll('.form-input-modern');
        let isValid = true;
        
        inputs.forEach(input => {
          if (!input.value.trim()) {
            isValid = false;
            input.style.borderColor = 'var(--warning)';
          } else {
            input.style.borderColor = 'var(--border-color)';
          }
        });

        if (!isValid) {
          e.preventDefault();
        }
      });
    }

    // Lazy load images
    if ('IntersectionObserver' in window) {
      const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const img = entry.target;
            if (img.dataset.src) {
              img.src = img.dataset.src;
              img.removeAttribute('data-src');
              observer.unobserve(img);
            }
          }
        });
      });

      document.querySelectorAll('img[data-src]').forEach(img => {
        imageObserver.observe(img);
      });
    }

    // Add entrance animation to cards on scroll
    const animateOnScroll = () => {
      const elements = document.querySelectorAll('.project-card, .skills-card, .glass-card');
      elements.forEach(el => {
        const rect = el.getBoundingClientRect();
        const isVisible = rect.top < window.innerHeight - 100;
        if (isVisible) {
          el.style.opacity = '1';
          el.style.transform = 'translateY(0)';
        }
      });
    };

    // Initial state for cards
    document.querySelectorAll('.project-card, .skills-card, .glass-card').forEach(el => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(30px)';
      el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    });

    window.addEventListener('scroll', animateOnScroll);
    window.addEventListener('load', animateOnScroll);

    // Modal backdrop click to close
    document.querySelectorAll('.modal-modern').forEach(modal => {
      modal.addEventListener('click', function(e) {
        if (e.target === this) {
          const bsModal = bootstrap.Modal.getInstance(this);
          if (bsModal) bsModal.hide();
        }
      });
    });
  </script>

  @stack('scripts')
</body>
</html>