function triggerDownload(blob, filename) {
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = filename;
  document.body.appendChild(a);
  a.click();
  a.remove();
  URL.revokeObjectURL(url);
}

function cellValue(column, row) {
  if (typeof column.value === 'function') return column.value(row);
  return row[column.key];
}

function escapeXml(value) {
  return String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function escapeHtml(value) {
  return String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

/** Real Excel SpreadsheetML (.xls) — no format-mismatch warning */
export function downloadExcel(filename, columns, rows) {
  const header = columns
    .map((c) => `<Cell><Data ss:Type="String">${escapeXml(c.label)}</Data></Cell>`)
    .join('');

  const body = rows
    .map((row) => {
      const cells = columns
        .map((c) => {
          const raw = cellValue(c, row);
          const text = raw == null ? '' : String(raw);
          const asNum = Number(String(text).replace(/,/g, ''));
          const isNum =
            text !== ''
            && Number.isFinite(asNum)
            && !/[^\d.,\-]/.test(text.trim());
          if (isNum) {
            return `<Cell><Data ss:Type="Number">${asNum}</Data></Cell>`;
          }
          return `<Cell><Data ss:Type="String">${escapeXml(text)}</Data></Cell>`;
        })
        .join('');
      return `<Row>${cells}</Row>`;
    })
    .join('');

  const xml = `<?xml version="1.0"?>
<?mso-application progid="Excel.Sheet"?>
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:o="urn:schemas-microsoft-com:office:office"
 xmlns:x="urn:schemas-microsoft-com:office:excel"
 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">
 <Worksheet ss:Name="Sheet1">
  <Table>
   <Row>${header}</Row>
   ${body}
  </Table>
 </Worksheet>
</Workbook>`;

  const blob = new Blob([xml], { type: 'application/vnd.ms-excel' });
  const name = filename.endsWith('.xls') ? filename : `${filename}.xls`;
  triggerDownload(blob, name);
}

/** Print via hidden iframe (no popup block) → Save as PDF */
export function downloadPdf(title, columns, rows, meta = '') {
  const head = columns.map((c) => `<th>${escapeHtml(c.label)}</th>`).join('');
  const body = rows
    .map((row, idx) => {
      const cells = columns
        .map((c) => `<td>${escapeHtml(cellValue(c, row))}</td>`)
        .join('');
      return `<tr><td>${idx + 1}</td>${cells}</tr>`;
    })
    .join('');

  const html = `<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>${escapeHtml(title)}</title>
  <style>
    body { font-family: Arial, sans-serif; color: #0f172a; margin: 24px; }
    h1 { font-size: 18px; margin: 0 0 6px; }
    .meta { color: #64748b; font-size: 12px; margin-bottom: 16px; }
    table { width: 100%; border-collapse: collapse; font-size: 11px; }
    th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; vertical-align: top; }
    th { background: #e6f3fa; color: #006eac; }
    tr:nth-child(even) td { background: #f8fafc; }
    @media print {
      body { margin: 10px; }
      h1 { font-size: 16px; }
    }
  </style>
</head>
<body>
  <h1>${escapeHtml(title)}</h1>
  ${meta ? `<div class="meta">${escapeHtml(meta)}</div>` : ''}
  <table>
    <thead><tr><th>#</th>${head}</tr></thead>
    <tbody>${body || `<tr><td colspan="${columns.length + 1}">No records</td></tr>`}</tbody>
  </table>
</body>
</html>`;

  const iframe = document.createElement('iframe');
  iframe.setAttribute('title', title);
  iframe.style.cssText =
    'position:fixed;right:0;bottom:0;width:0;height:0;border:0;visibility:hidden;';
  document.body.appendChild(iframe);

  const doc = iframe.contentDocument || iframe.contentWindow?.document;
  if (!doc) {
    iframe.remove();
    return false;
  }

  doc.open();
  doc.write(html);
  doc.close();

  const cleanup = () => {
    window.setTimeout(() => iframe.remove(), 1500);
  };

  window.setTimeout(() => {
    try {
      iframe.contentWindow?.focus();
      iframe.contentWindow?.print();
    } finally {
      cleanup();
    }
  }, 300);

  return true;
}
