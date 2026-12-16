<style>
    /* =========================================================
       iOS Liquid Glass Design System
       ========================================================= */
    :root {
        --ios-blue: #007aff;
        --ios-blue-hover: #0066d6;
        --ios-glass-bg: rgba(255, 255, 255, 0.66);
        --ios-glass-bg-strong: rgba(255, 255, 255, 0.80);
        --ios-glass-border: rgba(255, 255, 255, 0.82);
        --ios-glass-shadow: 0 14px 38px rgba(15, 23, 42, 0.08), inset 0 1px 0 rgba(255, 255, 255, 0.92);
    }

    body {
        font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", "Inter", "Segoe UI", sans-serif !important;
        background: linear-gradient(135deg, #dce9ff 0%, #eff5ff 42%, #f4ebff 78%, #e4f7fb 100%) !important;
        background-attachment: fixed !important;
        color: #0f172a;
        position: relative;
        min-height: 100vh;
    }

    body::before,
    body::after {
        content: "";
        position: fixed;
        border-radius: 50%;
        filter: blur(70px);
        opacity: 0.55;
        pointer-events: none;
        z-index: -1;
    }

    body::before {
        width: 380px;
        height: 380px;
        top: -90px;
        left: -90px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.45), rgba(59, 130, 246, 0.08));
    }

    body::after {
        width: 420px;
        height: 420px;
        bottom: -110px;
        right: -100px;
        background: radial-gradient(circle, rgba(168, 85, 247, 0.35), rgba(236, 72, 153, 0.06));
    }

    /* Liquid Glass Surfaces */
    .card,
    .card-custom,
    .main-card,
    .breadcrumb-section,
    .navbar-custom,
    .modal-content,
    .student-search-dropdown {
        background: var(--ios-glass-bg) !important;
        backdrop-filter: blur(24px) saturate(185%) !important;
        -webkit-backdrop-filter: blur(24px) saturate(185%) !important;
        border: 1px solid var(--ios-glass-border) !important;
        box-shadow: var(--ios-glass-shadow) !important;
    }

    .card,
    .card-custom,
    .main-card,
    .breadcrumb-section {
        border-radius: 22px !important;
    }

    .card-header,
    .card-header-custom {
        background: rgba(255, 255, 255, 0.35) !important;
        border-bottom: 1px solid rgba(148, 163, 184, 0.16) !important;
    }

    .navbar-custom {
        border-radius: 0 0 22px 22px !important;
        border-top: none !important;
        position: sticky;
        top: 0;
        z-index: 1020;
    }

    /* Modals */
    .modal-backdrop.show {
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        background-color: rgba(15, 23, 42, 0.32);
    }

    .modal-content {
        background: var(--ios-glass-bg-strong) !important;
        border-radius: 26px !important;
        overflow: visible;
    }

    .modal-header {
        border-top-left-radius: 25px;
        border-top-right-radius: 25px;
    }

    .modal-header.bg-warning {
        background: linear-gradient(135deg, rgba(255, 204, 0, 0.88), rgba(255, 179, 0, 0.88)) !important;
        backdrop-filter: blur(12px);
    }

    /* Inputs & Selects */
    .form-control,
    .form-select,
    .input-group-text {
        background-color: rgba(255, 255, 255, 0.65) !important;
        border: 1px solid rgba(148, 163, 184, 0.28) !important;
        border-radius: 14px !important;
        transition: all 0.2s ease;
    }

    .input-group > .input-group-text:first-child {
        border-top-right-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
    }

    .input-group > .form-control:last-child,
    .input-group > .form-control:not(:first-child) {
        border-top-left-radius: 0 !important;
        border-bottom-left-radius: 0 !important;
    }

    .form-control:focus,
    .form-select:focus {
        background-color: rgba(255, 255, 255, 0.9) !important;
        border-color: rgba(0, 122, 255, 0.65) !important;
        box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.16) !important;
    }

    /* iOS Buttons */
    .bi {
        line-height: 1;
        flex-shrink: 0;
        vertical-align: middle;
    }

    .btn {
        border-radius: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.38rem;
        white-space: nowrap;
        transition: transform 0.18s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }

    .btn.w-100 {
        width: 100%;
    }

    .btn:active {
        transform: scale(0.97);
    }

    .btn-primary {
        background: linear-gradient(180deg, #2894ff 0%, var(--ios-blue) 100%) !important;
        border: none !important;
        box-shadow: 0 8px 20px rgba(0, 122, 255, 0.26), inset 0 1px 0 rgba(255, 255, 255, 0.35) !important;
    }

    .btn-primary:hover {
        background: linear-gradient(180deg, #1b88ff 0%, var(--ios-blue-hover) 100%) !important;
        transform: translateY(-1px);
    }

    .btn-warning {
        background: linear-gradient(180deg, #ffd426 0%, #ffb800 100%) !important;
        border: none !important;
        color: #1e293b !important;
        box-shadow: 0 6px 16px rgba(255, 184, 0, 0.26), inset 0 1px 0 rgba(255, 255, 255, 0.45) !important;
    }

    .btn-light {
        background: rgba(255, 255, 255, 0.72) !important;
        border: 1px solid rgba(148, 163, 184, 0.22) !important;
    }

    /* Tables & Badges */
    .table {
        --bs-table-bg: transparent;
    }

    .table thead th {
        background-color: rgba(248, 250, 252, 0.62) !important;
        border-bottom: 1px solid rgba(148, 163, 184, 0.2) !important;
    }

    .table-hover > tbody > tr:hover > * {
        background-color: rgba(255, 255, 255, 0.45) !important;
    }

    .badge {
        border-radius: 999px;
        padding: 0.42em 0.8em;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        white-space: nowrap;
    }

    /* High-contrast subtle badge & surface helpers (Bootstrap 5.2 compatibility) */
    .bg-primary-subtle { background-color: rgba(13, 110, 253, 0.14) !important; color: #0a58ca !important; }
    .bg-secondary-subtle { background-color: rgba(108, 117, 125, 0.16) !important; color: #495057 !important; }
    .bg-info-subtle { background-color: rgba(13, 202, 240, 0.18) !important; color: #055160 !important; }
    .bg-success-subtle { background-color: rgba(25, 135, 84, 0.15) !important; color: #146c43 !important; }
    .bg-warning-subtle { background-color: rgba(255, 193, 7, 0.22) !important; color: #664d03 !important; }
    .bg-danger-subtle { background-color: rgba(220, 53, 69, 0.15) !important; color: #b02a37 !important; }
    .text-info-emphasis { color: #055160 !important; }

    .alert {
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-radius: 16px;
    }
</style>
