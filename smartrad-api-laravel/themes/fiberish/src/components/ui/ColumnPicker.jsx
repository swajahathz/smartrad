import { useEffect, useRef, useState } from 'react';

/* Column shape: { id, label, locked?: always shown, hidden?: off by default } */

function defaultVisibility(columns) {
  return Object.fromEntries(
    columns.map((col) => [col.id, col.locked ? true : !col.hidden]),
  );
}

function loadVisibility(columns, storageKey) {
  const defaults = defaultVisibility(columns);
  try {
    const saved = JSON.parse(localStorage.getItem(storageKey) || 'null');
    if (!saved || typeof saved !== 'object') return defaults;
    const next = { ...defaults };
    columns.forEach((col) => {
      if (!col.locked && typeof saved[col.id] === 'boolean') next[col.id] = saved[col.id];
    });
    return next;
  } catch {
    return defaults;
  }
}

/** Column visibility remembered in this browser under storageKey. */
export function useColumnVisibility(columns, storageKey) {
  const [visibility, setVisibility] = useState(() => loadVisibility(columns, storageKey));

  useEffect(() => {
    localStorage.setItem(storageKey, JSON.stringify(visibility));
  }, [visibility, storageKey]);

  return [visibility, setVisibility];
}

export default function ColumnPicker({ columns, visibility, onChange }) {
  const [open, setOpen] = useState(false);
  const rootRef = useRef(null);
  const shown = columns.filter((col) => visibility[col.id]).length;

  useEffect(() => {
    if (!open) return undefined;
    const onDoc = (e) => {
      if (!rootRef.current?.contains(e.target)) setOpen(false);
    };
    document.addEventListener('mousedown', onDoc);
    return () => document.removeEventListener('mousedown', onDoc);
  }, [open]);

  return (
    <div className={`sz-colvis ${open ? 'is-open' : ''}`} ref={rootRef}>
      <button
        type="button"
        className="sz-colvis-btn"
        onClick={() => setOpen((v) => !v)}
        aria-expanded={open}
        aria-haspopup="menu"
      >
        <i className="bx bx-columns" />
        Columns
        <em>{shown}</em>
      </button>
      {open && (
        <div className="sz-colvis-panel" role="menu">
          <div className="sz-colvis-head">
            <strong>Show columns</strong>
            <div>
              <button
                type="button"
                onClick={() => onChange(Object.fromEntries(columns.map((col) => [col.id, true])))}
              >
                All
              </button>
              <button type="button" onClick={() => onChange(defaultVisibility(columns))}>
                Reset
              </button>
            </div>
          </div>
          <ul>
            {columns.map((col) => (
              <li key={col.id}>
                <label>
                  <input
                    type="checkbox"
                    checked={Boolean(visibility[col.id])}
                    disabled={col.locked}
                    onChange={() => {
                      if (col.locked) return;
                      onChange({ ...visibility, [col.id]: !visibility[col.id] });
                    }}
                  />
                  <span>{col.label}</span>
                  {col.hidden && <small>extra</small>}
                </label>
              </li>
            ))}
          </ul>
        </div>
      )}
    </div>
  );
}
