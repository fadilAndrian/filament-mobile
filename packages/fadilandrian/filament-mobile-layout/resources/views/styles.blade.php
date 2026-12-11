<style>
    .fi-dropdown-list:has(> .fi-btn) {
        display: flex;
        flex-direction: column;
        gap: 0.375rem;
        padding: 0.375rem;
    }

    .fi-dropdown-list > .fi-btn {
        width: 100%;
        justify-content: flex-start;
    }

    @media (min-width: 1024px) {
        .fm-mobile-direct-action,
        .fm-mobile-more-action,
        .fi-dropdown:has(.fm-mobile-more-action) {
            display: none !important;
        }
    }

    @media (max-width: 1023px) {
        .fi-ta-table:has(tr.fm-mobile-card) {
            display: block !important;
        }

        .fi-ta-table:has(tr.fm-mobile-card) > thead {
            display: block !important;
        }

        .fi-ta-table:has(tr.fm-mobile-card) > thead:not(:has(.fi-ta-table-stacked-header-row)),
        .fi-ta-table:has(tr.fm-mobile-card) > thead > tr:not(.fi-ta-table-stacked-header-row),
        .fi-ta-table:has(tr.fm-mobile-card) > thead > tr > .fi-ta-header-cell,
        .fi-ta-table:has(tr.fm-mobile-card) > thead > tr > .fi-ta-selection-cell {
            display: none !important;
        }

        .fi-ta-table:has(tr.fm-mobile-card) > thead > tr.fi-ta-table-stacked-header-row {
            display: block !important;
        }

        .fi-ta-table:has(tr.fm-mobile-card) > tbody {
            display: grid !important;
            grid-template-columns: minmax(0, 1fr);
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            white-space: normal !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card {
            position: relative;
            display: grid !important;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            align-items: start;
            column-gap: 0.75rem;
            row-gap: 0;
            padding: 1rem !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 1rem;
            background-color: #ffffff;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        }

        .dark .fi-ta-table > tbody > tr.fm-mobile-card {
            background-color: rgba(255, 255, 255, 0.04);
            border-color: rgba(255, 255, 255, 0.1) !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:not(:has(> .fm-slot-title, > .fm-slot-subtitle)) {
            row-gap: 0.75rem;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-selection-cell {
            position: absolute !important;
            top: 1.125rem !important;
            left: 0.875rem !important;
            right: auto !important;
            width: auto !important;
            padding: 0 !important;
            z-index: 2;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-selection-cell .fi-ta-record-checkbox {
            margin: 0 !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell:not(.fi-ta-selection-cell):not(.lg\:fi-visible):not(.xl\:fi-visible):not(.\32xl\:fi-visible) {
            display: block;
            min-width: 0;
            padding: 0;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell .fi-ta-cell-content {
            white-space: normal;
            word-break: break-word;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-text {
            padding: 0 !important;
            text-align: start !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-title {
            grid-column: 1 / -1;
            grid-row: 1;
            align-self: start;
            font-size: 0.9375rem;
            font-weight: 600;
            line-height: 1.35;
            color: #111827;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-title .fi-ta-text-item {
            font-size: 0.9375rem;
            font-weight: 600;
            line-height: 1.35;
        }

        .dark .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-title,
        .dark .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-title .fi-ta-text-item {
            color: #f9fafb;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-subtitle {
            grid-column: 1 / -1;
            grid-row: 2;
            margin-top: 0.125rem;
            align-self: start;
            font-size: 0.875rem;
            line-height: 1.35;
            color: #6b7280;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-subtitle .fi-ta-text-item {
            font-size: 0.875rem;
            font-weight: 400;
            line-height: 1.35;
            color: #6b7280;
        }

        .dark .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-subtitle,
        .dark .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-subtitle .fi-ta-text-item {
            color: #9ca3af;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:has(> .fi-ta-selection-cell) > .fm-slot-title,
        .fi-ta-table > tbody > tr.fm-mobile-card:has(> .fi-ta-selection-cell) > .fm-slot-subtitle {
            padding-left: 2rem !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:has(> .fi-ta-selection-cell):not(:has(> .fm-slot-title, > .fm-slot-subtitle)) > .fi-ta-cell:not(.fi-ta-selection-cell):first-of-type,
        .fi-ta-table > tbody > tr.fm-mobile-card:has(> .fi-ta-selection-cell):not(:has(> .fm-slot-title, > .fm-slot-subtitle)) > .fi-ta-selection-cell + .fi-ta-cell,
        .fi-ta-table > tbody > tr.fm-mobile-card:has(> .fi-ta-selection-cell):not(:has(> .fm-slot-title, > .fm-slot-subtitle)) > :nth-child(1 of .fi-ta-cell:not(.fi-ta-selection-cell):not(.lg\:fi-visible):not(.xl\:fi-visible):not(.\32xl\:fi-visible):not(:has(.fi-ta-actions))) {
            padding-left: 2rem !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:has(.fm-mobile-more-action):not(:has(> .fm-slot-title, > .fm-slot-subtitle)):not(:has(> .fi-ta-selection-cell)) > .fi-ta-cell:nth-child(2):not(:has(.fi-ta-actions)),
        .fi-ta-table > tbody > tr.fm-mobile-card:has(.fm-mobile-more-action):not(:has(> .fm-slot-title, > .fm-slot-subtitle)):has(> .fi-ta-selection-cell) > .fi-ta-cell:nth-child(3):not(:has(.fi-ta-actions)) {
            padding-right: 2.625rem !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:not(:has(.fm-mobile-more-action)):has(> .fm-slot-badge) > .fm-slot-title,
        .fi-ta-table > tbody > tr.fm-mobile-card:not(:has(.fm-mobile-more-action)):has(> .fm-slot-badge) > .fm-slot-subtitle {
            padding-right: 7.25rem !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:has(.fm-mobile-more-action) > .fm-slot-title,
        .fi-ta-table > tbody > tr.fm-mobile-card:has(.fm-mobile-more-action) > .fm-slot-subtitle {
            padding-right: 2.625rem !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:not(:has(.fm-mobile-more-action)) > .fm-slot-badge {
            grid-column: 2 / 3;
            grid-row: 1 / span 2;
            justify-self: end;
            align-self: start;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-badge .fi-badge {
            border-radius: 9999px;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-title > .fi-ta-cell-label,
        .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-subtitle > .fi-ta-cell-label,
        .fi-ta-table > tbody > tr.fm-mobile-card:not(:has(.fm-mobile-more-action)) > .fm-slot-badge > .fi-ta-cell-label,
        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell > .fi-ta-cell-label:empty {
            display: none !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:has(> .fm-slot-title, > .fm-slot-subtitle) > .fi-ta-cell:not(.fm-slot-title):not(.fm-slot-subtitle):not(.fm-slot-badge):not(.fi-ta-selection-cell):not(:has(.fi-ta-actions)),
        .fi-ta-table > tbody > tr.fm-mobile-card:has(.fm-mobile-more-action):has(> .fm-slot-title, > .fm-slot-subtitle) > .fm-slot-badge {
            margin-top: 0.875rem;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell:not(.fm-slot-title):not(.fm-slot-subtitle):not(.fm-slot-badge):not(.fi-ta-selection-cell):not(:has(.fi-ta-actions)) > .fi-ta-cell-label,
        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell:not(.fm-slot-title):not(.fm-slot-subtitle):not(.fm-slot-badge):not(.fi-ta-selection-cell):not(:has(.fi-ta-actions)):not(:has(> .fi-ta-cell-label))[data-fm-label]::before,
        .fi-ta-table > tbody > tr.fm-mobile-card:has(.fm-mobile-more-action) > .fm-slot-badge > .fi-ta-cell-label,
        .fi-ta-table > tbody > tr.fm-mobile-card:has(.fm-mobile-more-action) > .fm-slot-badge:not(:has(> .fi-ta-cell-label))[data-fm-label]::before {
            display: block !important;
            padding-top: 0 !important;
            margin-bottom: 0.25rem;
            font-size: 0.75rem;
            font-weight: 500;
            line-height: 1.25;
            color: #6b7280;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell:not(.fm-slot-title):not(.fm-slot-subtitle):not(.fm-slot-badge):not(.fi-ta-selection-cell):not(:has(.fi-ta-actions)):not(:has(> .fi-ta-cell-label))[data-fm-label]::before,
        .fi-ta-table > tbody > tr.fm-mobile-card:has(.fm-mobile-more-action) > .fm-slot-badge:not(:has(> .fi-ta-cell-label))[data-fm-label]::before {
            content: attr(data-fm-label);
        }

        .dark .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell:not(.fm-slot-title):not(.fm-slot-subtitle):not(.fm-slot-badge):not(.fi-ta-selection-cell):not(:has(.fi-ta-actions)) > .fi-ta-cell-label,
        .dark .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell:not(.fm-slot-title):not(.fm-slot-subtitle):not(.fm-slot-badge):not(.fi-ta-selection-cell):not(:has(.fi-ta-actions)):not(:has(> .fi-ta-cell-label))[data-fm-label]::before,
        .dark .fi-ta-table > tbody > tr.fm-mobile-card:has(.fm-mobile-more-action) > .fm-slot-badge > .fi-ta-cell-label,
        .dark .fi-ta-table > tbody > tr.fm-mobile-card:has(.fm-mobile-more-action) > .fm-slot-badge:not(:has(> .fi-ta-cell-label))[data-fm-label]::before {
            color: #9ca3af;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell:has(.fi-ta-actions) {
            grid-column: 1 / -1;
            margin-top: 0.25rem;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:has(> .fm-slot-title, > .fm-slot-subtitle) > .fi-ta-cell:has(.fi-ta-actions) {
            margin-top: 0.875rem;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell:has(> .fi-ta-actions):not(:has(> .fi-ta-actions > :not(.fi-dropdown):not(.fm-mobile-overflow-action))) {
            margin-top: 0 !important;
            min-height: 0;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fm-mobile-overflow-action,
        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-dropdown:has(> .fi-dropdown-trigger > .fm-mobile-desktop-group) {
            display: none !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-dropdown:not(.fm-mobile-overflow-action):not(:has(> .fi-dropdown-trigger > .fm-mobile-desktop-group)) {
            position: absolute !important;
            top: 0.375rem !important;
            right: 0.375rem !important;
            z-index: 2;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-dropdown:not(.fm-mobile-overflow-action):not(:has(> .fi-dropdown-trigger > .fm-mobile-desktop-group)) > .fi-dropdown-trigger {
            display: inline-flex;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-dropdown:not(.fm-mobile-overflow-action):not(:has(> .fi-dropdown-trigger > .fm-mobile-desktop-group)) > .fi-dropdown-trigger > :is(button, a, .fi-icon-btn, .fm-mobile-more-action) {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            width: 2.75rem !important;
            height: 2.75rem !important;
            min-width: 2.75rem !important;
            min-height: 2.75rem !important;
            margin: 0 !important;
            padding: 0 !important;
            border-radius: 0.625rem;
            -webkit-tap-highlight-color: transparent;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-dropdown:not(.fm-mobile-overflow-action):not(:has(> .fi-dropdown-trigger > .fm-mobile-desktop-group)) > .fi-dropdown-trigger > :is(button, a, .fi-icon-btn, .fm-mobile-more-action):is(:hover, :active, :focus-visible) {
            background-color: rgba(107, 114, 128, 0.1);
        }

        .dark .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-dropdown:not(.fm-mobile-overflow-action):not(:has(> .fi-dropdown-trigger > .fm-mobile-desktop-group)) > .fi-dropdown-trigger > :is(button, a, .fi-icon-btn, .fm-mobile-more-action):is(:hover, :active, :focus-visible) {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-dropdown:not(.fm-mobile-overflow-action):not(:has(> .fi-dropdown-trigger > .fm-mobile-desktop-group)) > .fi-dropdown-trigger > :is(button, a, .fi-icon-btn, .fm-mobile-more-action) svg {
            width: 1.375rem !important;
            height: 1.375rem !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions:has(> :not(.fi-dropdown):not(.fm-mobile-overflow-action)) {
            display: grid !important;
            grid-template-columns: repeat(auto-fit, minmax(0, 1fr));
            gap: 0.625rem;
            width: 100%;
            justify-content: stretch !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-btn:not(.fm-mobile-overflow-action),
        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-icon-btn:not(.fm-mobile-overflow-action) {
            width: 100%;
            min-height: 2.375rem;
            justify-content: center;
            border-radius: 0.625rem;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-link:not(.fm-mobile-overflow-action) {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.375rem;
            width: 100%;
            min-height: 2.375rem;
            padding: 0.5rem 0.875rem;
            border-radius: 0.625rem;
            border: 1px solid #d1d5db;
            background-color: #ffffff;
            color: #111827 !important;
            font-size: 0.875rem;
            font-weight: 600;
            line-height: 1.25;
            text-decoration: none !important;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-link:not(.fm-mobile-overflow-action) > .fi-link-label {
            align-self: center;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-link:not(.fm-mobile-overflow-action) > svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }

        .dark .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-link:not(.fm-mobile-overflow-action) {
            background-color: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.14);
            color: #f3f4f6 !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-link:not(.fm-mobile-overflow-action):nth-child(2 of :not(.fi-dropdown):not(.fm-mobile-overflow-action)) {
            background-color: var(--primary-600, var(--color-primary-600, #d97706));
            border-color: var(--primary-600, var(--color-primary-600, #d97706));
            color: #ffffff !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-link.fi-color-danger:not(.fm-mobile-overflow-action):nth-child(2 of :not(.fi-dropdown):not(.fm-mobile-overflow-action)) {
            background-color: #dc2626;
            border-color: #dc2626;
            color: #ffffff !important;
        }
    }

    @media (max-width: 639px) {
        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell.sm\:fi-visible {
            display: none !important;
        }
    }

    @media (max-width: 767px) {
        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell.md\:fi-visible {
            display: none !important;
        }
    }

    @media (min-width: 640px) and (max-width: 1023px) {
        .fi-ta-table:has(tr.fm-mobile-card) > tbody {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell.sm\:fi-hidden {
            display: none !important;
        }
    }

    @media (min-width: 768px) and (max-width: 1023px) {
        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell.md\:fi-hidden {
            display: none !important;
        }
    }
</style>
