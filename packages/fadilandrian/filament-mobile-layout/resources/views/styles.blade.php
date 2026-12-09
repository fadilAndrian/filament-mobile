<style>
    @media (max-width: 1023px) {
        .fi-ta-table.fi-ta-table-stacked-on-mobile:has(tr.fm-mobile-card) {
            display: block !important;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile:has(tr.fm-mobile-card) > thead {
            display: block !important;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile:has(tr.fm-mobile-card) > thead:not(:has(.fi-ta-table-stacked-header-row)),
        .fi-ta-table.fi-ta-table-stacked-on-mobile:has(tr.fm-mobile-card) > thead > tr:not(.fi-ta-table-stacked-header-row),
        .fi-ta-table.fi-ta-table-stacked-on-mobile:has(tr.fm-mobile-card) > thead > tr > .fi-ta-header-cell,
        .fi-ta-table.fi-ta-table-stacked-on-mobile:has(tr.fm-mobile-card) > thead > tr > .fi-ta-selection-cell {
            display: none !important;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile:has(tr.fm-mobile-card) > thead > tr.fi-ta-table-stacked-header-row {
            display: block !important;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile:has(tr.fm-mobile-card) > tbody {
            display: grid !important;
            grid-template-columns: minmax(0, 1fr);
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            white-space: normal !important;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card {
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

        .dark .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card {
            background-color: rgba(255, 255, 255, 0.04);
            border-color: rgba(255, 255, 255, 0.1) !important;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card:not(:has(> .fm-slot-title, > .fm-slot-subtitle)) {
            row-gap: 0.75rem;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card > .fi-ta-selection-cell {
            position: absolute !important;
            top: 0.875rem !important;
            right: 0.875rem !important;
            width: auto !important;
            padding: 0 !important;
            z-index: 2;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card > .fi-ta-selection-cell .fi-ta-record-checkbox {
            margin: 0 !important;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card:has(> .fi-ta-selection-cell) > .fm-slot-badge {
            margin-right: 2rem;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card:has(> .fi-ta-selection-cell):not(:has(> .fm-slot-badge)) > .fi-ta-cell:not(.fi-ta-selection-cell):first-of-type,
        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card:has(> .fi-ta-selection-cell):not(:has(> .fm-slot-badge)) > .fi-ta-selection-cell + .fi-ta-cell {
            padding-right: 2.25rem !important;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card > .fi-ta-cell:not(.fi-ta-selection-cell):not(.lg\:fi-visible):not(.xl\:fi-visible):not(.\32xl\:fi-visible) {
            display: block;
            min-width: 0;
            padding: 0 !important;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card > .fi-ta-cell .fi-ta-cell-content {
            white-space: normal;
            word-break: break-word;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card .fi-ta-text {
            padding: 0 !important;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card > .fm-slot-title {
            grid-column: 1 / -1;
            grid-row: 1;
            align-self: start;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card > .fm-slot-subtitle {
            grid-column: 1 / -1;
            grid-row: 2;
            margin-top: 0.125rem;
            align-self: start;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card:has(> .fm-slot-badge) > .fm-slot-title,
        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card:has(> .fm-slot-badge) > .fm-slot-subtitle {
            padding-right: 7.25rem !important;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card:has(> .fi-ta-selection-cell):has(> .fm-slot-badge) > .fm-slot-title,
        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card:has(> .fi-ta-selection-cell):has(> .fm-slot-badge) > .fm-slot-subtitle {
            padding-right: 9.25rem !important;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card > .fm-slot-badge {
            grid-column: 2 / 3;
            grid-row: 1 / span 2;
            justify-self: end;
            align-self: start;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card > .fm-slot-badge .fi-badge {
            border-radius: 9999px;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card > .fm-slot-title > .fi-ta-cell-label,
        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card > .fm-slot-subtitle > .fi-ta-cell-label,
        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card > .fm-slot-badge > .fi-ta-cell-label,
        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card > .fi-ta-cell > .fi-ta-cell-label:empty {
            display: none !important;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card:has(> .fm-slot-title, > .fm-slot-subtitle) > .fi-ta-cell:not(.fm-slot-title):not(.fm-slot-subtitle):not(.fm-slot-badge):not(.fi-ta-selection-cell):not(:has(.fi-ta-actions)) {
            margin-top: 0.875rem;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card > .fi-ta-cell:not(.fm-slot-title):not(.fm-slot-subtitle):not(.fm-slot-badge):not(.fi-ta-selection-cell):not(:has(.fi-ta-actions)) > .fi-ta-cell-label {
            display: block !important;
            padding-top: 0 !important;
            margin-bottom: 0.1875rem;
            font-size: 0.75rem;
            font-weight: 500;
            line-height: 1.25;
            color: #6b7280;
        }

        .dark .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card > .fi-ta-cell:not(.fm-slot-title):not(.fm-slot-subtitle):not(.fm-slot-badge):not(.fi-ta-selection-cell):not(:has(.fi-ta-actions)) > .fi-ta-cell-label {
            color: #9ca3af;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card > .fi-ta-cell:has(.fi-ta-actions) {
            grid-column: 1 / -1;
            margin-top: 0.25rem;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card:has(> .fm-slot-title, > .fm-slot-subtitle) > .fi-ta-cell:has(.fi-ta-actions) {
            margin-top: 0.875rem;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card .fi-ta-actions:has(> .fi-btn) {
            display: grid !important;
            grid-template-columns: repeat(auto-fit, minmax(0, 1fr));
            gap: 0.625rem;
            width: 100%;
            justify-content: stretch !important;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-btn {
            width: 100%;
            justify-content: center;
            border-radius: 0.625rem;
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card .fi-ta-actions:not(:has(> .fi-btn)) {
            display: flex !important;
            flex-wrap: wrap;
            justify-content: flex-end !important;
            gap: 0.75rem 1rem;
            width: 100%;
            padding-top: 0.625rem;
            border-top: 1px solid #f3f4f6;
        }

        .dark .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card .fi-ta-actions:not(:has(> .fi-btn)) {
            border-top-color: rgba(255, 255, 255, 0.08);
        }
    }

    @media (max-width: 639px) {
        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card > .fi-ta-cell.sm\:fi-visible {
            display: none !important;
        }
    }

    @media (max-width: 767px) {
        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card > .fi-ta-cell.md\:fi-visible {
            display: none !important;
        }
    }

    @media (min-width: 640px) and (max-width: 1023px) {
        .fi-ta-table.fi-ta-table-stacked-on-mobile:has(tr.fm-mobile-card) > tbody {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card > .fi-ta-cell.sm\:fi-hidden {
            display: none !important;
        }
    }

    @media (min-width: 768px) and (max-width: 1023px) {
        .fi-ta-table.fi-ta-table-stacked-on-mobile > tbody > tr.fm-mobile-card > .fi-ta-cell.md\:fi-hidden {
            display: none !important;
        }
    }
</style>
