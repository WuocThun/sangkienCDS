<style>
        .header {
            background: var(--army-dark);
            color: white;
            padding: 24px 28px;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .header h1 {
            margin: 0 0 7px;
            font-size: 21px;
            font-weight: 700;
            letter-spacing: .4px;
        }

        .header p {
            margin: 0;
            color: #d4dfd1;
            font-size: 13px;
        }

        .header-label {
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 7px;
            padding: 9px 13px;
            color: #e9e4cf;
            font-size: 12px;
            white-space: nowrap;
        }

        .main {
            background: var(--surface);
            border: 1px solid var(--border);
            border-top: 0;
            border-radius: 0 0 12px 12px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(32,48,32,.05);
        }

        .tabs {
            display: flex;
            gap: 8px;
            padding: 14px 22px 0;
            border-bottom: 1px solid var(--border);
            overflow-x: auto;
        }

        .tab {
            display: inline-block;
            padding: 12px 17px;
            text-decoration: none;
            color: #637064;
            font-weight: 600;
            white-space: nowrap;
            border-bottom: 3px solid transparent;
        }

        .tab:hover {
            color: var(--army);
            background: #f7f9f6;
        }

        .tab.active {
            color: var(--army-dark);
            border-bottom-color: var(--gold);
        }

        .content {
            padding: 22px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 17px;
            color: var(--army-dark);
        }

        .section-heading p {
            margin: 5px 0 0;
            font-size: 12px;
            color: var(--muted);
        }

        .search-box {
            width: 280px;
            max-width: 100%;
            padding: 11px 14px;
            border: 1px solid var(--border);
            border-radius: 7px;
            outline: none;
            font-size: 13px;
            background: #fbfcfa;
        }

        .search-box:focus {
            border-color: var(--army);
            box-shadow: 0 0 0 3px rgba(52,75,53,.08);
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .summary-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 16px;
            position: relative;
            overflow: hidden;
        }

        .summary-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--army);
        }

        .summary-card.gold::before {
            background: var(--gold);
        }

        .summary-card.red::before {
            background: var(--danger);
        }

        .summary-label {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 9px;
        }

        .summary-value {
            font-size: 20px;
            font-weight: 700;
            color: var(--army-dark);
            font-variant-numeric: tabular-nums;
            overflow-wrap: anywhere;
        }

        .summary-unit {
            font-size: 11px;
            color: var(--muted);
            margin-top: 5px;
        }

        .table-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 8px 0 12px;
            gap: 10px;
        }

        .table-title h3 {
            margin: 0;
            color: var(--army-dark);
            font-size: 15px;
        }

        .record-count {
            color: var(--muted);
            font-size: 12px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 8px;
        }

        table {
            width: 100%;
            min-width: 1450px;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 12px;
        }

        thead th {
            text-align: center;
            vertical-align: middle;
            border-right: 1px solid #dfe6de;
            border-bottom: 1px solid #dfe6de;
            padding: 11px 8px;
            line-height: 1.5;
        }

        thead tr:first-child th {
            background: var(--army);
            color: white;
            font-weight: 700;
            font-size: 12px;
        }

        thead tr:nth-child(2) th {
            background: #e9efe7;
            color: var(--army-dark);
            font-weight: 600;
        }

        thead tr:nth-child(3) th {
            background: #f3f6f1;
            color: #536354;
            font-weight: 600;
        }

        tbody td {
            padding: 12px 10px;
            border-right: 1px solid #e8ede7;
            border-bottom: 1px solid #e8ede7;
            color: #344138;
            vertical-align: middle;
            background: white;
        }

        tbody tr:nth-child(even) td {
            background: #f8faf7;
        }

        tbody tr:hover td {
            background: #edf3eb;
        }

        tbody td:nth-child(1),
        tbody td:nth-child(3) {
            text-align: center;
            white-space: nowrap;
        }

        tbody td:nth-child(4),
        tbody td:nth-child(6),
        tbody td:nth-child(8),
        tbody td:nth-child(10),
        tbody td:nth-child(11),
        tbody td:nth-child(13) {
            text-align: right;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

.entry-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-top: 12px;
}

.entry-grid label {
    display: flex;
    flex-direction: column;
    gap: 7px;
    color: #536354;
    font-size: 12px;
    font-weight: 600;
}

.entry-grid input {
    width: 100%;
    min-width: 0;
    padding: 10px;
    border: 1px solid #dfe6de;
    border-radius: 6px;
    outline: none;
    font-size: 13px;
}

.entry-grid input:focus {
    border-color: #344b35;
}

.entry-heading {
    margin: 20px 0 8px;
    color: #344b35;
    font-size: 13px;
}

@media(max-width: 800px) {
    .entry-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 450px) {
    .entry-grid {
        grid-template-columns: 1fr;
    }
}

        tbody td:nth-child(11) {
            color: var(--success);
            font-weight: 700;
        }

        tfoot td {
            padding: 13px 10px;
            background: var(--army-light);
            color: var(--army-dark);
            font-weight: 700;
            border-right: 1px solid var(--border);
            border-top: 2px solid #bdcbbb;
            text-align: right;
            white-space: nowrap;
        }

        tfoot td:first-child {
            text-align: left;
        }

        .empty {
            text-align: center !important;
            padding: 35px !important;
            color: var(--muted);
        }

        .footer {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 15px 22px;
            background: #fafbf9;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 11px;
        }

        .status {
            color: var(--success);
            font-weight: 600;
        }

        @media (max-width: 900px) {
            .summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 520px) {
            .page {
                margin: 10px auto;
                padding: 0 8px;
            }

            .content {
                padding: 13px;
            }

            .summary {
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }

            .summary-card {
                padding: 12px;
            }

            .summary-value {
                font-size: 16px;
            }

            .search-box {
                width: 100%;
            }
        }

.entry-grid select,
.entry-grid input {
    min-height: 42px;
}

.field-hint {
    color: #778278;
    font-size: 11px;
    font-weight: 400;
}

.money-output {
    background: #f0f4ed !important;
    color: #344b35 !important;
    font-weight: 700;
    text-align: right;
}

.live-profit {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 18px;
    padding: 18px 20px;
    border: 1px solid #d7e4d4;
    border-left: 4px solid #344b35;
    border-radius: 8px;
    background: #edf3eb;
}

.profit-label {
    color: #536354;
    font-size: 12px;
    font-weight: 700;
}

.profit-value {
    margin-top: 6px;
    color: #287447;
    font-size: 25px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

.profit-formula {
    color: #344b35;
    font-size: 13px;
    font-weight: 700;
    text-align: right;
}

.profit-formula span {
    color: #778278;
    font-size: 11px;
    font-weight: 400;
}

</style>
