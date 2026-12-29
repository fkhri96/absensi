{{-- Gaya dokumen cetak. Sengaja tidak memakai tema gelap karena hasilnya kertas. --}}
<style>
    body { max-width: 980px; margin: 0 auto; padding: 32px 24px; background: #fff; color: #0F1322; font: 13px/1.5 'Plus Jakarta Sans', 'Figtree', system-ui, sans-serif; }
    header { margin-bottom: 20px; padding-bottom: 14px; border-bottom: 2px solid #3E54A0; }
    h1 { margin: 0 0 4px; color: #283C79; font-size: 20px; line-height: 1.25; }
    header p { margin: 2px 0 0; color: #3A3F52; }
    table { width: 100%; border-collapse: collapse; font-variant-numeric: tabular-nums; }
    th, td { padding: 8px 10px; border-bottom: 1px solid #DDE0EA; text-align: left; vertical-align: top; }
    th { background: #EDEEF2; font-weight: 600; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .angka { text-align: right; }
    tr { break-inside: avoid; }
    dl { display: grid; grid-template-columns: max-content 1fr; gap: 4px 20px; margin: 0 0 20px; }
    dt { color: #5A6072; }
    dd { margin: 0; font-weight: 600; }
    @media print { body { max-width: none; padding: 0; } @page { margin: 16mm; } }
</style>
